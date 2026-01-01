@extends('layouts.app')

@section('title', 'Tambah Jasa')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">Tambah Jasa</h2>

    <form action="{{ route('jasa.store') }}" method="POST">
        @csrf

        {{-- NAMA --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Nama Jasa</label>
            <input type="text" name="nama" class="w-full border rounded p-2" required>
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border rounded p-2" required></textarea>
        </div>

        {{-- PENYEDIA --}}
        <div class="mb-3">
            <label class="block mb-1 font-medium">Penyedia</label>
            <textarea name="penyedia" class="w-full border rounded p-2" required></textarea>
        </div>

        {{-- RATING --}}
        <div class="mb-4">
            <label class="block mb-2 font-medium">Rating</label>
            <div class="flex gap-4">
                @for ($i = 1; $i <= 5; $i++)
                    <label class="flex items-center gap-1 cursor-pointer">
                        <input type="radio" name="rating" value="{{ $i }}" required>
                        <span class="text-yellow-400 text-lg">★</span>
                        <span>{{ $i }}</span>
                    </label>
                @endfor
            </div>
        </div>

        {{-- BUTTON --}}
        <div class="flex justify-end gap-2">
            <a href="{{ route('jasa.index') }}" class="px-4 py-2 border rounded">
                Batal
            </a>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </div>

    </form>

</div>
@endsection
