@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto px-6 py-8">

    {{-- HEADER --}}
    <div class="bg-gradient-to-r from-[#8a1b28] to-[#c72e45] rounded-2xl p-8 mb-8 text-white shadow-xl">
        <h2 class="text-3xl font-bold mb-3">Mari Saling Berbagi!</h2>

        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('barang.index') }}"
               class="bg-blue-500 text-white px-5 py-3 rounded-xl font-bold shadow">
                📦 Donasi Barang
            </a>

            <a href="{{ route('uang.index') }}"
               class="bg-yellow-400 text-yellow-900 px-5 py-3 rounded-xl font-bold shadow">
                💰 Donasi Uang
            </a>

            <a href="{{ route('jasa.index') }}"
               class="bg-blue-500 text-white px-5 py-3 rounded-xl font-bold shadow">
                🤝 Donasi Jasa
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">

        {{-- BARANG --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center">
            <div class="p-3 bg-red-100 text-red-600 rounded-xl mr-4">📦</div>
            <div>
                <p class="text-gray-500 text-sm">Barang</p>
                <h3 class="text-2xl font-bold">
                    {{ $jumlahBarang ?? 0 }} Item
                </h3>
            </div>
        </div>

        {{-- UANG --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center">
            <div class="p-3 bg-yellow-100 text-yellow-600 rounded-xl mr-4">💰</div>
            <div>
                <p class="text-gray-500 text-sm">Dana</p>
                <h3 class="text-2xl font-bold">
                    Rp {{ number_format($totalUang ?? 0, 0, ',', '.') }}
                </h3>
            </div>
        </div>

        {{-- JASA --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border flex items-center">
            <div class="p-3 bg-blue-100 text-blue-600 rounded-xl mr-4">🤝</div>
            <div>
                <p class="text-gray-500 text-sm">Jasa</p>
                <h3 class="text-2xl font-bold">
                    {{ $jumlahJasa ?? 0 }} Layanan
                </h3>
            </div>
        </div>

    </div>

    {{-- DONASI BARANG TERBARU --}}
    <div>
        <h3 class="text-xl font-bold mb-4 text-gray-800">Donasi Barang Terbaru</h3>

        @if(isset($barangs) && $barangs->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($barangs as $barang)
                    <div class="bg-white rounded-2xl shadow border p-5">
                        <h4 class="font-bold text-lg mb-1">
                            {{ $barang->nama_barang }}
                        </h4>

                        <p class="text-sm text-gray-600 mb-3">
                            {{ Str::limit($barang->deskripsi, 60) }}
                        </p>

                        <span class="inline-block text-xs bg-red-100 text-red-600 px-3 py-1 rounded-full">
                            📦 Donasi Barang
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white p-6 rounded-xl border text-gray-500">
                Belum ada donasi barang.
            </div>
        @endif
    </div>

</div>
@endsection
