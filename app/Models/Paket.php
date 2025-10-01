<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $fillable = ['id_outlet','jenis','nama_paket','harga']; // untuk Paket

    public function outlet()
    {
        return $this->belongsTo(Outlet::class, 'id_outlet');
    }

    use HasFactory;
}
