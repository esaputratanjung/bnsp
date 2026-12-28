<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Pembangkit data uji koleksi.
 *
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => 'book',
            'title' => fake()->sentence(3),
            'creator' => fake()->name(),
            'year' => fake()->numberBetween(1980, 2026),
            'stock' => 3,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(['stock' => 0]);
    }
}
