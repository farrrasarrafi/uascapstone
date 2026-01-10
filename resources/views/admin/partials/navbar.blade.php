<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex items-center justify-between">
            <!-- Left: Menu Toggle -->
            <div class="flex items-center gap-4">
                <button id="sidebarToggle" class="p-2 hover:bg-gray-100 rounded-lg transition" aria-label="Toggle sidebar">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="hidden sm:block">
                    <h1 class="text-xl font-bold text-gray-800">Valdian Cake</h1>
                    <p class="text-xs text-gray-500">Admin Panel</p>
                </div>
            </div>

            <!-- Right: User Menu -->
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-3 px-4 py-2 rounded-lg bg-gray-50">
                    <span class="text-sm text-gray-600">{{ Auth::user()->name ?? 'Admin' }}</span>
                </div>

                <button id="userMenuToggle" class="p-2 hover:bg-gray-100 rounded-lg transition" aria-label="User menu">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 9H9m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </button>

                <div id="userMenu"
                    class="hidden absolute top-16 right-4 bg-white border border-gray-200 rounded-lg shadow-lg overflow-hidden z-50 w-48">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full text-left px-4 py-3 hover:bg-red-50 text-sm text-red-600 font-medium transition">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    document.getElementById('userMenuToggle')?.addEventListener('click', function() {
        const menu = document.getElementById('userMenu');
        menu?.classList.toggle('hidden');
    });

    document.addEventListener('click', function(event) {
        const menu = document.getElementById('userMenu');
        const toggle = document.getElementById('userMenuToggle');
        if (!menu?.contains(event.target) && !toggle?.contains(event.target)) {
            menu?.classList.add('hidden');
        }
    });
</script>
