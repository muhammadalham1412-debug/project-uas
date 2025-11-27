<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    use HasFactory;

    protected $fillable = [
        'suplier_id',
        'barang_id',
        'jumlah',
        'tanggal_beli',
    ];

    // Relasi ke Suplier
    public function suplier()
    {
        return $this->belongsTo(Suplier::class);
    }

    // Relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
