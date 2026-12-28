<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoanTest extends TestCase
{
    use RefreshDatabase;

    private User $officer;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-28 10:00');
        $this->officer = User::factory()->officer()->create();
        $this->member = User::factory()->create();
    }

    public function test_member_cannot_manage_loans(): void
    {
        $loan = Loan::factory()->create();
        $this->actingAs($this->member);

        $this->get('/peminjaman')->assertForbidden();
        $this->get('/peminjaman/baru')->assertForbidden();
        $this->post('/peminjaman')->assertForbidden();
        $this->patch("/peminjaman/{$loan->id}/kembali")->assertForbidden();
    }

    public function test_officer_records_a_loan_of_several_items(): void
    {
        $items = Item::factory(2)->create(['stock' => 3]);

        $this->actingAs($this->officer)
            ->post('/peminjaman', $this->loanInput(['item_ids' => $items->modelKeys()]))
            ->assertRedirect('/peminjaman');

        $loan = Loan::with('items')->sole();
        $this->assertSame($this->member->id, $loan->member_id);
        $this->assertSame($this->officer->id, $loan->officer_id);
        $this->assertSame('2026-12-28', $loan->loan_date->toDateString());
        $this->assertSame('2027-01-04', $loan->due_date->toDateString());
        $this->assertEqualsCanonicalizing($items->modelKeys(), $loan->items->modelKeys());
        $this->assertSame([2, 2], $loan->items->pluck('stock')->all());
    }

    public function test_nothing_is_saved_when_one_item_is_out_of_stock(): void
    {
        $available = Item::factory()->create(['stock' => 3]);
        $empty = Item::factory()->outOfStock()->create();

        $this->actingAs($this->officer)
            ->post('/peminjaman', $this->loanInput(['item_ids' => [$available->id, $empty->id]]))
            ->assertSessionHasErrors('item_ids');

        $this->assertDatabaseEmpty('loans');
        $this->assertSame(3, $available->refresh()->stock);
    }

    #[DataProvider('invalidInputs')]
    public function test_invalid_input_is_rejected(array $input, string $errorField): void
    {
        $this->actingAs($this->officer)
            ->post('/peminjaman', $this->loanInput($input))
            ->assertSessionHasErrors($errorField);

        $this->assertDatabaseEmpty('loans');
    }

    public static function invalidInputs(): array
    {
        return [
            'anggota tidak ada' => [['member_id' => 999999], 'member_id'],
            'tanggal besok' => [['loan_date' => '2026-12-29'], 'loan_date'],
            'tanggal salah format' => [['loan_date' => '28/12/2026'], 'loan_date'],
            'tanpa koleksi' => [['item_ids' => []], 'item_ids'],
            'koleksi tidak ada' => [['item_ids' => [999999]], 'item_ids.0'],
            'koleksi bukan angka' => [['item_ids' => [['x']]], 'item_ids.0'],
        ];
    }

    public function test_officer_cannot_be_the_borrower(): void
    {
        $this->actingAs($this->officer)
            ->post('/peminjaman', $this->loanInput(['member_id' => $this->officer->id]))
            ->assertSessionHasErrors('member_id');
    }

    public function test_returning_twice_adds_stock_only_once(): void
    {
        $item = Item::factory()->create(['stock' => 1]);
        $loan = Loan::factory()->create();
        $loan->items()->attach($item);
        $this->actingAs($this->officer);

        $this->patch("/peminjaman/{$loan->id}/kembali")->assertRedirect('/peminjaman');
        $this->patch("/peminjaman/{$loan->id}/kembali")->assertRedirect('/peminjaman');

        $this->assertTrue($loan->refresh()->isReturned());
        $this->assertSame(2, $item->refresh()->stock);
    }

    /**
     * Uji performa: jumlah query tetap walaupun datanya bertambah (tidak ada N+1).
     */
    public function test_loan_list_uses_constant_number_of_queries(): void
    {
        Loan::factory(10)->hasAttached(Item::factory(2))->create();
        $this->actingAs($this->officer);

        DB::enableQueryLog();
        $this->get('/peminjaman')->assertOk();

        // hitung total, loans, member, officer, items
        $this->assertCount(5, DB::getQueryLog());
    }

    /**
     * Data form yang valid; bagian tertentu bisa diganti lewat $changes.
     */
    private function loanInput(array $changes = []): array
    {
        return [
            'member_id' => $this->member->id,
            'loan_date' => '2026-12-28',
            'item_ids' => [Item::factory()->create()->id],
            ...$changes,
        ];
    }
}
