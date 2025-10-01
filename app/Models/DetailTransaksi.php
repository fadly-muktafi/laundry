<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    protected $fillable = [
        'id_transaksi', 'id_paket', 'qty', 'keterangan'
    ];

    public function paket() {
        return $this->belongsTo(Paket::class, 'id_paket');
    }
    
    public function transaksi() {
        return $this->belongsTo(Transaksi::class, 'id_transaksi');
    }

    use HasFactory;
}
