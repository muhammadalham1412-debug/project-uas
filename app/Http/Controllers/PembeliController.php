<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    public function index()
    {
        $pembelis = Pembeli::all();
        return view('pembeli.index', compact('pembelis'));
    }

    public function create()
    {
        return view('pembeli.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenisKelamin' => 'required', // pastikan DB mengikuti!
            'alamat' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'kota' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
        ]);

        Pembeli::create($request->only([
            'nama','jenisKelamin','alamat','kode_pos','kota','tanggal_lahir'
        ]));

        return redirect()->route('pembeli.index')->with('success', 'Data pembeli berhasil ditambahkan!');
    }

    public function show(Pembeli $pembeli)
    {
        return view('pembeli.show', compact('pembeli'));
    }

    public function edit(Pembeli $pembeli)
    {
        return view('pembeli.edit', compact('pembeli'));
    }

    public function update(Request $request, Pembeli $pembeli)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jenisKelamin' => 'required',
            'alamat' => 'required|string|max:255',
            'kode_pos' => 'required|string|max:10',
            'kota' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
        ]);

        $pembeli->update($request->only([
            'nama','jenisKelamin','alamat','kode_pos','kota','tanggal_lahir'
        ]));

        return redirect()->route('pembeli.index')->with('success', 'Data pembeli berhasil diupdate!');
    }

    public function destroy(Pembeli $pembeli)
    {
        $pembeli->delete();
        return redirect()->route('pembeli.index')->with('success', 'Data pembeli berhasil dihapus!');
    }
}
