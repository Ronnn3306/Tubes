@extends('layouts.app')

@section('title', 'Donasi')

@section('content')
<div class="p-6">

    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Riwayat Donasi</h1>
            <p class="text-sm text-gray-500">
            </p>
        </div>

        <a href="{{ route('uang.create') }}"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg flex items-center gap-2">
            + Tambah Donasi
        </a>
    </div>

    {{-- CARD --}}
    <div class="bg-white rounded-xl shadow">

        <div class="p-2 border-b">
            
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 text-left">PENDONOR</th>
                        <th class="px-4 py-3">JUMLAH</th>
                        <th class="px-4 py-3">TUJUAN</th>
                        <th class="px-4 py-3">TANGGAL</th>
                        <th class="px-4 py-3">DESKRIPSI</th>
                        <th class="px-4 py-3">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                @forelse ($donasis as $d)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $d->nama_donatur }}</td>

                        <td class="px-4 py-3 text-center">
                            Rp {{ number_format($d->jumlah, 0, ',', '.') }}
                        </td>

                        <td class="px-4 py-3 text-center">
                            {{ $d->metode_pembayaran }}
                        </td>

                        <td class="px-4 py-3 text-center">
                            {{ $d->created_at->format('Y-m-d') }}
                        </td>
                        
                        <td class="px-4 py-3 text-center text-gray-600">
                            {{ $d->pesan ?? '-' }}
                        </td>

                        <td class="px-4 py-3 text-center flex justify-center gap-3">
                            <a href="{{ route('uang.edit', $d->id) }}"
                               class="text-blue-500 hover:text-blue-700">
                                ✏️
                            </a>

                            <form action="{{ route('uang.destroy', $d->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:text-red-700">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            Belum ada data donasi
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
