 <a href="{{ route('profile') }}"
   class="flex items-center px-4 py-3 rounded-xl
   {{ request()->routeIs('profile') ? 'bg-telkom text-white' : 'hover:bg-gray-100 text-gray-700' }}">
    👤 <span class="ml-2">Profil</span>
</a>