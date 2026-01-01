@extends('layouts.app')

@section('title', 'Tambah Donasi')

@section('content')
{{-- BACKDROP --}}
<div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

    {{-- MODAL --}}
    <div class="bg-white w-full max-w-xl rounded-lg shadow-lg p-6 relative">

        <h2 class="text-xl font-bold mb-4 text-center">Tambah Donasi</h2>

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 p-3 rounded text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('uang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input
                type="text"
                name="nama_donatur"
                value="{{ old('nama_donatur') }}"
                placeholder="Nama Donatur"
                class="w-full mb-3 p-2 border rounded"
                required
            >

            <input
                type="number"
                name="jumlah"
                value="{{ old('jumlah') }}"
                placeholder="Jumlah"
                class="w-full mb-3 p-2 border rounded"
                required
            >

            {{-- METODE PEMBAYARAN (QRIS ONLY) --}}
            <select
                name="metode_pembayaran"
                class="w-full mb-3 p-2 border rounded bg-gray-100"
                readonly
            >
                <option value="QRIS">QRIS</option>
            </select>

            {{-- QRIS INFO --}}
            <div class="mb-4 text-center">
                <p class="text-sm text-gray-600 mb-2">
                    Silakan lakukan pembayaran melalui QRIS
                </p>

                <img
                    src="{{ asset('images/qris.png') }}"
                    class="mx-auto w-48 border rounded"
                >

                <p class="text-xs text-red-500 mt-2">
                    * Upload bukti pembayaran untuk menyimpan donasi
                </p>
            </div>

            <textarea
                name="pesan"
                placeholder="Pesan (opsional)"
                class="w-full mb-3 p-2 border rounded"
            >{{ old('pesan') }}</textarea>

            <div class="flex justify-end gap-2">
                <a href="{{ route('uang.index') }}"
                   class="px-4 py-2 border rounded hover:bg-gray-100">
                    Batal
                </a>

                <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Simpan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
