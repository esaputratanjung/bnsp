<?php

namespace Tests\Unit;

use App\Models\Loan;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoanTest extends TestCase
{
    #[DataProvider('loanDates')]
    public function test_due_date_is_seven_days_after_loan_date(string $loanDate, string $dueDate): void
    {
        $this->assertSame($dueDate, Loan::dueDateFrom($loanDate)->toDateString());
    }

    public static function loanDates(): array
    {
        return [
            'tanggal biasa' => ['2026-12-01', '2026-12-08'],
            'ganti tahun' => ['2026-12-28', '2027-01-04'],
            'tahun kabisat' => ['2028-02-25', '2028-03-03'],
        ];
    }

    public function test_due_date_accepts_date_object_and_custom_days(): void
    {
        $dueDate = Loan::dueDateFrom(CarbonImmutable::parse('2026-12-01'), days: 3);

        $this->assertSame('2026-12-04', $dueDate->toDateString());
    }

    public function test_loan_is_overdue_only_after_due_date_and_before_returned(): void
    {
        $this->travelTo('2026-12-28 10:00');

        $this->assertFalse((new Loan(['due_date' => '2026-12-28', 'returned_at' => null]))->isOverdue());
        $this->assertTrue((new Loan(['due_date' => '2026-12-27', 'returned_at' => null]))->isOverdue());
        $this->assertFalse((new Loan(['due_date' => '2026-12-27', 'returned_at' => '2026-12-28 09:00']))->isOverdue());
    }
}
