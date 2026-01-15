<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - Valdian Cake</title>

    <!-- AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
    </style>
</head>

<body class="bg-gray-50">
    @php
        // Fallback agar halaman tidak error kalau data belum diisi
        $heroTitle = $about->hero_title ?? 'About Valdian Cake';
        $heroSubtitle = $about->hero_subtitle ?? 'Kenalan lebih dekat dengan owner dan tim kami.';
        $heroBg = !empty($about?->hero_background) ? asset('storage/' . $about->hero_background) : null;
        $heroImages = is_array($about?->hero_images) ? $about->hero_images : [];
    @endphp

    <!-- HEADER -->
    <header class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur shadow-sm">
        <div class="h-2 bg-[#d7a3a0]"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="h-16 sm:h-20 flex items-center gap-3">

                <!-- LOGO -->
                <a href="{{ route('home') }}"
                    class="flex items-center bg-[#d7a3a0] h-full px-4 sm:px-10 rounded-br-[24px] sm:rounded-br-[32px]">
                    <img src="/image/logo-valdian.png" alt="Valdian Cake"
                        class="h-12 sm:h-[75px] w-auto object-contain">
                </a>

                <!-- DESKTOP MENU -->
                <nav
                    class="hidden md:flex items-center gap-4 lg:gap-10 ml-2 lg:ml-4 text-gray-600 font-medium text-sm lg:text-base">
                    <a href="{{ route('home') }}" class="hover:gradient-text transition-smooth">Home</a>

                    <a href="{{ route('catalog') }}" class="hover:gradient-text transition-smooth">
                        Katalog
                    </a>

                    <a href="#testimonial" class="hover:gradient-text transition-smooth">Testimoni</a>
                    <a href="/about" class="hover:gradient-text transition-smooth">About US</a>
                </nav>

                <div class="ml-auto flex items-center gap-2 sm:gap-3 text-gray-600">

                    <!-- LOCATION -->
                    <a href="https://maps.google.com/?q=Valdian+Cake+Semarang" target="_blank"
                        class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-full hover:bg-gray-100 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#d7a3a0]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c1.38 0 2.5-1.12 2.5-2.5S13.38 6 12 6 9.5 7.12 9.5 8.5 10.62 11 12 11z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 22s8-6.5 8-13a8 8 0 10-16 0c0 6.5 8 13 8 13z" />
                        </svg>
                        <span class="text-sm font-medium">Semarang</span>
                    </a>

                    <a href="/admin"
                        class="hidden sm:flex items-center gap-1 sm:gap-2 px-2 sm:px-4 py-2 rounded-lg hover:bg-gray-100 transition-smooth font-medium text-xs sm:text-sm">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>Admin</span>
                    </a>

                    <!-- MOBILE MENU BUTTON -->
                    <button id="mobileMenuBtn"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl hover:bg-gray-100 transition"
                        aria-label="Open Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-700" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- MOBILE DROPDOWN MENU -->
            <div id="mobileMenu" class="md:hidden hidden pb-4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-3 flex flex-col gap-1">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl hover:bg-gray-50 text-gray-700">Home</a>
                    <a href="{{ route('home') }}#testimonial"
                        class="px-3 py-2 rounded-xl hover:bg-gray-50 text-gray-700">Testimoni</a>
                    <a href="{{ route('about') }}"
                        class="px-3 py-2 rounded-xl bg-[#d7a3a0]/15 text-gray-700 font-semibold">About Us</a>

                    <a href="https://maps.google.com/?q=Valdian+Cake+Semarang" target="_blank"
                        class="mt-1 px-3 py-2 rounded-xl hover:bg-gray-50 text-gray-700 flex items-center gap-2">
                        <span class="inline-flex w-7 h-7 items-center justify-center rounded-lg bg-[#d7a3a0]/15">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#d7a3a0]" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 11c1.38 0 2.5-1.12 2.5-2.5S13.38 6 12 6 9.5 7.12 9.5 8.5 10.62 11 12 11z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 22s8-6.5 8-13a8 8 0 10-16 0c0 6.5 8 13 8 13z" />
                            </svg>
                        </span>
                        <span>Semarang</span>
                    </a>
                </div>
            </div>

        </div>
    </header>

    <!-- spacer untuk fixed header -->
    <div class="h-[88px] sm:h-[104px]"></div>

    <!-- HERO / BANNER ABOUT -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="relative overflow-hidden rounded-3xl shadow bg-white">
            @if ($heroBg)
                <img src="{{ $heroBg }}" alt="About Valdian Cake"
                    class="w-full h-[240px] sm:h-[320px] lg:h-[420px] object-cover">
            @elseif (count($heroImages))
                {{-- fallback: pakai gambar pertama dari collage --}}
                <img src="{{ asset('storage/' . $heroImages[0]) }}" alt="About Valdian Cake"
                    class="w-full h-[240px] sm:h-[320px] lg:h-[420px] object-cover">
            @else
                <div class="w-full h-[240px] sm:h-[320px] lg:h-[420px] bg-gray-200"></div>
            @endif

            <div class="absolute inset-0 bg-black/25"></div>

            <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                <h1 class="text-white text-3xl sm:text-5xl font-semibold"
                    style="font-family:'Playfair Display', serif;" data-aos="fade-up">
                    {{ $heroTitle }}
                </h1>
                <p class="mt-3 text-white/90 max-w-2xl text-sm sm:text-base" data-aos="fade-up" data-aos-delay="150">
                    {{ $heroSubtitle }}
                </p>
            </div>
        </div>
    </section>

    <!-- COLLAGE (kalau ada banyak hero_images) -->
    @if (count($heroImages) > 1)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 sm:pt-14">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($heroImages as $img)
                    <div class="bg-white rounded-3xl shadow-lg overflow-hidden" data-aos="fade-up">
                        <img src="{{ asset('storage/' . $img) }}" class="w-full h-44 sm:h-52 object-cover"
                            alt="Collage">
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- OWNER SECTION -->
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-semibold text-gray-700 text-center mb-10 sm:mb-12"
            data-aos="fade-up">
            Owner
        </h2>

        <div class="bg-white rounded-3xl shadow-lg p-6 sm:p-10 flex flex-col md:flex-row items-center gap-8"
            data-aos="fade-up">
            <!-- Foto Owner -->
            <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-2xl overflow-hidden shadow-md bg-gray-100 flex-shrink-0">
                @if (!empty($owner?->photo))
                    <img src="{{ asset('storage/' . $owner->photo) }}" alt="{{ $owner->name }}"
                        class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">No Photo</div>
                @endif
            </div>

            <!-- Biodata -->
            <div class="text-center md:text-left">
                <h3 class="text-2xl sm:text-3xl font-semibold text-gray-700">
                    {{ $owner->name ?? 'Belum diisi' }}
                </h3>
                <p class="text-[#d7a3a0] font-medium mt-1">
                    {{ $owner->headline ?? 'Founder & Owner Valdian Cake' }}
                </p>

                @if (!empty($owner?->description))
                    <p class="text-gray-600 mt-4 leading-relaxed max-w-2xl">
                        {{ $owner->description }}
                    </p>
                @else
                    <p class="text-gray-600 mt-4 leading-relaxed max-w-2xl">
                        Data owner belum diisi di admin panel.
                    </p>
                @endif

                @if (!empty($owner?->instagram_url))
                    <a href="{{ $owner->instagram_url }}" target="_blank"
                        class="inline-flex mt-6 items-center justify-center px-5 py-3 rounded-2xl bg-[#d7a3a0] text-white font-semibold hover:bg-[#c98f8c] transition">
                        Visit Instagram
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- TEAM SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-16 sm:pb-20">
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-semibold text-gray-700 text-center mb-12" data-aos="fade-up">
            Our Team
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($teamMembers as $member)
                <div class="bg-white rounded-3xl shadow-lg p-8 text-center" data-aos="fade-up">
                    <div class="w-40 h-40 mx-auto rounded-2xl overflow-hidden bg-gray-100 mb-6">
                        @if ($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" class="w-full h-full object-cover"
                                alt="{{ $member->name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">No Photo
                            </div>
                        @endif
                    </div>

                    <h4 class="text-lg font-semibold text-gray-700">
                        {{ $member->name }}
                    </h4>

                    @if ($member->role)
                        <p class="text-[#d7a3a0] font-medium text-sm mt-1">
                            {{ $member->role }}
                        </p>
                    @endif

                    @if ($member->description)
                        <p class="text-gray-600 text-sm mt-4 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($member->description, 100) }}
                        </p>
                    @endif

                    @if ($member->instagram_url)
                        <a href="{{ $member->instagram_url }}" target="_blank"
                            class="inline-flex mt-5 items-center justify-center px-4 py-2 rounded-xl bg-[#d7a3a0]/15 text-[#d7a3a0] font-semibold hover:bg-[#d7a3a0]/25 transition text-sm">
                            Instagram
                        </a>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 bg-white rounded-3xl p-10 shadow">
                    Belum ada anggota tim. Tambahkan melalui admin panel.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Floating Contact Button -->
    <div class="fixed bottom-5 right-5 z-50 flex flex-col items-center">
        <button id="contactToggle"
            class="p-2 bg-white rounded-full shadow-xl hover:scale-110 transition-transform border-2 border-black">
            <img src="/image/whatsapp-icon.png" alt="Telepon"
                class="w-14 h-14 sm:w-16 sm:h-16 object-contain rounded-full">
        </button>

        <div id="contactMenu" class="flex flex-col items-center mt-3 space-y-3 hidden">
            <a href="https://wa.me/6285798209687" target="_blank"
                class="p-2 rounded-full shadow-xl hover:scale-110 transition-transform bg-white">
                <img src="/image/whatsapp-icon.png" alt="WhatsApp" class="w-11 h-11 object-contain">
            </a>
            <a href="https://instagram.com/valdiancake_smg" target="_blank"
                class="p-2 rounded-full shadow-xl hover:scale-110 transition-transform bg-white">
                <img src="/image/instagram-icon.png" alt="Instagram" class="w-11 h-11 object-contain">
            </a>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="w-full py-12 px-4 sm:px-6 mt-16 bg-[#d7a3a0] text-white">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between gap-10">
            <div class="flex flex-col gap-3">
                <h3 class="font-semibold text-lg">Navigate</h3>
                <a href="{{ route('about') }}" class="hover:underline">About Us</a>
                <a href="{{ route('home') }}#testimonial" class="hover:underline">Testimoni</a>
                <a href="{{ route('home') }}#product-grid" class="hover:underline">Katalog Produk</a>

                <div class="flex items-center gap-5 mt-4">
                    <a href="https://wa.me/6285798209687" target="_blank"
                        class="hover:scale-110 transition-transform">
                        <img src="/image/whatsapp-icon.png" alt="WhatsApp" class="w-12 h-12 object-contain">
                    </a>
                    <a href="https://instagram.com/valdiancake_smg" target="_blank"
                        class="hover:scale-110 transition-transform">
                        <img src="/image/instagram-icon.png" alt="Instagram" class="w-10 h-10 object-contain">
                    </a>
                    <a href="#" target="_blank" class="hover:scale-110 transition-transform">
                        <img src="/image/facebook-icon.png" alt="Facebook" class="w-10 h-10 object-contain">
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenuBtn?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

        // Floating contact toggle
        const toggleButton = document.getElementById('contactToggle');
        const contactMenu = document.getElementById('contactMenu');
        toggleButton?.addEventListener('click', () => contactMenu.classList.toggle('hidden'));
    </script>
</body>

</html>
