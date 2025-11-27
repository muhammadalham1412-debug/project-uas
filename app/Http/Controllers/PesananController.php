<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembeli;
use App\Models\Barang;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['pembeli','barang'])->get();
        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $pembelis = Pembeli::all();
        $barangs = Barang::all();
        return view('pesanan.create', compact('pembelis','barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pembeli_id' => 'required|exists:pembelis,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pesan' => 'required|date',
        ]);

        Pesanan::create($validated);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan!');
    }

    public function show(Pesanan $pesanan)
    {
        // Load relasi pembeli dan barang jika belum eager loaded
        $pesanan->load(['pembeli','barang']);

        return view('pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        $pembelis = Pembeli::all();
        $barangs = Barang::all();
        return view('pesanan.edit', compact('pesanan','pembelis','barangs'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'pembeli_id' => 'required|exists:pembelis,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pesan' => 'required|date',
        ]);

        $pesanan->update($validated);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diupdate!');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus!');
    }
}
