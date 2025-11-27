<?php

// app/Models/Pesanan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $fillable = ['pembeli_id', 'barang_id', 'jumlah', 'tanggal_pesan'];

    protected $casts = [
        'tanggal_pesan' => 'date', // otomatis jadi Carbon instance
    ];

    // Relasi
    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    // Total harga
    public function getTotalHargaAttribute()
    {
        return $this->jumlah * $this->barang->harga_jual;
    }
}
