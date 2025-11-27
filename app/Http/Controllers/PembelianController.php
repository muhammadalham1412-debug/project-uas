<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Suplier;
use App\Models\Barang;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    // Menampilkan daftar pembelian
    public function index()
    {
        $pembelians = Pembelian::with(['suplier', 'barang'])->get();
        return view('pembelian.index', compact('pembelians'));
    }

    // Menampilkan form tambah pembelian
    public function create()
    {
        $supliers = Suplier::all();
        $barangs = Barang::all();
        return view('pembelian.create', compact('supliers', 'barangs'));
    }

    // Menyimpan data pembelian baru
    public function store(Request $request)
    {
        $request->validate([
            'suplier_id' => 'required|exists:supliers,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_beli' => 'required|date',
        ]);

        Pembelian::create($request->all());

        return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil ditambahkan!');
    }

    // Menampilkan detail pembelian
    public function show(Pembelian $pembelian)
    {
        return view('pembelian.show', compact('pembelian'));
    }

    // Menampilkan form edit pembelian
    public function edit(Pembelian $pembelian)
    {
        $supliers = Suplier::all();
        $barangs = Barang::all();
        return view('pembelian.edit', compact('pembelian', 'supliers', 'barangs'));
    }

    // Update data pembelian
    public function update(Request $request, Pembelian $pembelian)
    {
        $request->validate([
            'suplier_id' => 'required|exists:supliers,id',
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_beli' => 'required|date',
        ]);

        $pembelian->update($request->all());

        return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil diupdate!');
    }

    // Hapus data pembelian
    public function destroy(Pembelian $pembelian)
    {
        $pembelian->delete();
        return redirect()->route('pembelian.index')->with('success', 'Pembelian berhasil dihapus!');
    }
}
