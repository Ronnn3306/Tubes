<?php

namespace App\Http\Controllers;

use App\Models\DonasiUang;
use Illuminate\Http\Request;

class DonasiUangController extends Controller
{
    public function index()
    {
        $donasis = DonasiUang::latest()->get();
        return view('donasi.index', compact('donasis'));
    }

    public function create()
    {
        return view('donasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_donatur'       => 'required|string',
            'jumlah'             => 'required|numeric',
            'metode_pembayaran'  => 'required|string',
            'pesan'              => 'nullable|string',
            'bukti_pembayaran'   => 'nullable|file',
        ]);

        DonasiUang::create([
            'nama_donatur'      => $request->nama_donatur,
            'jumlah'            => $request->jumlah,
            'metode_pembayaran' => $request->metode_pembayaran,
            'pesan'             => $request->pesan,
        ]);

        return redirect()->route('uang.index')
            ->with('success', 'Donasi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $donasi = DonasiUang::findOrFail($id);
        return view('donasi.edit', compact('donasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pesan' => 'nullable|string',
        ]);

        $donasi = DonasiUang::findOrFail($id);

        $donasi->update([
            'pesan' => $request->pesan,
        ]);

        return redirect()->route('uang.index')
            ->with('success', 'Donasi berhasil diupdate');
    }

    public function destroy($id)
    {
        DonasiUang::findOrFail($id)->delete();

        return redirect()->route('uang.index')
            ->with('success', 'Donasi berhasil dihapus');
    }
}
