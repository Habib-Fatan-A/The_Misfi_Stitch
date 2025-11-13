<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'tanggal_penjualan',
        'id_barang',
        'nama_pembeli',
        'total_harga',
        'id_user',
    ];

    public function Barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id');
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
