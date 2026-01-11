@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <!-- Welcome Section -->
        <div class="gradient-accent rounded-2xl p-8 text-white shadow-lg">
            <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name ?? 'Admin' }}! 👋</h1>
            <p class="text-white/90 text-lg">Kelola konten homepage Valdian Cake dari sini</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <!-- Promos Card -->
            <div class="bg-white rounded-xl shadow p-6 border border-gray-100 hover:shadow-lg transition">
                <div class="flex items-start justify-between mb-4">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <a href="{{ route('admin.promos.index') }}"
                        class="text-blue-600 hover:text-blue-700 font-semibold text-sm">Kelola →</a>
                </div>
                <h3 class="text-gray-600 font-medium text-sm mb-1">Total Promo</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $promoCount ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-2">Promo aktif di homepage</p>
            </div>

            <!-- Products Card -->
            <div class="bg-white rounded-xl shadow p-6 border border-gray-100 hover:shadow-lg transition">
                <div class="flex items-start justify-between mb-4">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <a href="{{ route('admin.product-banners.index') }}"
                        class="text-green-600 hover:text-green-700 font-semibold text-sm">Kelola →</a>
                </div>
                <h3 class="text-gray-600 font-medium text-sm mb-1">Banner Produk</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $productCount ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-2">Kategori produk ditampilkan</p>
            </div>

            <!-- Testimonials Card -->
            <div class="bg-white rounded-xl shadow p-6 border border-gray-100 hover:shadow-lg transition">
                <div class="flex items-start justify-between mb-4">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <a href="{{ route('admin.testimonial-sources.index') }}"
                        class="text-purple-600 hover:text-purple-700 font-semibold text-sm">Kelola →</a>
                </div>
                <h3 class="text-gray-600 font-medium text-sm mb-1">Testimoni</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $testimonialCount ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-2">Sumber testimoni tersimpan</p>
            </div>

            <!-- Offerings Card -->
            <div class="bg-white rounded-xl shadow p-6 border border-gray-100 hover:shadow-lg transition">
                <div class="flex items-start justify-between mb-4">
                    <div class="p-3 bg-orange-100 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 1.343-3 3v6h6v-6c0-1.657-1.343-3-3-3zM7 20h10M8 8V6a4 4 0 118 0v2" />
                        </svg>
                    </div>
                    <a href="{{ route('admin.offerings.index') }}"
                        class="text-orange-600 hover:text-orange-700 font-semibold text-sm">Kelola →</a>
                </div>
                <h3 class="text-gray-600 font-medium text-sm mb-1">Offering</h3>
                <p class="text-3xl font-bold text-gray-900">{{ $offeringCount ?? 0 }}</p>
                <p class="text-xs text-gray-500 mt-2">Offering aktif ditampilkan</p>
            </div>
        </div>

        <!-- Quick Start Section -->
        <div class="bg-white rounded-xl shadow border border-gray-100 p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">⚡ Mulai Cepat</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <a href="{{ route('admin.promos.create') }}"
                    class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition">
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Tambah Promo Baru</h3>
                        <p class="text-sm text-gray-500">Buat promo menarik untuk pelanggan</p>
                    </div>
                </a>

                <a href="{{ route('admin.product-banners.create') }}"
                    class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-green-50 hover:border-green-300 transition">
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Tambah Banner Produk</h3>
                        <p class="text-sm text-gray-500">Tampilkan kategori produk baru</p>
                    </div>
                </a>

                <a href="{{ route('admin.testimonial-sources.create') }}"
                    class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-300 transition">
                    <div class="p-3 bg-purple-100 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Tambah Sumber Testimoni</h3>
                        <p class="text-sm text-gray-500">Tambah saluran testimoni pelanggan</p>
                    </div>
                </a>

                <a href="{{ route('admin.offerings.create') }}"
                    class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-orange-50 hover:border-orange-300 transition">
                    <div class="p-3 bg-orange-100 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Tambah Offering Baru</h3>
                        <p class="text-sm text-gray-500">Tambahkan offering yang ditampilkan</p>
                    </div>
                </a>

                <a href="/" target="_blank"
                    class="flex items-center gap-4 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-gray-300 transition">
                    <div class="p-3 bg-gray-100 rounded-lg">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900">Lihat Website</h3>
                        <p class="text-sm text-gray-500">Buka homepage di tab baru</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Items Section -->
        @if ($recentPromos->count() || $recentProducts->count() || $recentTestimonials->count() || $recentOfferings->count())
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Recent Promos -->
                @if ($recentPromos->count())
                    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Promo Terbaru</h3>
                            <a href="{{ route('admin.promos.index') }}"
                                class="text-sm text-blue-600 hover:text-blue-700">Lihat semua →</a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($recentPromos as $promo)
                                <div class="flex items-center gap-3 pb-3 border-b border-gray-100 last:border-0">
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                        @if ($promo->image)
                                            <img src="{{ asset('storage/' . $promo->image) }}"
                                                class="w-full h-full object-cover" alt="{{ $promo->title }}">
                                        @else
                                            <svg class="w-full h-full text-gray-400 p-2" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-800 truncate text-sm">
                                            {{ $promo->title ?? 'Promo' }}</p>
                                        <p class="text-xs text-gray-500">{{ $promo->created_at->format('d M Y') }}</p>
                                    </div>
                                    <a href="{{ route('admin.promos.edit', $promo) }}"
                                        class="text-blue-600 hover:text-blue-700 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Recent Products -->
                @if ($recentProducts->count())
                    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Banner Terbaru</h3>
                            <a href="{{ route('admin.product-banners.index') }}"
                                class="text-sm text-green-600 hover:text-green-700">Lihat semua →</a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($recentProducts as $product)
                                <div class="flex items-center gap-3 pb-3 border-b border-gray-100 last:border-0">
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden flex-shrink-0">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                class="w-full h-full object-cover" alt="{{ $product->name }}">
                                        @else
                                            <svg class="w-full h-full text-gray-400 p-2" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-800 truncate text-sm">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->created_at->format('d M Y') }}</p>
                                    </div>
                                    <a href="{{ route('admin.product-banners.edit', $product) }}"
                                        class="text-green-600 hover:text-green-700 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Recent Testimonials -->
                @if ($recentTestimonials->count())
                    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Testimoni Terbaru</h3>
                            <a href="{{ route('admin.testimonial-sources.index') }}"
                                class="text-sm text-purple-600 hover:text-purple-700">Lihat semua →</a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($recentTestimonials as $source)
                                <div class="flex items-center gap-3 pb-3 border-b border-gray-100 last:border-0">
                                    <div
                                        class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-purple-600 text-white flex items-center justify-center flex-shrink-0 font-semibold text-sm">
                                        {{ substr($source->name, 0, 1) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-800 truncate text-sm">{{ $source->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $source->created_at->format('d M Y') }}</p>
                                    </div>
                                    <a href="{{ route('admin.testimonial-sources.edit', $source) }}"
                                        class="text-purple-600 hover:text-purple-700 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Recent Offerings -->
                @if ($recentOfferings->count())
                    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Offering Terbaru</h3>
                            <a href="{{ route('admin.offerings.index') }}"
                                class="text-sm text-orange-600 hover:text-orange-700">Lihat semua →</a>
                        </div>

                        <div class="space-y-3">
                            @foreach ($recentOfferings as $offering)
                                <div class="flex items-center gap-3 pb-3 border-b border-gray-100 last:border-0">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-orange-50 text-orange-700 flex items-center justify-center flex-shrink-0 font-semibold text-sm">
                                        {{ strtoupper(substr(($offering->title ?? $offering->name ?? 'O'), 0, 1)) }}
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-800 truncate text-sm">
                                            {{-- GANTI FIELD INI kalau offering kamu bukan title/name --}}
                                            {{ $offering->title ?? $offering->name ?? 'Offering' }}
                                        </p>
                                        <p class="text-xs text-gray-500">{{ $offering->created_at->format('d M Y') }}</p>
                                    </div>

                                    <a href="{{ route('admin.offerings.edit', $offering) }}"
                                        class="text-orange-600 hover:text-orange-700 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Info Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <h3 class="font-bold text-blue-900 mb-2">💡 Tips</h3>
                <p class="text-sm text-blue-800">Selalu simpan perubahan Anda sebelum meninggalkan halaman untuk memastikan
                    data tidak hilang.</p>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                <h3 class="font-bold text-green-900 mb-2">✅ Update Terbaru</h3>
                <p class="text-sm text-green-800">Admin panel telah diperbarui dengan desain modern dan performa yang lebih
                    baik.</p>
            </div>
        </div>
    </div>
@endsection
