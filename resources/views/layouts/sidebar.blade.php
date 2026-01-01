<aside class="w-64 bg-white border-r border-gray-200 flex flex-col">

    {{-- LOGO --}}
    <div class="h-20 flex items-center justify-center border-b gap-x-3">
        <div class="h-10 w-10 rounded-full bg-red-50 border border-red-100 flex items-center justify-center shadow-sm text-xl select-none">
            ❤️
        </div>
        <span class="font-bold text-xl text-telkom">Si Kamba</span>
    </div>

    {{-- USER (DITAMBAH LINK PROFIL, TANPA HAPUS KODE LAMA) --}}
    <div class="p-6">
        <a href="{{ route('profile') }}"
           class="flex items-center p-3 bg-red-50 rounded-xl border hover:bg-red-100 transition">

            <div class="h-10 w-10 rounded-full bg-telkom text-white flex items-center justify-center font-bold">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="ml-3">
                <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
            </div>
        </a>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 px-4 space-y-2">

        {{-- Profil (DITAMBAHKAN, TIDAK MENGGANGGU MENU LAMA) --}}
        <a href="{{ route('profile') }}"
           class="flex items-center px-4 py-3 rounded-xl font-medium
           {{ request()->routeIs('profile') ? 'bg-telkom text-white' : 'hover:bg-gray-100 text-gray-700' }}">
            👤 <span class="ml-2">Profil</span>
        </a>

        {{-- Beranda --}}
        <a href="{{ route('dashboard') }}"
           class="flex items-center px-4 py-3 rounded-xl font-medium
           {{ request()->routeIs('dashboard') ? 'bg-telkom text-white' : 'hover:bg-gray-100 text-gray-700' }}">
            🏠 <span class="ml-2">Beranda</span>
        </a>

        {{-- Barang --}}
        <a href="{{ route('barang.index') }}"
           class="flex items-center px-4 py-3 rounded-xl font-medium
           {{ request()->routeIs('barang.*') ? 'bg-telkom text-white' : 'hover:bg-gray-100 text-gray-700' }}">
            📦 <span class="ml-2">Barang</span>
        </a>

        {{-- Donasi --}}
        <a href="{{ route('uang.index') }}"
           class="flex items-center px-4 py-3 rounded-xl font-medium
           {{ request()->routeIs('uang.*') ? 'bg-telkom text-white' : 'hover:bg-gray-100 text-gray-700' }}">
            💰 <span class="ml-2">Donasi</span>
        </a>

        {{-- Jasa --}}
        <a href="{{ route('jasa.index') }}"
           class="flex items-center px-4 py-3 rounded-xl font-medium
           {{ request()->routeIs('jasa.*') ? 'bg-telkom text-white' : 'hover:bg-gray-100 text-gray-700' }}">
            🤝 <span class="ml-2">Jasa</span>
        </a>

        @if(auth()->check() && auth()->user()->role === 'admin')
        <li>
            <a href="{{ route('admin.users.index') }}">
                👥 Kelola Akun User
            </a>
        </li>
        @endif


    </nav>

    {{-- LOGOUT --}}
    <div class="p-4 border-t">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex items-center gap-2 text-gray-600 hover:text-red-600">
                🚪 Keluar
            </button>
        </form>
    </div>

</aside>
