<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use Illuminate\Http\Request;

class JasaController extends Controller
{
    public function index()
    {
        $jasas = Jasa::latest()->get();
        return view('jasa.index', compact('jasas'));
    }

    public function create()
    {
        return view('jasa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'penyedia'  => 'required|string|max:255',
            'rating'    => 'required|integer|min:1|max:5',
        ]);

        Jasa::create($validated);

        return redirect()
            ->route('jasa.index')
            ->with('success', 'Jasa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jasa = Jasa::findOrFail($id);
        return view('jasa.edit', compact('jasa'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama'      => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'penyedia'  => 'required|string|max:255',
            'rating'    => 'required|integer|min:1|max:5',
        ]);

        $jasa = Jasa::findOrFail($id);
        $jasa->update($validated);

        return redirect()
            ->route('jasa.index')
            ->with('success', 'Jasa berhasil diupdate');
    }

    public function destroy($id)
    {
        Jasa::findOrFail($id)->delete();

        return back()->with('success', 'Jasa berhasil dihapus');
    }
}
