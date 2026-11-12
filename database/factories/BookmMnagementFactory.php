<?php

namespace Database\Factories;

use App\Models\bookmMnagement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<bookmMnagement>
 */
class BookmMnagementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'isbn' => fake()->unique()->isbn13(),
            'judul' => fake()->sentence(3),
            'penulis' => fake()->name(),
            'penerbit' => fake()->company(),
            'tahun_terbit' => fake()->year(),
            'stok' => fake()->numberBetween(1, 50),
            'sinopsis' => fake()->paragraph(),
        ];
    }
}
