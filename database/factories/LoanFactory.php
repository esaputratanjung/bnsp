<?php

namespace Database\Factories;

use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Pembangkit data uji peminjaman.
 *
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'member_id' => User::factory(),
            'officer_id' => User::factory()->officer(),
            'loan_date' => today(),
            'due_date' => Loan::dueDateFrom(today()),
        ];
    }
}
