@extends('layouts.app')

@section('title', 'Edit Jasa')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">Edit Jasa</h2>

    <form action="{{ route('jasa.update', $jasa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-semibold">Nama Jasa</label>
            <input type="text" name="nama" value="{{ $jasa->nama }}" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold">Deskripsi</label>
            <textarea name="deskripsi" class="w-full border rounded p-2">{{ $jasa->deskripsi }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold">Penyedia</label>
            <input type="text" name="penyedia" value="{{ $jasa->penyedia }}" class="w-full border rounded p-2">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-semibold">Rating (1–5)</label>
            <input type="number" name="rating" value="{{ $jasa->rating }}" min="1" max="5" class="w-full border rounded p-2">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>

</div>
@endsection
