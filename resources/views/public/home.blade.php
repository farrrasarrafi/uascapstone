<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Valdian Cake - Kue Premium Semarang</title>

    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Feather Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.css">

    <!-- Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        .gradient-accent {
            background: linear-gradient(135deg, #d7a3a0 0%, #c28885 100%);
        }

        .gradient-text {
            background: linear-gradient(135deg, #d7a3a0 0%, #c28885 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .shadow-soft {
            box-shadow: 0 10px 30px rgba(215, 163, 160, 0.1);
        }

        .transition-smooth {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body class="bg-white">

    <!-- HEADER -->
    <header class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">
        <div class="h-1 gradient-accent"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 w-full">
            <div class="h-14 sm:h-16 lg:h-20 flex items-center gap-2 sm:gap-3">

                <a href="{{ route('home') }}"
                    class="flex items-center gradient-accent h-full px-2 sm:px-6 lg:px-10 rounded-br-2xl lg:rounded-br-3xl hover:shadow-soft transition-smooth">
                    <img src="/image/logo-valdian.png" alt="Valdian Cake"
                        class="h-10 sm:h-12 lg:h-[75px] w-auto object-contain">
                </a>

                <nav
                    class="hidden md:flex items-center gap-4 lg:gap-10 ml-2 lg:ml-4 text-gray-600 font-medium text-sm lg:text-base">
                    <a href="{{ route('home') }}" class="hover:gradient-text transition-smooth">Home</a>

                    <a href="{{ route('catalog') }}" class="hover:gradient-text transition-smooth">
                        Katalog
                    </a>

                    <a href="#testimonial" class="hover:gradient-text transition-smooth">Testimoni</a>
                    <a href="/about" class="hover:gradient-text transition-smooth">About US</a>
                </nav>


                <div class="ml-auto flex items-center gap-1 sm:gap-2 lg:gap-3 text-gray-600">
                    <a href="https://maps.google.com/?q=Valdian+Cake+Semarang" target="_blank"
                        class="hidden sm:flex items-center gap-1 sm:gap-2 px-2 sm:px-4 py-2 rounded-lg hover:bg-gray-100 transition-smooth font-medium text-xs sm:text-sm">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        <span>Semarang</span>
                    </a>

                    <a href="/admin"
                        class="hidden sm:flex items-center gap-1 sm:gap-2 px-2 sm:px-4 py-2 rounded-lg hover:bg-gray-100 transition-smooth font-medium text-xs sm:text-sm">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>Admin</span>
                    </a>

                    <button id="mobileMenuBtn"
                        class="md:hidden inline-flex items-center justify-center w-9 h-9 sm:w-10 sm:h-10 rounded-lg hover:bg-gray-100 transition-smooth"
                        aria-label="Open Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6 text-gray-700"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobileMenu" class="md:hidden hidden pb-3 sm:pb-4">
                <div class="bg-gray-50 rounded-xl sm:rounded-2xl border border-gray-200 p-2 sm:p-3 flex flex-col gap-1">
                    <a href="{{ route('home') }}"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">Home</a>
                    <a href="#testimonial"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">Testimoni</a>
                    <a href="/about"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">Tentang
                        Kami</a>
                    <hr class="my-1 sm:my-2">
                    <a href="https://maps.google.com/?q=Valdian+Cake+Semarang" target="_blank"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">📍
                        Semarang</a>
                    <a href="/admin"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">Admin</a>
                </div>
            </div>
        </div>
    </header>

    <div class="h-14 sm:h-16 lg:h-20"></div>

    {{-- HERO (DESKTOP) hanya tampil jika ada promo --}}
    @if ($promos->count())
        <section class="hidden md:block max-w-7xl mx-auto px-4 sm:px-6 mb-8">
            <div class="relative overflow-hidden rounded-3xl shadow-soft bg-white group">
                <div id="slider" class="flex transition-transform duration-700 ease-in-out">
                    @foreach ($promos as $promo)
                        @if ($promo->link)
                            <a href="{{ $promo->link }}" target="_blank" rel="noopener"
                                class="w-full flex-shrink-0 block">
                                <img src="{{ asset('storage/' . $promo->image) }}"
                                    class="w-full flex-shrink-0 h-[360px] lg:h-[520px] object-contain bg-white transition-smooth"
                                    alt="{{ $promo->title ?? 'Hero Promo' }}" />

                            </a>
                        @else
                            <img src="{{ asset('storage/' . $promo->image) }}"
                                class="w-full flex-shrink-0 h-[360px] lg:h-[520px] object-contain bg-white transition-smooth"
                                alt="{{ $promo->title ?? 'Hero Promo' }}" />
                        @endif
                    @endforeach
                </div>

                {{-- dots sesuai jumlah promo --}}
                @if ($promos->count() > 1)
                    <div id="heroDots" class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2">
                        @foreach ($promos as $i => $promo)
                            <span
                                class="dot w-3 h-3 rounded-full cursor-pointer transition-smooth {{ $i === 0 ? 'bg-white shadow-md' : 'bg-white/50' }}"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- HERO (MOBILE) hanya tampil jika ada promo --}}
    @if ($promos->count())
        <section class="block md:hidden max-w-7xl mx-auto px-4 sm:px-6 mb-8">
            <div class="relative overflow-hidden rounded-2xl shadow-soft bg-white group">
                <div id="sliderMobile" class="flex transition-transform duration-700 ease-in-out">
                    @foreach ($promos as $promo)
                        @if ($promo->link)
                            <a href="{{ $promo->link }}" target="_blank" rel="noopener"
                                class="w-full flex-shrink-0 block">
                                <img src="{{ asset('storage/' . $promo->image) }}"
                                    class="w-full object-cover h-[240px] group-hover:scale-105 transition-smooth"
                                    alt="{{ $promo->title ?? 'Hero Promo' }}" />
                            </a>
                        @else
                            <img src="{{ asset('storage/' . $promo->image) }}"
                                class="w-full flex-shrink-0 object-cover h-[240px] group-hover:scale-105 transition-smooth"
                                alt="{{ $promo->title ?? 'Hero Promo' }}" />
                        @endif
                    @endforeach
                </div>

                {{-- dots sesuai jumlah promo --}}
                @if ($promos->count() > 1)
                    <div id="heroDotsMobile" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                        @foreach ($promos as $i => $promo)
                            <span
                                class="dot-mobile w-2.5 h-2.5 rounded-full cursor-pointer transition-smooth {{ $i === 0 ? 'bg-white shadow-md' : 'bg-white/50' }}"></span>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @else
        <section class="block md:hidden max-w-7xl mx-auto px-4 sm:px-6 mb-8">
            <div class="relative overflow-hidden rounded-2xl shadow-soft bg-white">
                <img src="/image/hero-bg1.png" class="w-full h-[240px] object-cover" alt="Hero Mobile" />
            </div>
        </section>
    @endif


    <!-- ✅ PROMO (DINAMIS) -->
    @if ($promos->count())
        <!-- Desktop -->
        <section class="hidden sm:block max-w-7xl mx-auto px-4 sm:px-6 mb-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($promos as $promo)
                    <div
                        class="rounded-2xl overflow-hidden shadow-soft bg-white group hover:shadow-xl transition-smooth">
                        @if ($promo->link)
                            <a href="{{ $promo->link }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/' . $promo->image) }}"
                                    class="w-full h-[180px] sm:h-[220px] lg:h-[240px] object-contain bg-white p-2 transition-smooth"
                                    alt="{{ $promo->title ?? 'Promo' }}">

                            </a>
                        @else
                            <img src="{{ asset('storage/' . $promo->image) }}"
                                class="w-full h-[180px] sm:h-[220px] lg:h-[240px] object-contain bg-white p-2 transition-smooth"
                                alt="{{ $promo->title ?? 'Promo' }}">
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Mobile -->
        <section class="block sm:hidden max-w-7xl mx-auto px-4 sm:px-6 mb-16">
            <div class="flex gap-4 overflow-x-auto pb-2 snap-x snap-mandatory">
                @foreach ($promos as $promo)
                    <div class="min-w-[85%] snap-center rounded-2xl overflow-hidden shadow-soft bg-white">
                        @if ($promo->link)
                            <a href="{{ $promo->link }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/' . $promo->image) }}"
                                    class="w-full h-[170px] object-cover" alt="{{ $promo->title ?? 'Promo' }}">
                            </a>
                        @else
                            <img src="{{ asset('storage/' . $promo->image) }}" class="w-full h-[170px] object-cover"
                                alt="{{ $promo->title ?? 'Promo' }}">
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Filosofi Section (biarkan statis dulu) -->
    <section id="about" class="max-w-6xl mx-auto py-14 sm:py-20 px-4 sm:px-6">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-semibold text-gray-700 text-center mb-10 sm:mb-12"
            data-aos="fade-up">
            Apa saja yang kami Tawarkan?
        </h2>

        <div class="flex flex-col gap-y-16 sm:gap-y-24">
            @foreach ($offerings->take(3) as $i => $o)
                <div class="grid md:grid-cols-2 gap-6 md:gap-8 items-start">
                    {{-- gambar kiri untuk genap, kanan untuk ganjil --}}
                    <div class="{{ $i % 2 === 1 ? 'md:order-2' : '' }}"
                        data-aos="{{ $i % 2 === 1 ? 'fade-left' : 'fade-right' }}" data-aos-duration="1000">
                        <img src="{{ asset('storage/' . $o->image) }}" alt="{{ $o->title }}"
                            class="w-full h-56 sm:h-64 md:h-72 object-cover rounded-2xl shadow-sm">
                    </div>

                    <div class="mt-1 {{ $i % 2 === 1 ? 'md:order-1' : '' }}"
                        data-aos="{{ $i % 2 === 1 ? 'fade-right' : 'fade-left' }}" data-aos-duration="1000">
                        <h3 class="text-xl sm:text-2xl font-semibold text-gray-700 mb-2">
                            {{ $o->title }}
                        </h3>
                        <p class="text-gray-600 text-base sm:text-lg leading-relaxed">
                            {{ $o->description }}
                        </p>
                    </div>
                </div>

                @if (!$loop->last)
                    <hr class="border-t border-gray-200">
                @endif
            @endforeach
        </div>
    </section>


    <!-- ✅ OUR PRODUCT (DINAMIS) -->
    <section id="product-grid" class="max-w-7xl mx-auto px-4 sm:px-6 py-16 sm:py-24 mb-8">
        <h2 class="text-4xl sm:text-5xl md:text-6xl font-bold text-center mb-16 sm:mb-20 gradient-text"
            data-aos="fade-up">
            Our Product
        </h2>

        <div class="flex flex-col gap-10 sm:gap-16">
            @foreach ($productBanners as $banner)
                <a href="{{ route('catalog') }}"
                    class="group relative overflow-hidden rounded-3xl shadow-soft bg-white hover:shadow-xl transition-smooth"
                    data-aos="fade-up">

                    <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->name }}"
                        class="w-full h-[220px] sm:h-[360px] lg:h-[500px] object-cover transition-smooth group-hover:scale-110">

                    {{-- Overlay smoky versi lebih terang --}}
                    <div class="absolute inset-0 bg-black/30 backdrop-blur-[1.5px]"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-black/15 to-transparent"></div>

                    {{-- Konten dibuat center --}}
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-6 sm:px-12">
                        <h3 class="text-white text-2xl sm:text-4xl lg:text-5xl tracking-[0.15em] font-bold"
                            style="font-family:'Playfair Display', serif;">
                            {{ strtoupper($banner->name) }}
                        </h3>

                        <div class="mt-4 sm:mt-6 h-1 w-16 bg-gradient-accent rounded"></div>

                        <span
                            class="mt-3 sm:mt-4 text-white/90 text-xs sm:text-sm tracking-widest uppercase font-semibold">
                            Lihat Katalog →
                        </span>
                    </div>
                </a>
            @endforeach

            <!-- See More Button -->
            <div class="flex justify-center py-8 sm:py-12">
                <a href="{{ route('catalog') }}"
                    class="inline-flex items-center gap-2 px-8 sm:px-10 py-3 sm:py-4 gradient-accent text-white font-semibold rounded-lg hover:shadow-lg transition-smooth">
                    <span>Lihat Katalog Lengkap</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

        </div>
    </section>

    <!-- ✅ TESTIMONIAL (DINAMIS) -->
    <section id="testimonial" class="max-w-6xl mx-auto py-16 sm:py-24 px-4 sm:px-6 mb-8">
        <div class="flex justify-center mb-8">
            <img src="/image/bubble-chat-icon.png" alt="Bubble Chat"
                class="w-16 h-16 sm:w-20 sm:h-20 drop-shadow-sm">
        </div>

        <h2 class="text-4xl sm:text-5xl md:text-6xl font-bold text-center mb-6 sm:mb-8 gradient-text"
            data-aos="fade-up">
            What they Said
        </h2>

        <p class="text-center text-gray-500 text-base sm:text-lg mb-14 sm:mb-16 max-w-2xl mx-auto" data-aos="fade-up"
            data-aos-delay="200">
            Testimoni pelanggan kami dari WhatsApp dan Instagram yang membuktikan kualitas produk kami
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 lg:gap-10">
            @foreach ($testimonialSources as $source)
                <div class="bg-white p-4 sm:p-6 lg:p-8 rounded-xl sm:rounded-2xl shadow-soft hover:shadow-xl transition-smooth group border border-gray-100"
                    data-aos="fade-up" data-aos-duration="1000">

                    <div class="flex items-center mb-4 sm:mb-6">
                        {{-- Icon statis (bisa kamu upgrade pakai field icon nanti) --}}
                        @if (strtolower($source->name) === 'whatsapp')
                            <div
                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gradient-accent flex items-center justify-center flex-shrink-0">
                                <img src="/image/whatsapp-icon.png" alt="WhatsApp"
                                    class="w-5 h-5 sm:w-6 sm:h-6 object-contain">
                            </div>
                        @elseif(strtolower($source->name) === 'instagram')
                            <div
                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gradient-to-br from-pink-500 to-purple-500 flex items-center justify-center flex-shrink-0">
                                <img src="/image/instagram-icon.png" alt="Instagram"
                                    class="w-5 h-5 sm:w-6 sm:h-6 object-contain">
                            </div>
                        @else
                            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-gray-200 flex-shrink-0"></div>
                        @endif

                        <div class="ml-3 sm:ml-4 flex-1 min-w-0">
                            <h3 class="text-base sm:text-lg font-bold text-gray-800 truncate">
                                Dari {{ $source->name }}
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-500 font-medium">{{ $source->items->count() }}
                                testimoni</p>
                        </div>
                    </div>

                    <div class="testimonial-carousel relative flex justify-center">
                        @foreach ($source->items as $idx => $item)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                alt="{{ $source->name }} {{ $idx + 1 }}"
                                class="carousel-item w-full max-w-xs sm:max-w-sm h-auto mx-auto rounded-xl {{ $idx === 0 ? '' : 'hidden' }}">
                        @endforeach

                        @if ($source->items->count() > 1)
                            <button
                                class="prev absolute top-1/2 left-1 sm:left-0 -translate-y-1/2 bg-white/95 backdrop-blur border border-gray-200 p-1.5 sm:p-2.5 rounded-full hover:bg-white shadow-soft transition-smooth">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button
                                class="next absolute top-1/2 right-1 sm:right-0 -translate-y-1/2 bg-white/95 backdrop-blur border border-gray-200 p-1.5 sm:p-2.5 rounded-full hover:bg-white shadow-soft transition-smooth">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Floating Contact Button -->
    <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50 flex flex-col items-end">
        <button id="contactToggle"
            class="group p-3 sm:p-4 bg-gradient-accent rounded-full shadow-xl hover:scale-110 transition-smooth border border-white/20 backdrop-blur-sm">
            <img src="/image/whatsapp-icon.png" alt="Telepon"
                class="w-8 h-8 sm:w-10 sm:h-10 md:w-12 md:h-12 object-contain group-hover:scale-110 transition-smooth">
        </button>

        <div id="contactMenu" class="flex flex-col items-center mt-3 sm:mt-4 space-y-2 sm:space-y-3 hidden">
            <a href="https://wa.me/6285798209687" target="_blank" title="Chat WhatsApp"
                class="p-2 sm:p-3 rounded-full shadow-xl hover:scale-110 transition-smooth bg-white hover:bg-gray-50 border border-gray-200">
                <img src="/image/whatsapp-icon.png" alt="WhatsApp" class="w-5 h-5 sm:w-6 sm:h-6 object-contain">
            </a>
            <a href="https://instagram.com/valdiancake_smg" target="_blank" title="Follow Instagram"
                class="p-2 sm:p-3 rounded-full shadow-xl hover:scale-110 transition-smooth bg-white hover:bg-gray-50 border border-gray-200">
                <img src="/image/instagram-icon.png" alt="Instagram" class="w-5 h-5 sm:w-6 sm:h-6 object-contain">
            </a>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="w-full py-8 sm:py-12 lg:py-16 px-4 sm:px-6 mt-12 sm:mt-16 gradient-accent text-white">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-6 sm:mb-8">
                <div class="flex flex-col gap-3 sm:gap-4">
                    <h3 class="font-bold text-base sm:text-lg">Navigasi</h3>
                    <a href="/about"
                        class="hover:text-white/80 transition-smooth font-medium text-sm sm:text-base">Tentang Kami</a>
                    <a href="#testimonial"
                        class="hover:text-white/80 transition-smooth font-medium text-sm sm:text-base">Testimoni</a>
                    <a href="#product-grid"
                        class="hover:text-white/80 transition-smooth font-medium text-sm sm:text-base">Katalog
                        Produk</a>
                </div>
                <div class="flex flex-col gap-3 sm:gap-4">
                    <h3 class="font-bold text-base sm:text-lg">Hubungi Kami</h3>
                    <a href="https://wa.me/6285798209687" target="_blank"
                        class="hover:text-white/80 transition-smooth font-medium text-sm sm:text-base">WhatsApp</a>
                    <a href="https://instagram.com/valdiancake_smg" target="_blank"
                        class="hover:text-white/80 transition-smooth font-medium text-sm sm:text-base">Instagram</a>
                </div>
                <div class="flex flex-col gap-3 sm:gap-4">
                    <h3 class="font-bold text-base sm:text-lg">Lokasi</h3>
                    <a href="https://maps.google.com/?q=Valdian+Cake+Semarang" target="_blank"
                        class="hover:text-white/80 transition-smooth font-medium text-sm sm:text-base">Semarang,
                        Indonesia</a>
                </div>
            </div>
            <div class="border-t border-white/20 pt-6 sm:pt-8 text-center">
                <p class="text-white/80 text-xs sm:text-sm">© {{ date('Y') }} <span class="font-bold">Valdian
                        Cake</span>.
                    All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenuBtn?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

        // Floating contact toggle
        const toggleButton = document.getElementById('contactToggle');
        const contactMenu = document.getElementById('contactMenu');
        toggleButton?.addEventListener('click', () => contactMenu.classList.toggle('hidden'));

        // Slider (desktop)
        const slider = document.getElementById('slider');
        const dots = document.querySelectorAll('#heroDots .dot');
        let indexDesktop = 0;
        const totalSlidesDesktop = slider?.children?.length || 0;

        if (slider && totalSlidesDesktop > 1) {
            setInterval(() => {
                indexDesktop = (indexDesktop + 1) % totalSlidesDesktop;
                slider.style.transform = `translateX(-${indexDesktop * 100}%)`;

                dots.forEach((dot, i) => {
                    dot.classList.toggle('bg-white', i === indexDesktop);
                    dot.classList.toggle('bg-white/50', i !== indexDesktop);
                });
            }, 4000);
        }

        // Slider (mobile)
        const sliderMobile = document.getElementById('sliderMobile');
        const dotsMobile = document.querySelectorAll('#heroDotsMobile .dot-mobile');
        let indexMobile = 0;
        const totalSlidesMobile = sliderMobile?.children?.length || 0;

        if (sliderMobile && totalSlidesMobile > 1) {
            setInterval(() => {
                indexMobile = (indexMobile + 1) % totalSlidesMobile;
                sliderMobile.style.transform = `translateX(-${indexMobile * 100}%)`;

                dotsMobile.forEach((dot, i) => {
                    dot.classList.toggle('bg-white', i === indexMobile);
                    dot.classList.toggle('bg-white/50', i !== indexMobile);
                });
            }, 4000);
        }

        // ✅ Carousel testimonial dinamis
        function initManualCarousel(container) {
            const images = container.querySelectorAll('.carousel-item');
            if (images.length <= 1) return;

            let currentIndex = 0;
            const showImage = (idx) => images.forEach((img, i) => img.classList.toggle('hidden', i !== idx));

            const prevBtn = container.querySelector('.prev');
            const nextBtn = container.querySelector('.next');

            prevBtn?.addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                showImage(currentIndex);
            });

            nextBtn?.addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % images.length;
                showImage(currentIndex);
            });

            showImage(currentIndex);
        }

        document.querySelectorAll('.testimonial-carousel').forEach(initManualCarousel);
    </script>
</body>

</html>
