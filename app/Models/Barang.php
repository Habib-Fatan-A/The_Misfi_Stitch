<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
            'nama_barang',
            'harga',
            'stok',
            'diskon'
    ];

    public function Penjualan()
    {
        return $this->hasMany(Barang::class, 'id_barang', 'id');
    }
}
