<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Outlet;
use App\Models\Member;
use App\Models\Paket;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Outlet
        $outlet = Outlet::factory()->create();

        // Buat User (admin, kasir, owner)
        User::factory()->create([
            'nama' => 'Admin Laundry',
            'username' => 'admin',
            'password' => bcrypt('123456'),
            'role' => 'admin',
            'id_outlet' => $outlet->id,
        ]);
        User::factory()->create([
            'nama' => 'Kasir Laundry',
            'username' => 'kasir',
            'password' => bcrypt('123456'),
            'role' => 'kasir',
            'id_outlet' => $outlet->id,
        ]);
        User::factory()->create([
            'nama' => 'Owner Laundry',
            'username' => 'owner',
            'password' => bcrypt('123456'),
            'role' => 'owner',
            'id_outlet' => $outlet->id,
        ]);

        // Buat 5 Member
        $members = Member::factory(5)->create();

        // Buat 3 Paket
        $pakets = Paket::factory(3)->create([
            'id_outlet' => $outlet->id,
        ]);

        // Buat 2 Transaksi + Detail
        $transaksi = Transaksi::factory()->create([
            'id_outlet' => $outlet->id,
            'id_member' => $members->first()->id,
            'id_user' => 1,
        ]);

        DetailTransaksi::factory()->create([
            'id_transaksi' => $transaksi->id,
            'id_paket' => $pakets->first()->id,
        ]);
    }
}
