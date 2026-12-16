<?php

namespace Database\Factories;

use App\Models\Penerbit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Penerbit>
 */
class PenerbitFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->company(),
            'email' => fake()->unique()->companyEmail(),
            'telepon' => fake()->phoneNumber(),
            'alamat' => fake()->address(),
        ];
    }
}
