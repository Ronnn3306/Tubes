@extends('layouts.app')

@section('title', 'Pembayaran QRIS')

@section('content')
<div class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="bg-white p-6 rounded-xl shadow-lg text-center max-w-md w-full">

        <h2 class="text-xl font-bold mb-4">Scan QRIS untuk Membayar</h2>

        <p class="mb-2 text-gray-600">
            Atas nama: <b>{{ $donasi->nama_donatur }}</b>
        </p>

        <p class="mb-4 text-gray-600">
            Jumlah: <b>Rp {{ number_format($donasi->jumlah,0,',','.') }}</b>
        </p>

        <img
            src="{{ asset('images/qris.png') }}"
            class="mx-auto w-56 border rounded mb-4"
        >

        <p class="text-sm text-red-500 mb-4">
            Silakan scan QRIS di atas untuk menyelesaikan pembayaran
        </p>

        <a href="{{ route('uang.index') }}"
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Selesai
        </a>

    </div>
</div>
@endsection
