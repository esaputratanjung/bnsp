<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_must_log_in_first(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_member_sees_all_items_sorted_by_title(): void
    {
        Item::factory()->create(['title' => 'Laskar Pelangi']);
        Item::factory()->outOfStock()->create(['title' => 'Bumi Manusia']);

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Bumi Manusia', 'Habis', 'Laskar Pelangi']);
    }

    public function test_items_can_be_searched_by_title_or_creator(): void
    {
        Item::factory()->create(['title' => 'Laskar Pelangi', 'creator' => 'Andrea Hirata']);
        Item::factory()->create(['title' => 'Bumi Manusia', 'creator' => 'Pramoedya']);
        $this->actingAs(User::factory()->create());

        $this->get('/?q=laskar')->assertSee('Laskar Pelangi')->assertDontSee('Bumi Manusia');
        $this->get('/?q=pramoedya')->assertSee('Bumi Manusia')->assertDontSee('Laskar Pelangi');
        $this->get('/?q=tidakada')->assertSee('Koleksi tidak ditemukan.');
    }

    public function test_item_shows_its_cover_or_the_default_cover(): void
    {
        Item::factory()->create(['title' => 'Laskar Pelangi']);
        Item::factory()->create(['title' => 'Judul Tanpa Gambar']);

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertSeeInOrder(['covers/default.svg', 'Judul Tanpa Gambar', 'covers/laskar-pelangi.svg', 'Laskar Pelangi']);
    }

    public function test_item_title_is_escaped(): void
    {
        Item::factory()->create(['title' => '<script>alert(1)</script>']);

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', escape: false);
    }
}
