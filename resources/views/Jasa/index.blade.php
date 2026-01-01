@extends('layouts.app')

@section('title', 'Jasa')

@section('content')
<div class="p-6">

    {{-- HEADER --}}
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Jasa</h1>
            <p class="text-sm text-gray-500">Kelola daftar jasa yang tersedia</p>
        </div>

                <a href="{{ route('jasa.create') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center gap-2">
                + Tambah Jasa
            </a>

        </button>
    </div>

    {{-- CARD --}}
    <div class="bg-white rounded-xl shadow">

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Nama Jasa</th>
                        <th class="px-6 py-4">Deskripsi</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Penyedia</th>
                        <th class="px-6 py-4">Rating</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($jasas as $jasa)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $jasa->nama }}
                        </td>
                        <td class="text-gray-500 text-sm max-w-xs truncate">
                            {{ $jasa->deskripsi }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            Umum
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            -
                        </td>
                        <td class="text-center">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $jasa->rating ? 'text-yellow-400' : 'text-gray-300' }}">
                                    ⭐
                                </span>
                            @endfor
                        </td>

                        <td class="px-6 py-4 text-center flex justify-center gap-3">
                            <a href="{{ route('jasa.edit', $jasa->id) }}"
                               class="text-blue-600 hover:text-blue-800">
                               ✏️
                            </a>
                            <form action="{{ route('jasa.destroy', $jasa->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Hapus jasa ini?')"
                                    class="text-red-600 hover:text-red-800">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-gray-500 py-10">
                            Belum ada data jasa
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>
@endsection
