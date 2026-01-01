@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
<div class="px-6 py-6 max-w-xl mx-auto">

    <h1 class="text-xl font-bold mb-6">Edit Barang</h1>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('barang.update', $barang->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="space-y-4">

                <input type="text"
                       name="nama_barang"
                       value="{{ old('nama_barang', $barang->nama_barang) }}"
                       class="w-full border rounded-lg px-3 py-2">

                <textarea name="deskripsi"
                          class="w-full border rounded-lg px-3 py-2">{{ old('deskripsi', $barang->deskripsi) }}</textarea>

                <select name="kondisi"
                        class="w-full border rounded-lg px-3 py-2">
                    <option value="">Pilih Kondisi</option>
                    <option value="Baik" {{ $barang->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Seperti Baru" {{ $barang->kondisi == 'Seperti Baru' ? 'selected' : '' }}>Seperti Baru</option>
                    <option value="Rusak Ringan" {{ $barang->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                </select>

                <input type="text"
                       name="pemilik"
                       value="{{ old('pemilik', $barang->pemilik) }}"
                       class="w-full border rounded-lg px-3 py-2">

                <input type="file" name="gambar">

                @if($barang->gambar)
                    <img src="{{ asset('storage/' . $barang->gambar) }}"
                         class="w-24 mt-2 rounded">
                @endif

            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('barang.index') }}"
                   class="px-4 py-2 border rounded-lg">
                    Batal
                </a>

                <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">
                    Update
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
