<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DetailTransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_transaksi' => 1,
            'id_paket' => 1,
            'qty' => $this->faker->numberBetween(1, 5),
            'keterangan' => $this->faker->sentence(),
        ];
    }
}
