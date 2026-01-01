@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- ALERT --}}
    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- PROFIL --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-bold mb-4">Profil Saya</h2>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm">Nama</label>
                <input type="text" name="name"
                    value="{{ auth()->user()->name }}"
                    class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="text-sm">Email</label>
                <input type="email" name="email"
                    value="{{ auth()->user()->email }}"
                    class="w-full border rounded px-4 py-2">
            </div>

            <button class="px-6 py-2 bg-telkom text-white rounded">
                💾 Simpan Profil
            </button>
        </form>
    </div>

    {{-- GANTI PASSWORD --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-bold mb-4">Ganti Password</h2>

        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm">Password Lama</label>
                <input type="password" name="current_password"
                    class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="text-sm">Password Baru</label>
                <input type="password" name="password"
                    class="w-full border rounded px-4 py-2">
            </div>

            <div>
                <label class="text-sm">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded px-4 py-2">
            </div>

            <button class="px-6 py-2 bg-red-500 text-white rounded">
                🔐 Ganti Password
            </button>
        </form>
    </div>

</div>
<hr class="my-6">

<div class="bg-red-50 border border-red-200 p-4 rounded-xl">
    <h3 class="font-bold text-red-600 mb-2">Zona Berbahaya</h3>
    <p class="text-sm text-gray-600 mb-4">
        Menghapus akun bersifat permanen dan tidak dapat dibatalkan.
    </p>

    <form action="{{ route('profile.destroy') }}" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus akun? Data tidak bisa dikembalikan!')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
            Hapus Akun
        </button>
    </form>
</div>
@endsection
