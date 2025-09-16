<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PaketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_outlet' => 1, // default, nanti di seeder bisa override
            'jenis' => $this->faker->randomElement(['kiloan', 'selimut', 'bed_cover', 'kaos', 'lain']),
            'nama_paket' => $this->faker->word(),
            'harga' => $this->faker->numberBetween(10000, 50000),
        ];
    }
}
