@if (Route::has('login'))
    <div class="fixed top-6 right-6 space-x-4">
        @auth
            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 border rounded">Dashboard</a>
        @else
            <a href="{{ route('login') }}"
               class="px-4 py-2 border rounded">Login</a>

            <a href="{{ route('register') }}"
               class="px-4 py-2 border rounded">Register</a>
        @endauth
    </div>
@endif
