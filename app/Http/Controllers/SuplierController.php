<?php

namespace App\Http\Controllers;

use App\Models\Suplier;
use Illuminate\Http\Request;

class SuplierController extends Controller
{
    // Menampilkan daftar suplier
    public function index()
    {
        $supliers = Suplier::all();
        return view('suplier.index', compact('supliers'));
    }

    // Menampilkan form tambah suplier
    public function create()
    {
        return view('suplier.create');
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'kota' => 'required|string|max:100',
        ]);

        Suplier::create($request->all());

        return redirect()->route('suplier.index')->with('success', 'Data suplier berhasil ditambahkan!');
    }

    // Menampilkan detail suplier
    public function show(Suplier $suplier)
    {
        return view('suplier.show', compact('suplier'));
    }

    // Menampilkan form edit suplier
    public function edit(Suplier $suplier)
    {
        return view('suplier.edit', compact('suplier'));
    }

    // Update data suplier
    public function update(Request $request, Suplier $suplier)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'kota' => 'required|string|max:100',
        ]);

        $suplier->update($request->all());

        return redirect()->route('suplier.index')->with('success', 'Data suplier berhasil diupdate!');
    }

    // Hapus data suplier
    public function destroy(Suplier $suplier)
    {
        $suplier->delete();
        return redirect()->route('suplier.index')->with('success', 'Data suplier berhasil dihapus!');
    }
}
