<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'id_outlet', 'kode_invoice', 'id_member', 'tgl', 'batas_waktu', 
        'tgl_bayar', 'biaya_tambahan', 'diskon', 'pajak', 'status', 
        'dibayar', 'id_user'
    ];

    public function member() {
        return $this->belongsTo(Member::class, 'id_member');
    }
    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function outlet() {
        return $this->belongsTo(Outlet::class, 'id_outlet');
    }
    public function details() {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi');
    }

    use HasFactory;
}
