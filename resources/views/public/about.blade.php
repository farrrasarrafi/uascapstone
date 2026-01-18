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
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Montserrat:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }

        /* ✅ Samakan utilitas styling seperti Home/Katalog */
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

<body class="bg-gray-50">
    @php
        // Fallback agar halaman tidak error kalau data belum diisi
        $heroTitle = $about->hero_title ?? 'About Valdian Cake';
        $heroSubtitle = $about->hero_subtitle ?? 'Kenalan lebih dekat dengan owner dan tim kami.';
        $heroBg = !empty($about?->hero_background) ? asset('storage/' . $about->hero_background) : null;
        $heroImages = is_array($about?->hero_images) ? $about->hero_images : [];
    @endphp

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

                    <!-- About tidak punya section testimonial, arahkan ke Home#testimonial -->
                    <a href="{{ route('home') }}#testimonial" class="hover:gradient-text transition-smooth">Testimoni</a>

                    <a href="/about" class="hover:gradient-text transition-smooth font-semibold gradient-text">About US</a>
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
                    <a href="{{ route('catalog') }}"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">Katalog</a>
                    <a href="{{ route('home') }}#testimonial"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white text-gray-700 font-medium transition-smooth text-sm sm:text-base">Testimoni</a>
                    <a href="/about"
                        class="px-3 sm:px-4 py-2 sm:py-3 rounded-lg hover:bg-white gradient-text font-semibold transition-smooth text-sm sm:text-base">About
                        Us</a>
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

    <!-- spacer untuk fixed header -->
    <div class="h-14 sm:h-16 lg:h-20"></div>

    <!-- HERO / BANNER ABOUT -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="relative overflow-hidden rounded-3xl shadow-soft bg-white">
            @if ($heroBg)
                <img src="{{ $heroBg }}" alt="About Valdian Cake"
                    class="w-full h-[240px] sm:h-[320px] lg:h-[420px] object-cover">
            @elseif (count($heroImages))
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

    <!-- COLLAGE -->
    @if (count($heroImages) > 1)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 sm:pt-14">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($heroImages as $img)
                    <div class="bg-white rounded-3xl shadow-soft overflow-hidden" data-aos="fade-up">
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

        <div class="bg-white rounded-3xl shadow-soft p-6 sm:p-10 flex flex-col md:flex-row items-center gap-8"
            data-aos="fade-up">

            <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-2xl overflow-hidden shadow-md bg-gray-100 flex-shrink-0">
                @if (!empty($owner?->photo))
                    <img src="{{ asset('storage/' . $owner->photo) }}" alt="{{ $owner->name }}"
                        class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">No Photo</div>
                @endif
            </div>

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
                        class="inline-flex mt-6 items-center justify-center px-5 py-3 rounded-2xl gradient-accent text-white font-semibold hover:shadow-soft transition-smooth">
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
                <div class="bg-white rounded-3xl shadow-soft p-8 text-center" data-aos="fade-up">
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
                            class="inline-flex mt-5 items-center justify-center px-4 py-2 rounded-xl bg-[#d7a3a0]/15 text-[#d7a3a0] font-semibold hover:bg-[#d7a3a0]/25 transition-smooth text-sm">
                            Instagram
                        </a>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 bg-white rounded-3xl p-10 shadow-soft">
                    Belum ada anggota tim. Tambahkan melalui admin panel.
                </div>
            @endforelse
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


    <!-- FOOTER (fix & konsisten) -->
    <footer class="relative z-10 w-full py-8 sm:py-12 lg:py-16 px-4 sm:px-6 mt-12 sm:mt-16 gradient-accent text-white">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 mb-6 sm:mb-8">
                <div class="flex flex-col gap-3 sm:gap-4">
                    <h3 class="font-bold text-base sm:text-lg">Navigasi</h3>
                    <a href="/about"
                        class="hover:text-white/90 transition-smooth font-medium text-sm sm:text-base">Tentang Kami</a>
                    <a href="{{ route('home') }}#testimonial"
                        class="hover:text-white/90 transition-smooth font-medium text-sm sm:text-base">Testimoni</a>
                    <a href="{{ route('catalog') }}"
                        class="hover:text-white/90 transition-smooth font-medium text-sm sm:text-base">Katalog Produk</a>
                </div>

                <div class="flex flex-col gap-3 sm:gap-4">
                    <h3 class="font-bold text-base sm:text-lg">Hubungi Kami</h3>
                    <a href="https://wa.me/6285798209687" target="_blank"
                        class="hover:text-white/90 transition-smooth font-medium text-sm sm:text-base">WhatsApp</a>
                    <a href="https://instagram.com/valdiancake_smg" target="_blank"
                        class="hover:text-white/90 transition-smooth font-medium text-sm sm:text-base">Instagram</a>
                </div>

                <div class="flex flex-col gap-3 sm:gap-4">
                    <h3 class="font-bold text-base sm:text-lg">Lokasi</h3>
                    <a href="https://maps.google.com/?q=Valdian+Cake+Semarang" target="_blank"
                        class="hover:text-white/90 transition-smooth font-medium text-sm sm:text-base">Semarang,
                        Indonesia</a>
                </div>
            </div>

            <div class="border-t border-white/30 pt-6 sm:pt-8 text-center">
                <p class="text-white text-xs sm:text-sm">
                    © {{ date('Y') }} <span class="font-bold">Valdian Cake</span>. All rights reserved.
                </p>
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
