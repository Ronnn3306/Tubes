<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;

class BarangController extends Controller
{
    // =====================
    // INDEX + SEARCH
    // =====================
    public function index(Request $request)
    {
        $search = $request->search;

        $barangs = Barang::when($search, function ($query) use ($search) {
            $query->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('pemilik', 'like', "%{$search}%")
                  ->orWhere('kondisi', 'like', "%{$search}%");
        })->latest()->get();

        return view('barang.index', compact('barangs'));
    }

    // =====================
    // STORE (TAMBAH BARANG)
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'deskripsi'   => 'required',
            'kondisi'     => 'required',
            'pemilik'     => 'required',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_barang',
            'deskripsi',
            'kondisi',
            'pemilik'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
                                      ->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan');
    }

    // =====================
    // EDIT
    // =====================
    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    // =====================
    // UPDATE
    // =====================
    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'nama_barang' => 'required',
            'deskripsi'   => 'required',
            'kondisi'     => 'required',
            'pemilik'     => 'required',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_barang',
            'deskripsi',
            'kondisi',
            'pemilik'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')
        ->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil diupdate');
    }

    // =====================
    // DELETE
    // =====================
    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with('success', 'Barang berhasil dihapus');
    }
}
