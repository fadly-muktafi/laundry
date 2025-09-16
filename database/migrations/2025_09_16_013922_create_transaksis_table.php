<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_outlet');
            $table->string('kode_invoice')->unique();
            $table->unsignedBigInteger('id_member');
            $table->dateTime('tgl');
            $table->dateTime('batas_waktu');
            $table->dateTime('tgl_bayar')->nullable();
            $table->double('biaya_tambahan', 10, 2)->default(0);
            $table->double('diskon', 5, 2)->default(0);
            $table->double('pajak', 10, 2)->default(0);
            $table->enum('status', ['baru', 'proses', 'selesai', 'diambil'])->default('baru');
            $table->enum('dibayar', ['dibayar', 'belum_dibayar'])->default('belum_dibayar');
            $table->unsignedBigInteger('id_user'); // kasir/admin yg input
            $table->foreign('id_outlet')->references('id')->on('outlets')->onDelete('cascade');
            $table->foreign('id_member')->references('id')->on('members')->onDelete('cascade');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transaksis');
    }
};
