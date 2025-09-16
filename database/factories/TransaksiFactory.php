<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TransaksiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_outlet' => 1,
            'kode_invoice' => strtoupper('INV-' . $this->faker->unique()->numerify('####')),
            'id_member' => 1,
            'tgl' => now(),
            'batas_waktu' => now()->addDays(3),
            'tgl_bayar' => null,
            'biaya_tambahan' => 0,
            'diskon' => 0,
            'pajak' => 0,
            'status' => 'baru',
            'dibayar' => 'belum_dibayar',
            'id_user' => 1,
        ];
    }
}
