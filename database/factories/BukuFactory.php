<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Penerbit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Buku>
 */
class BukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'isbn' => fake()->unique()->numerify('978##########'),
            'judul' => fake()->sentence(4),
            'penulis' => fake()->name(),
            'kategori_id' => Kategori::factory(),
            'penerbit_id' => Penerbit::factory(),
            'tahun_terbit' => fake()->numberBetween(2000, (int) date('Y')),
            'bahasa' => 'Indonesia',
            'stok' => fake()->numberBetween(1, 25),
            'deskripsi' => fake()->paragraph(),
        ];
    }
}
