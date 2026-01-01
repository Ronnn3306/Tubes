@extends('layouts.app')

@section('title', 'Edit Donasi')

@section('content')
{{-- BACKDROP --}}
<div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

    {{-- MODAL --}}
    <div class="bg-white w-full max-w-xl rounded-lg shadow-lg p-6 relative">

        {{-- CLOSE (X) --}}
        <a href="{{ route('uang.index') }}"
           class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">
            ✕
        </a>

        <h2 class="text-xl font-bold mb-4 text-center">Edit Donasi</h2>

        <form action="{{ route('uang.update', $donasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <textarea
                name="pesan"
                class="w-full mb-4 p-3 border rounded"
                rows="5"
            >{{ $donasi->pesan }}</textarea>

            <div class="flex justify-end gap-2">
                <a href="{{ route('uang.index') }}"
                   class="px-4 py-2 border rounded hover:bg-gray-100">
                    Batal
                </a>

                <button
                    type="submit"
                    class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Update
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
