<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Produk - Valdian Cake</title>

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

        .product-card {
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.10);
        }

        .product-image {
            transition: transform .35s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.08);
        }

        .product-overlay {
            opacity: 0;
            transition: opacity .25s ease;
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .product-titlebox {
            transition: background-color .25s ease, border-color .25s ease;
        }

        .product-card:hover .product-titlebox {
            background: rgba(215, 163, 160, 0.10);
            border-color: rgba(194, 136, 133, 0.65);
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
                    <a href="{{ route('catalog') }}"
                        class="hover:gradient-text transition-smooth font-semibold gradient-text">Katalog</a>
                    <a href="{{ route('home') }}#testimonial" class="hover:gradient-text transition-smooth">Testimoni</a>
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

                <div id="mobileMenu" class="md:hidden hidden pb-3 sm:pb-4">
                    <div
                        class="bg-gray-50 rounded-xl sm:rounded-2xl border border-gray-200 p-2 sm:p-3 flex flex-col gap-1">
                        <a href="{{ route('home') }}"
                            class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">Home</a>
                        <a href="{{ route('catalog') }}"
                            class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white gradient-text font-semibold transition-smooth text-sm sm:text-base">Katalog</a>
                        <a href="{{ route('home') }}#testimonial"
   class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">
   Testimoni
</a>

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
        </div>
    </header>

    <div class="h-14 sm:h-16 lg:h-20"></div>

    <!-- CATALOG HEADER -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
        <div class="text-center">
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold text-center mb-4 sm:mb-6 gradient-text"
                data-aos="fade-up">
                Katalog Produk
            </h1>
            <p class="text-center text-gray-600 text-base sm:text-lg max-w-2xl mx-auto" data-aos="fade-up"
                data-aos-delay="200">
                Jelajahi koleksi lengkap produk premium kami yang siap memenuhi setiap momen istimewa Anda
            </p>
        </div>
    </section>

    <!-- PRODUCTS GRID -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-16 sm:pb-24">
        @if ($products->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                @foreach ($products as $product)
    @php
        $waNumber = '6285798209687';

        $message = "Halo Admin Valdian Cake, saya ingin memesan {$product->name}. Mohon info Untuk harga, ukuran, pilihan rasa, serta estimasi pengerjaan. Terima kasih.";

        $waLink = "https://wa.me/" . $waNumber . "?text=" . urlencode($message);
    @endphp

    <a href="{{ $waLink }}" target="_blank"
        class="product-card group block rounded-2xl bg-white shadow-soft overflow-hidden"
        data-aos="fade-up">


                        <!-- Image -->
                        <div class="relative w-full aspect-[4/3] bg-gray-100 overflow-hidden">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="product-image w-full h-full object-cover">

                            <!-- Hover Overlay -->
                            <div class="product-overlay absolute inset-0 bg-black/35 flex items-center justify-center">
                                <span
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/95 text-gray-900 text-sm font-semibold">
                                    Tanya
                                    <span class="text-lg leading-none">→</span>
                                </span>
                            </div>
                        </div>

                        <!-- Bottom Title Box -->
                        <div
                            class="product-titlebox bg-white border border-[#b91c1c] border-t-0 px-6 py-10 min-h-[120px] flex items-end">
                            <h3 class="text-[#b91c1c] font-bold text-xl sm:text-2xl"
                                style="font-family:'Playfair Display', serif;">
                                {{ $product->name }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <svg class="mx-auto w-16 h-16 sm:w-20 sm:h-20 text-gray-300 mb-4" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M20 7l-8-4-8 4m0 0l8 4m-8-4v10l8 4m0-10l8 4m-8-4v10m0-10l8-4" />
                </svg>
                <p class="text-gray-500 text-lg font-medium">Belum ada produk tersedia</p>
            </div>
        @endif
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
                <a href="{{ route('home') }}#testimonial" class="hover:text-white/80 transition-smooth ...">Testimoni</a>
                <a href="{{ route('catalog') }}"
                    class="hover:text-white/80 transition-smooth font-medium text-sm sm:text-base">Katalog Produk</a>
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
            <p class="text-white/80 text-xs sm:text-sm">
                © {{ date('Y') }} <span class="font-bold">Valdian Cake</span>. All rights reserved.
            </p>
        </div>
    </div>
</footer>


    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
    AOS.init();

    // Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Close menu when link is clicked
    const mobileLinks = mobileMenu.querySelectorAll('a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
    });

    // Floating contact toggle
    const toggleButton = document.getElementById('contactToggle');
    const contactMenu = document.getElementById('contactMenu');
    toggleButton?.addEventListener('click', () => contactMenu.classList.toggle('hidden'));
</script>


</body>

</html>
