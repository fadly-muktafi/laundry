<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    public function paket() {
        return $this->belongsTo(Paket::class, 'id_paket');
    }

    use HasFactory;
}
