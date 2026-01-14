<aside id="sidebar"
    class="w-64 bg-white border-r border-gray-200 transition-all duration-300 overflow-hidden flex flex-col">
    <!-- Sidebar Header -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg gradient-accent flex items-center justify-center text-white font-bold">
                VC
            </div>
            <div class="hidden">
                <h2 class="font-bold text-gray-800">Valdian</h2>
                <p class="text-xs text-gray-500">Admin</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 overflow-y-auto">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-3m2-2l6-2 6 2 2 3M7 7l6-2m6 2v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7m14 0l2-3m-2 3v10a1 1 0 01-1 1h-2.5a1 1 0 01-1-1v-10m0 0V5a1 1 0 011-1h2a1 1 0 011 1v2m0 0a1 1 0 011 1v10a1 1 0 01-1 1h-2a1 1 0 01-1-1V7a1 1 0 011-1h2z" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
            </li>

            <!-- Separator -->
            <li class="py-2">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4">Konten</p>
            </li>

            <!-- Promo -->
            <li>
                <a href="{{ route('admin.promos.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.promos.*') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span class="font-medium">Promo</span>
                </a>
            </li>

            <!-- Product Banners -->
            <li>
                <a href="{{ route('admin.product-banners.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.product-banners.*') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium">Produk</span>
                </a>
            </li>

            <!-- Testimonials -->
            <li>
                <a href="{{ route('admin.testimonial-sources.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.testimonial-sources.*') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span class="font-medium">Testimoni</span>
                </a>
            </li>

            <!-- Offerings -->
            <li>
                <a href="{{ route('admin.offerings.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.offerings.*') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 1.343-3 3v6h6v-6c0-1.657-1.343-3-3-3zM7 20h10M8 8V6a4 4 0 118 0v2" />
                    </svg>
                    <span class="font-medium">Offering</span>
                </a>
            </li>
            <li class="py-2">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider px-4">About Us</p>
            </li>

            <li>
                <a href="{{ route('admin.about-pages.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.about-pages.*') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="font-medium">About Page</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.owners.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.owners.*') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="font-medium">Owner</span>
                </a>
            </li>

            <li>
                <a href="{{ route('admin.team-members.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.team-members.*') ? 'gradient-accent text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <span class="font-medium">Our Team</span>
                </a>
            </li>

        </ul>
    </nav>

    <!-- Sidebar Footer -->
    <div class="border-t border-gray-200 p-4">
        <div class="text-xs text-gray-500 text-center">
            <p class="font-semibold text-gray-600">Valdian Cake Admin</p>
            <p class="mt-1">v1.0</p>
        </div>
    </div>
</aside>
