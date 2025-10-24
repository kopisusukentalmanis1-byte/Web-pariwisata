<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pariwisata Bali - Pulau Dewata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100..900&display=swap" rel="stylesheet">

    <style>
        /* =========================
           THEME VARIABLES & BASE
           ========================= */
        :root {
            scroll-behavior: smooth;
            /* Color variables (light mode defaults) */
            --bg: #fcfcfc;
            --surface: #ffffff;
            --muted: #6b7280; /* gray-500 */
            --text: #0f1724; /* near-gray-900 */
            --accent: #ffcc00; /* gold */
            --primary: #ffb84d; /* amber-ish used for buttons (approx) */
            --secondary-dark: #cc9900; /* dark gold */
            --nav-bg: rgba(255,255,255,0.95);
            --card-shadow: rgba(15,23,36,0.06);
            --footer-bg: #0f1724;
            --tour-footer-bg: #1a1a2e;
            --popup-bg: #ffffff;
            --glass-overlay: rgba(0,0,0,0.7);
            --transition-fast: 0.25s;
            --transition-slow: 0.35s;
            /* NEW: Glow & Animation Colors */
            --glow-color: rgba(255, 184, 77, 0.6); /* Soft Amber Glow */
            --glow-color-dark: rgba(255, 204, 0, 0.2); /* Soft Gold Glow for dark mode */
        }

        /* Dark mode overrides applied by toggling .dark-mode on body */
        body.dark-mode {
            --bg: #071023; /* deep navy */
            --surface: #0b1220; /* dark card */
            --muted: #9aa3b2; /* lighter muted in dark */
            --text: #e6eef8; /* light text */
            --accent: #ffd24d; /* slightly brighter gold */
            --primary: #f6b24d;
            --secondary-dark: #b8860b;
            --nav-bg: rgba(6,10,18,0.85);
            --card-shadow: rgba(0,0,0,0.45);
            --footer-bg: #020617;
            --tour-footer-bg: #0f1724;
            --popup-bg: #071027;
            --glass-overlay: rgba(0,0,0,0.7);
            --glow-color: rgba(255, 204, 0, 0.4);
            --glow-color-dark: rgba(255, 204, 0, 0.1);
        }

        /* Smooth transitions for theme changes */
        * {
            transition: background-color var(--transition-slow), color var(--transition-slow), border-color var(--transition-fast), box-shadow var(--transition-fast);
        }

        body {
            font-family: 'Inter', 'Poppins', sans-serif; /* Added Poppins */
            background-color: var(--bg);
            color: var(--text);
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        /* =========================
           ANIMATIONS & EFFECTS
           ========================= */

        /* Keyframes for Scroll Reveal (FadeInUp) */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Keyframes for Subtle Pulse on Glow */
        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 10px var(--glow-color); }
            50% { box-shadow: 0 0 15px var(--glow-color), 0 0 20px var(--glow-color-dark); }
        }

        /* CSS for Scroll Reveal */
        [data-animate-on-scroll] {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        [data-animate-on-scroll].is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Hero Section Enhancements (Glow & Overlay) */
        .hero {
            position: relative;
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7)),
                url('https://i.pinimg.com/1200x/a5/cc/19/a5cc19cf37ae81b7f7186f1173df2446.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            overflow: hidden; /* Contain pseudo-elements */
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
            pointer-events: none;
            z-index: 1;
        }
        .hero h2 {
            text-shadow: 0 0 15px rgba(255, 204, 0, 0.8); /* Text Glow */
        }
        .hero a {
            animation: glowPulse 2s infinite ease-in-out;
            box-shadow: 0 0 15px var(--glow-color);
        }
        
        .budaya-bg {
            background-color: #fef3c7;
            background-image: url('https://i.pinimg.com/1200x/4d/20/b3/4d20b39f3a1af56ecf0e6653e9e33ff9.jpg');
            background-size: cover;
            background-blend-mode: multiply;
            background-repeat: no-repeat;
            background-attachment: fixed; /* Parallax effect */
        }

        .budaya-card img {
            transition: transform 0.6s ease, filter 0.6s ease;
        }
        .budaya-card:hover img {
            transform: scale(1.08);
            filter: brightness(1.15);
        }
        .budaya-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(255, 204, 0, 0.2); /* Subtle frame */
        }
        .budaya-card:hover {
            box-shadow: 0 0 10px var(--glow-color-dark);
        }
        .budaya-card:active {
            transform: scale(0.97);
        }
        .popup {
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Gaya Khusus untuk Kartu Tur (Mirip Gambar) */
        .tour-card {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .tour-card:hover {
            transform: translateY(-8px); /* Increased lift */
            box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.15), 0 6px 10px -3px rgba(0, 0, 0, 0.08);
            border: 2px solid var(--accent); /* Highlight border on hover */
            border-bottom: 5px solid var(--accent); /* Stronger accent line */
        }
        .tour-footer {
            background-color: var(--tour-footer-bg);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
        }
        .tour-footer .price {
            font-weight: bold;
            font-size: 1.35rem; /* Slightly larger price */
        }

        /* NEW: STICKY CONTACT BUTTON */
        .quick-contact {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            transform: translateX(100px); /* Initially hidden */
            opacity: 0;
            transition: transform 0.5s ease-out, opacity 0.5s ease-out;
        }
        .quick-contact.is-visible {
            transform: translateX(0);
            opacity: 1;
        }
        .quick-contact a {
            width: 56px;
            height: 56px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .quick-contact a:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.5);
        }

        /* NEW: Filter Bar Styling */
        .filter-bar {
            background-color: var(--surface);
            padding: 1.5rem;
            border-radius: 1.5rem;
            box-shadow: 0 4px 10px var(--card-shadow);
            margin-bottom: 3rem;
            border: 1px solid rgba(100, 100, 100, 0.1);
        }
        .filter-bar select {
            border-color: var(--muted);
            background-color: var(--bg);
            color: var(--text);
        }

        /* NEW: Carousel Styling (minimal) */
        .carousel-container {
            position: relative;
            overflow: hidden;
        }
        .carousel-track {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }
        .carousel-item {
            min-width: 100%;
            box-sizing: border-box;
        }


        /* =========================
           DARK MODE: UTILITY OVERRIDES (EXISTING CODE)
           ========================= */
        /* Replace many common light utility classes visually in dark mode */
        body.dark-mode nav { background-color: var(--nav-bg) !important; color: var(--text) !important; }
        body.dark-mode .bg-white { background-color: var(--surface) !important; color: var(--text) !important;
            box-shadow: 0 6px 18px var(--card-shadow); }
        body.dark-mode .text-gray-900 { color: var(--text) !important; }
        body.dark-mode .text-gray-800 { color: var(--text) !important; }
        body.dark-mode .text-gray-700 { color: var(--muted) !important; }
        body.dark-mode .text-gray-600 { color: var(--muted) !important; }
        body.dark-mode .text-gray-500 { color: var(--muted) !important; }
        body.dark-mode .bg-gray-50, body.dark-mode .bg-gray-100 { background-color: transparent !important; }
        body.dark-mode .bg-gray-900 { background-color: var(--footer-bg) !important; }
        body.dark-mode .shadow-2xl { box-shadow: 0 10px 30px rgba(0,0,0,0.45) !important; }
        body.dark-mode .shadow-xl { box-shadow: 0 8px 24px rgba(0,0,0,0.35) !important; }
        body.dark-mode .rounded-3xl { background-clip: padding-box; }

        /* Popups styling in dark */
        body.dark-mode #budayaPopup .popup,
        body.dark-mode #detailPopup .popup,
        body.dark-mode #addDestinasiPopup .popup,
        body.dark-mode #tourDetailPopup .popup {
            background-color: var(--popup-bg) !important;
            color: var(--text);
        }

        /* Forms */
        body.dark-mode input, body.dark-mode textarea {
            background-color: rgba(255,255,255,0.03);
            border-color: rgba(255,255,255,0.06);
            color: var(--text);
        }

        /* Footer */
        footer { background-color: var(--footer-bg); color: #fff; }
        body.dark-mode footer { background-color: var(--footer-bg); color: #cbd5e1; }

        /* Buttons that used amber */
        .btn-accent {
            background-color: #ffb84d;
            color: white;
        }
        body.dark-mode .btn-accent { background-color: var(--primary); color: #061423; }

        /* =========================
           THEME TOGGLE BUTTON (EXISTING CODE)
           ========================= */
        .theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .4rem .6rem;
            border-radius: 9999px;
            cursor: pointer;
            border: 1px solid rgba(15,23,36,0.06);
            background-color: rgba(255,255,255,0.9);
            color: #0f1724;
            font-weight: 600;
            transition: transform 160ms ease, background-color 160ms ease, color 160ms ease;
        }
        .theme-toggle:active { transform: scale(.98); }
        body.dark-mode .theme-toggle {
            background-color: rgba(255,255,255,0.03);
            color: var(--text);
            border-color: rgba(255,255,255,0.06);
        }
        .theme-toggle .icon {
            width: 1.2rem;
            height: 1.2rem;
        }

        /* small responsive fix for nav toggle area */
        @media (max-width: 1024px) {
            .theme-toggle { display: none; } /* if you want visible on mobile, remove this line */
        }

        /* Tambahan styling untuk tombol Book Now (EXISTING CODE) */
        .tour-footer .read-more-group {
            display: flex;
            align-items: center;
            gap: 0.75rem; /* Tambahkan sedikit jarak antara Read More dan Book Now */
        }
    </style>
</head>
<body class="text-gray-900 pt-20">

    <nav class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-sm shadow-xl transition duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center py-4">
            <h1 class="text-2xl font-extrabold text-amber-700 tracking-wider">Jagadhita Bali.id</h1>
            <ul class="flex space-x-6 lg:space-x-8 font-medium items-center text-sm">

                <li><a href="#home" class="text-gray-700 hover:text-amber-600 transition duration-150">Beranda</a></li>
                <li><a href="#daytrip" class="text-gray-700 hover:text-amber-600 transition duration-150">Day Trip</a></li>
                <li><a href="#multiday" class="text-gray-700 hover:text-amber-600 transition duration-150">Multi-Day</a></li>
                <li><a href="#featured" class="text-gray-700 hover:text-amber-600 transition duration-150">Unggulan</a></li> <li><a href="#destinasi" class="text-gray-700 hover:text-amber-600 transition duration-150">Destinasi</a></li>
                <li><a href="#budaya" class="text-gray-700 hover:text-amber-600 transition duration-150">Budaya</a></li>

                <li><a href="#kontak" class="text-gray-700 hover:text-amber-600 transition duration-150">Kontak</a></li>
                <li>
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 rounded-full text-amber-700 border-2 border-amber-700 hover:bg-amber-50 transition duration-150 font-semibold">

                 Login
                    </a>
                </li>
                <li>
                    <a href="{{ route('register') }}"

                 class="px-4 py-2 rounded-full bg-amber-600 text-white hover:bg-amber-700 transition duration-150 font-semibold shadow-lg shadow-amber-500/30">
                        Register
                    </a>
                </li>


    <li>
                    <button id="themeToggle" aria-pressed="false" class="theme-toggle" title="Toggle Dark / Light mode">
                        <svg id="iconSun" class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none;">

               <path d="M12 3V5M12 19V21M4.22 4.22L5.64 5.64M18.36 18.36L19.78 19.78M1 12H3M21 12H23M4.22 19.78L5.64 18.36M18.36 5.64L19.78 4.22M12 7A5 5 0 1 0 12 17 5 5 0 0 0 12 7Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg id="iconMoon" class="icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none;">

                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span id="themeLabel" class="hidden lg:inline">Dark</span>

                     </button>
                </li>
            </ul>
        </div>
    </nav>
    <section id="home" class="hero h-screen min-h-[600px] flex flex-col justify-center items-center text-center text-white px-4 pt-20">
        <div class="bg-black/40 absolute inset-0"></div>
        <div class="relative z-10">

             <h2 class="text-5xl sm:text-7xl font-extrabold mb-6 drop-shadow-2xl leading-tight" data-animate-on-scroll>
                Bali Pulau Seribu Pura <br> Penuh Pesona Abadi
            </h2>
            <p class="text-xl sm:text-2xl max-w-3xl mb-10 drop-shadow-lg font-light" data-animate-on-scroll>
                Temukan ketenangan spiritual, pantai-pantai memukau, dan warisan budaya Hindu yang kental.
             </p>
            <a href="#daytrip" class="bg-amber-500 hover:bg-amber-600 text-white px-10 py-4 rounded-full font-bold transition duration-300 text-lg shadow-xl hover:shadow-2xl" data-animate-on-scroll>
                Jelajahi Surga Sekarang
            </a>
        </div>
    </section>

    <section id="featured" class="py-24 bg-white text-center" data-animate-on-scroll>
        <div class="max-w-7xl mx-auto px-6">
            <h4 class="text-lg font-medium tracking-widest text-gray-500 mb-2">HOT DESTINATIONS</h4>
            <h3 class="text-4xl font-bold text-gray-800 mb-12">Pilihan Unggulan Minggu Ini 🌟</h3>

            <div class="carousel-container rounded-3xl shadow-2xl overflow-hidden border border-gray-200">
                <div id="carouselTrack" class="carousel-track">
                    <div class="carousel-item bg-cover bg-center h-96 flex items-end p-10 text-white" style="background-image: url('https://i.pinimg.com/1200x/91/0e/45/910e45aa6dc23ee8dced89ab2c138347.jpg');">
                        <div class="bg-black/50 p-4 rounded-xl backdrop-blur-sm transition duration-300 hover:bg-black/70">
                            <h4 class="text-3xl font-bold">Nusa Penida: Pura Besakih</h4>
                            <p class="mt-1 text-sm text-amber-400">Pemandangan tebing paling dramatis di Bali.</p>
                        </div>
                    </div>
                    <div class="carousel-item bg-cover bg-center h-96 flex items-end p-10 text-white" style="background-image: url('https://i.pinimg.com/1200x/08/8d/17/088d17a8031bc8e0b31e43f505d151ee.jpg');">
                        <div class="bg-black/50 p-4 rounded-xl backdrop-blur-sm transition duration-300 hover:bg-black/70">
                            <h4 class="text-3xl font-bold">Tegalalang Rice Terrace</h4>
                            <p class="mt-1 text-sm text-amber-400">Sawah terasering yang tenang di jantung Ubud.</p>
                        </div>
                    </div>
                    <div class="carousel-item bg-cover bg-center h-96 flex items-end p-10 text-white" style="background-image: url('https://i.pinimg.com/736x/13/02/4a/13024a80784b5d261721b1f99e4d9540.jpg');">
                        <div class="bg-black/50 p-4 rounded-xl backdrop-blur-sm transition duration-300 hover:bg-black/70">
                            <h4 class="text-3xl font-bold">Pura Ulun Danu Beratan</h4>
                            <p class="mt-1 text-sm text-amber-400">Pura air yang ikonik di Bedugul.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-center mt-6 space-x-3">
                <button onclick="moveCarousel(-1)" class="bg-amber-500 hover:bg-amber-600 text-white p-3 rounded-full shadow-lg transition duration-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                </button>
                <button onclick="moveCarousel(1)" class="bg-amber-500 hover:bg-amber-600 text-white p-3 rounded-full shadow-lg transition duration-300">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                </button>
            </div>
        </div>
    </section>
    <section id="daytrip" class="py-24 bg-white text-center" data-animate-on-scroll>
        <div class="max-w-7xl mx-auto px-6">
            <h4 class="text-lg
            font-medium tracking-widest text-gray-500 mb-2">DAY TRIP BALI</h4>
            <h3 class="text-4xl font-bold text-gray-800 mb-8">Best Bali Day Tour Packages</h3>

            <div class="filter-bar text-left flex flex-col sm:flex-row gap-4 justify-between items-center" data-animate-on-scroll>
                <div class="text-lg font-semibold text-gray-700">Filter Tur Anda:</div>
                <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                    <select class="px-4 py-2 rounded-full border focus:ring-amber-500 focus:border-amber-500 w-full sm:w-auto">
                        <option value="">Semua Area</option>
                        <option value="selatan">Bali Selatan (Uluwatu)</option>
                        <option value="utara">Bali Utara (Bedugul)</option>
                        <option value="tengah">Bali Tengah (Ubud)</option>
                    </select>
                    <select class="px-4 py-2 rounded-full border focus:ring-amber-500 focus:border-amber-500 w-full sm:w-auto">
                        <option value="">Urutkan Berdasarkan</option>
                        <option value="harga-tertinggi">Harga Tertinggi</option>
                        <option value="rating">Rating Tertinggi</option>
                        <option value="populer">Paling Populer</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div onclick="showTourDetail('uluwatu')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>
                    <div class="tour-card-img h-64">

                         <img src="https://i.pinimg.com/1200x/94/4f/6b/944f6bf4b223207ce40d06cecd3b183e.jpg" alt="Uluwatu Temple and Sunset" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>

                         5.0
                        </div>
                    </div>
                    <div class="p-5 text-left">

                          <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-2xl font-bold text-gray-900
            mb-4">Uluwatu Tour</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 600K <span class="text-sm font-normal text-white/70">/car</span>

                          </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>

                          </span>
            <a href="https://wa.me/6287818357850?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Day%20Trip%20Uluwatu%20Tour%20(IDR%20600K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>
                </div>

                <div onclick="showTourDetail('ubud')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>

                     <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/1200x/12/fe/0f/12fe0f8ef99ac642ad7522b56a747724.jpg" alt="Tegalalang Rice Terrace" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">

                   <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            5.0
                        </div>
                    </div>

                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia

                   </p>
                        <h4 class="text-2xl font-bold text-gray-900 mb-4">Ubud & Kintamani Tour</h4>
                        <div class="tour-footer">
                            <span class="price">

                             IDR 600K <span class="text-sm font-normal text-white/70">/car</span>
                            </span>
                            <span class="read-more">

                           Read More <span class="ml-1 text-xl">›</span>
                            </span>
            <a href="https://wa.me/6287818357850?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Day%20Trip%20Ubud%20%26%20Kintamani%20Tour%20(IDR%20600K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>

                </div>

                <div onclick="showTourDetail('tanahlot')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>
                    <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/1200x/2d/26/60/2d2660f388d18541bd83a517931b4899.jpg" alt="Tanah Lot Temple" class="w-full h-full object-cover">

                         <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            5.0

                          </div>
                    </div>
                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">

                          <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-2xl font-bold text-gray-900 mb-4">Tanah Lot & Bedugul Tour</h4>
                        <div class="tour-footer">

                             <span class="price">
                                IDR 600K <span class="text-sm font-normal text-white/70">/car</span>
                            </span>

                               <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>

            <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Day%20Trip%20Tanah%20Lot%20%26%20Bedugul%20Tour%20(IDR%20600K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="multiday" class="py-24 bg-white text-center" data-animate-on-scroll>
        <div class="max-w-7xl mx-auto px-6">
            <h4 class="text-lg font-medium tracking-widest text-gray-500
            mb-2">OVERNIGHT BALI TOURS</h4>
            <h3 class="text-4xl font-bold text-gray-800 mb-12">Multi-Day Journeys Across the Island</h3>

            <div class="filter-bar text-left flex flex-col sm:flex-row gap-4 justify-between items-center" data-animate-on-scroll>
                <div class="text-lg font-semibold text-gray-700">Filter Tur Anda:</div>
                <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto">
                    <select class="px-4 py-2 rounded-full border focus:ring-amber-500 focus:border-amber-500 w-full sm:w-auto">
                        <option value="">Semua Durasi</option>
                        <option value="2D1N">2 Hari 1 Malam</option>
                        <option value="3D2N">3 Hari 2 Malam</option>
                        <option value="4D3N">4 Hari 3 Malam+</option>
                    </select>
                    <select class="px-4 py-2 rounded-full border focus:ring-amber-500 focus:border-amber-500 w-full sm:w-auto">
                        <option value="">Urutkan Berdasarkan</option>
                        <option value="harga-terendah">Harga Termurah</option>
                        <option value="populer">Paling Populer</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div onclick="showMultiDayDetail('multi1')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>
                    <div class="tour-card-img h-64">

                       <img src="https://i.pinimg.com/736x/30/ee/7a/30ee7a9ac28ba8c8d48571c647a5c56f.jpg" alt="Tirta Empul Cleansing" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>

                          4.9
                        </div>
                    </div>
                    <div class="p-5 text-left">

                       <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">Bali - Thirta
            Empul & Kintamani Package (Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 1.800K <span class="text-sm
            font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>

                          </span>
            <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Multi-Day%20Bali%20-%20Thirta%20Empul%20%26%20Kintamani%20Package%20(IDR%201.800K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi2')"
            class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>
                    <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/1200x/93/70/8f/93708f6ae326e7e3c805e6c79f874d35.jpg" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">

                       <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            5.0
                        </div>

            </div>
                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia

                          </p>
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">Tanah lot & Jatiluwih Bali Package (Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">

                       <span class="price">
                                IDR 1.400K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">

                               Read More <span class="ml-1 text-xl">›</span>
                            </span>
            <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Multi-Day%20Tanah%20Lot%20%26%20Jatiluwih%20Package%20(IDR%201.400K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>

                       </div>
                </div>

                <div onclick="showMultiDayDetail('multi3')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>
                    <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/736x/13/02/4a/13024a80784b5d261721b1f99e4d9540.jpg" alt="Bali Swing" class="w-full h-full object-cover">

                          <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            4.8

                        </div>
                    </div>
                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">

                        <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">Danau Beratan (Bedugul) & Danau Buyan Package (Hotel, Transport, Meal, Entrance Fee & Day Trip)</h4>

                       <div class="tour-footer">
                            <span class="price">
                                IDR 1.000K <span class="text-sm font-normal text-white/70">/pax</span>

                              </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>

                           </span>
            <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Multi-Day%20Danau%20Beratan%20%26%20Danau%20Buyan%20Package%20(IDR%201.000K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi4')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>

                       <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/1200x/9b/cd/17/9bcd175f4d89f7d72d5c7d870b20d69a.jpg" alt="Kintamani View" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400
            fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            4.9
                        </div>
                    </div>

                        <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>

                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">Lovina Beach & Menajangan Package (Hotel, Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">

                             IDR 1.600K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">

                           Read More <span class="ml-1 text-xl">›</span>
                            </span>
            <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Multi-Day%20Lovina%20Beach%20%26%20Menajangan%20Package%20(IDR%201.600K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>

                </div>

                <div onclick="showMultiDayDetail('multi5')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>
                    <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/1200x/c4/e9/7b/c4e97b12c58bc5e95f0a12e842499756.jpg" alt="Kelingking Beach" class="w-full h-full object-cover">

                       <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            5.0

                         </div>
                    </div>
                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">

                         <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">Sangeh & Taman beji samuan Package (Transport Only & Day Trip)</h4>

            <div class="tour-footer">
                            <span class="price">
                                IDR 1.800K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>

                           <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>

            <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Multi-Day%20Sangeh%20%26%20Taman%20beji%20samuan%20Package%20(IDR%201.800K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi6')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden" data-animate-on-scroll>
                    <div class="tour-card-img h-64">

                          <img src="https://i.pinimg.com/736x/94/67/0b/94670b2e2e225aee8cac2341565c2d9d.jpg" alt="Rice Field Hut" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>

                           4.7
                        </div>
                    </div>
                    <div class="p-5 text-left">

                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>

            <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">Moneky Forest & Griya Beji Package (Hotel, Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">

                           IDR 1.500K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">

            Read More <span class="ml-1 text-xl">›</span>
                            </span>
            <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20paket%20Multi-Day%20Moneky%20Forest%20%26%20Griya%20Beji%20Package%20(IDR%201.500K)%20yang%20ada%20di%20website%20Jagadhita%20Bali.id.%20Mohon%20informasi%20selanjutnya." target="_blank" class="text-center bg-amber-600 hover:bg-amber-700 text-white px-3 py-1.5 rounded-full font-bold transition duration-150 text-xs shadow-md ml-3">
                Book Now
            </a>
            </div>
                    </div>
                </div>

             </div>
        </div>
    </section>
    <section id="destinasi" class="py-24 bg-gray-50 text-center" data-animate-on-scroll>
        <h3 class="text-4xl font-bold text-amber-700 mb-4">Destinasi Populer Pilihan</h3>
        <p class="text-lg text-gray-600 mb-6 max-w-4xl mx-auto">
            Dari pantai berpasir hingga pegunungan hijau, Bali menawarkan keindahan
        di setiap sudutnya.
        </p>
        <button onclick="addDestination()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition duration-300 mb-12 transform hover:-translate-y-1">
            ➕ Tambahkan Destinasi
        </button>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-7xl mx-auto px-6">
            <div onclick="showDetail('kuta')" class="cursor-pointer bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-amber-400/50 transition duration-300 transform hover:-translate-y-2" data-animate-on-scroll>
                <img src="https://i.pinimg.com/1200x/f0/e3/6a/f0e36aa82750bfa17944233fe6d1b7a1.jpg" class="w-full h-64 object-cover" alt="Pantai Kuta">
                <div class="p-7">
                    <h4 class="text-2xl font-bold text-amber-700 mb-2">Pantai Kuta</h4>
                    <p class="text-gray-600 text-left">
                        Pantai paling terkenal di Bali, sempurna untuk berselancar dan menikmati pemandangan matahari terbenam yang legendaris.
                    </p>
                </div>
            </div>
            <div onclick="showDetail('ubud')" class="cursor-pointer bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-amber-400/50 transition duration-300 transform hover:-translate-y-2" data-animate-on-scroll>
                <img src="https://i.pinimg.com/1200x/08/8d/17/088d17a8031bc8e0b31e43f505d151ee.jpg" class="w-full h-64 object-cover" alt="Ubud">
                <div class="p-7">
                    <h4 class="text-2xl font-bold text-amber-700 mb-2">Ubud</h4>
                    <p class="text-gray-600 text-left">
                        Pusat spiritualitas dan seni di Bali, dikelilingi sawah hijau serta tempat yoga dan meditasi.
                    </p>
                </div>
            </div>
            <div onclick="showDetail('tanahlot')" class="cursor-pointer bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-amber-400/50 transition duration-300 transform hover:-translate-y-2" data-animate-on-scroll>
                <img src="https://i.pinimg.com/1200x/93/70/8f/93708f6ae326e7e3c805e6c79f874d35.jpg" class="w-full h-64 object-cover" alt="Tanah Lot">
                <div class="p-7">
                    <h4 class="text-2xl font-bold text-amber-700 mb-2">Tanah Lot</h4>
                    <p class="text-gray-600 text-left">
                        Pura di atas karang yang megah, terkenal akan pemandangan matahari terbenamnya.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section id="budaya" class="budaya-bg py-24 text-center text-gray-800" data-animate-on-scroll>
        <div class="bg-white/80 dark:bg-black/50 p-10 rounded-3xl max-w-6xl mx-auto px-6">
            <h3 class="text-4xl font-bold text-amber-700 mb-6">Warisan Budaya Bali</h3>
            <p class="max-w-3xl mx-auto text-lg mb-10 text-gray-700">
                Bali bukan hanya tentang pantai, tetapi juga tentang tarian sakral, upacara adat, dan seni ukir yang diwariskan turun-temurun.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div onclick="showBudaya('legong')" class="budaya-card bg-white rounded-2xl shadow-lg p-6 overflow-hidden" data-animate-on-scroll>
                    <img src="https://i.pinimg.com/736x/97/63/3f/97633fead2fad6dc247fb296b3d6694e.jpg" alt="Tari Legong" class="w-full h-56 object-cover rounded-xl mb-4">
                    <h4 class="text-xl font-semibold text-amber-700 mb-2">Tari Legong</h4>
                    <p class="text-gray-700 text-sm">Tarian klasik Bali yang melambangkan keanggunan para dewi.</p>
                </div>
                <div onclick="showBudaya('ngaben')" class="budaya-card bg-white rounded-2xl shadow-lg p-6 overflow-hidden" data-animate-on-scroll>
                    <img src="https://i.pinimg.com/736x/aa/c1/fe/aac1fede2a8115bdc3e9e0ce50b9b141.jpg" alt="Upacara Ngaben" class="w-full h-56 object-cover rounded-xl mb-4">
                    <h4 class="text-xl font-semibold text-amber-700 mb-2">Upacara Ngaben</h4>
                    <p class="text-gray-700 text-sm">Ritual pembakaran jenazah sebagai simbol penyucian roh menuju kehidupan berikutnya.</p>
                </div>
                <div onclick="showBudaya('besakih')" class="budaya-card bg-white rounded-2xl shadow-lg p-6 overflow-hidden" data-animate-on-scroll>
                    <img src="https://i.pinimg.com/736x/54/a5/e8/54a5e869709ff81c55c514acb7cc767c.jpg" alt="Pura Besakih" class="w-full h-56 object-cover rounded-xl mb-4">
                    <h4 class="text-xl font-semibold text-amber-700
            mb-2">Pura Besakih</h4>
                    <p class="text-gray-700 text-sm">Pura terbesar dan paling suci di Bali, disebut sebagai “Ibu dari semua pura”.</p>
                </div>
            </div>
        </div>
    </section>
    <section id="kontak" class="py-24 bg-gray-100 text-center" data-animate-on-scroll>
        <h3 class="text-4xl font-bold text-amber-700 mb-4">Hubungi Kami</h3>
        <p class="text-lg text-gray-600 mb-10 max-w-3xl mx-auto">
            Punya pertanyaan, saran, atau ingin berkolaborasi?
            Kami siap membantu kamu mengenal Bali lebih dekat 🌺
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-6xl mx-auto px-6">
            <form class="bg-white rounded-3xl shadow-xl p-8 text-left" data-animate-on-scroll>
                <label class="block mb-3 text-sm font-semibold text-gray-700">Nama Lengkap</label>
                <input type="text" class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-4 focus:ring-2 focus:ring-amber-500 outline-none">
                <label class="block mb-3 text-sm font-semibold text-gray-700">Email</label>
                <input type="email" class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-4 focus:ring-2 focus:ring-amber-500 outline-none">
                <label class="block mb-3 text-sm font-semibold text-gray-700">Pesan</label>
                <textarea rows="5" class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-6 focus:ring-2 focus:ring-amber-500 outline-none"></textarea>
                <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-3 rounded-full shadow-lg transition transform hover:-translate-y-1">
                    Kirim Pesan
                </button>
            </form>
            <div class="flex flex-col justify-center text-left space-y-5 bg-white rounded-3xl shadow-xl p-8">
                <h4 class="text-2xl font-bold text-amber-700 mb-2">Kontak Langsung</h4>
                <p><strong>Email:</strong> JagadhitaBali@gmail.com</p>
                <p><strong>Telepon:</strong> +62 812-3456-7890</p>
                <p><strong>Alamat:</strong> F5R9+2G Peken, Kabupaten Tabanan, Bali</p>
                <iframe 
                    class="w-full h-60 rounded-2xl shadow-md"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3945.891127899263!2d115.16629847410607!3d-8.509950991532067!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd23b273f172f2f%3A0xfbc06d87df198447!2sKeras%20Organizer!5e0!3m2!1sid!2sid!4v1761272013868!5m2!1sid!2sid"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <div id="quickContact" class="quick-contact">
        <a href="https://wa.me/6281234567890?text=Halo%20Jagadhita%20Bali%2C%20saya%20ingin%20bertanya%20tentang%20paket%20wisata." target="_blank" class="bg-green-500 hover:bg-green-600 text-white" title="Chat via WhatsApp">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.477 2 2 6.477 2 12c0 3.189 1.411 6.046 3.639 8.007L4 22l2.007-.639C7.954 22.589 10.811 24 14 24c5.523 0 10-4.477 10-10C24 6.477 19.523 2 12 2zm4.332 14.54a.75.75 0 01-1.06-.01l-.578-.606a1.325 1.325 0 00-1.782-.016l-2.02 1.542a.75.75 0 01-.892-.01l-1.63-1.428a.75.75 0 01-.01-1.06l.872-.872a.75.75 0 011.06 0l.47.47.58.58 1.06-1.06.58-.58.47-.47a.75.75 0 011.06 0l.872.872a.75.75 0 010 1.06l-.58.606zM15 15.75a.75.75 0 00.75-.75.75.75 0 00-.75-.75.75.75 0 00-.75.75.75.75 0 00.75.75zM12 11.25a.75.75 0 00.75-.75.75.75 0 00-.75-.75.75.75 0 00-.75.75.75.75 0 00.75.75zM8 15.75a.75.75 0 00.75-.75.75.75 0 00-.75-.75.75.75 0 00-.75.75.75.75 0 00.75.75z"/></svg>
        </a>
        <a href="tel:+6281234567890" class="bg-amber-600 hover:bg-amber-700 text-white" title="Telepon Sekarang">
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57c-.24-.07-.5-.04-.72.08l-2.15 2.15c-3.11-1.55-5.67-4.11-7.22-7.22l2.15-2.15c.12-.22.15-.48.08-.72c-.37-1.12-.57-2.32-.57-3.57c0-.55-.45-1-1-1H3.5c-.55 0-1 .45-1 1c0 9.39 7.61 17 17 17c.55 0 1-.45 1-1v-4.5c0-.55-.45-1-1-1z"/></svg>
        </a>
    </div>
    <div id="detailPopup" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
        <div class="popup bg-white rounded-3xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-start mb-4">
                    <h3 id="detailTitle" class="text-3xl font-bold text-amber-700"></h3>
                    <button onclick="closeDetail()" class="text-gray-500 hover:text-gray-800 text-3xl font-light leading-none">
                        ×
                    </button>
                </div>
                <img id="detailImage" src="" alt="" class="w-full h-64 object-cover rounded-xl mb-6">
                <p id="detailContent" class="text-gray-700 mb-6 text-lg leading-relaxed"></p>
                <div class="text-center">
                    <button onclick="closeDetail()" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition transform hover:-translate-y-1">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="budayaPopup" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
        <div class="popup bg-white rounded-3xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-start mb-4">
                    <h3 id="budayaTitle" class="text-3xl font-bold text-amber-700"></h3>
                    <button onclick="closeBudaya()" class="text-gray-500 hover:text-gray-800 text-3xl font-light leading-none">
                        ×
                    </button>
                </div>
                <img id="budayaImage" src="" alt="" class="w-full h-64 object-cover rounded-xl mb-6">
                <p id="budayaContent" class="text-gray-700 mb-6 text-lg leading-relaxed"></p>
                <div class="text-center">
                    <button onclick="closeBudaya()" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition transform hover:-translate-y-1">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="addDestinasiPopup" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
        <div class="popup bg-white rounded-3xl shadow-2xl max-w-md w-full">
            <div class="p-8">
                <div class="flex justify-between items-start mb-6">
                    <h3 class="text-2xl font-bold text-indigo-700">Usulkan Destinasi Baru</h3>
                    <button onclick="closeAddDestination()" class="text-gray-500 hover:text-gray-800 text-3xl font-light leading-none">
                        ×
                    </button>
                </div>
                <form onsubmit="handleNewDestination(event)">
                    <label class="block mb-2 text-sm font-semibold text-gray-700">Nama Destinasi</label>
                    <input type="text" id="newDestinasiName" required class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-4 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <label class="block mb-2 text-sm font-semibold text-gray-700">Deskripsi Singkat</label>
                    <textarea id="newDestinasiDesc" rows="4" required class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-6 focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-full shadow-lg transition transform hover:-translate-y-1">
                        Kirim Usulan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div id="tourDetailPopup" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
        <div class="tour-detail-popup popup bg-white rounded-3xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-8">
                <div class="flex justify-between items-start mb-4">
                    <h3 id="tourDetailTitle" class="text-3xl font-bold text-amber-700"></h3>
                    <button onclick="closeTourDetail()" class="text-gray-500 hover:text-gray-800 text-3xl font-light leading-none">
                        ×
                    </button>
                </div>

                <div class="gallery grid grid-cols-2 gap-4 mb-6">
                    <img id="tourDetailImage1" src="" alt="" class="w-full h-48 object-cover rounded-xl shadow-md">
                    <img id="tourDetailImage2" src="" alt="" class="w-full h-48 object-cover rounded-xl shadow-md">
                </div>

                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <div class="text-left">
                        <p class="text-sm text-gray-500">Harga Mulai Dari:</p>
                        <p id="tourDetailPrice" class="text-3xl font-bold text-gray-900"></p>
                        <p id="tourDetailPer" class="text-sm text-gray-500"></p>
                    </div>
                    <a id="tourDetailBookingLink" href="#" target="_blank" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition transform hover:-translate-y-1 flex items-center gap-2">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 fill-current" xmlns="http://www.w3.org/2000/svg"><path d="M12.04 2.1c-5.46 0-9.9 4.44-9.9 9.9c0 1.74.45 3.48 1.34 5.07l-1.4 5.17l5.25-1.37c1.55.85 3.29 1.3 5.07 1.3c5.46 0 9.9-4.44 9.9-9.9S17.5 2.1 12.04 2.1zm4.7 13.9c-.1.3-.37.35-.67.43c-.27.08-.66.13-1.05.05c-1.35-.3-3.1-1.28-4.52-2.95c-1.42-1.67-1.8-3.41-1.5-4.76c.07-.38.12-.76.22-1.04c.05-.14.12-.3.26-.45c.13-.15.28-.27.4-.29c.12-.02.26-.01.4.05c.14.07.28.16.4.28c.11.1.25.26.37.52c.1.2.2.47.28.62c.08.15.08.3.01.45c-.07.15-.22.3-.3.38c-.08.08-.22.25-.3.41c-.08.16-.16.32-.08.5c.07.16.4.67.85 1.04c.45.38.83.67 1.05.74c.22.07.47.07.61.02c.14-.05.37-.15.63-.4c.25-.26.4-.38.56-.38c.16 0 .4.07.67.35c.25.27.4.52.48.67c.07.16.08.38.01.54z"/></svg>
                        Hubungi via WhatsApp
                    </a>
                </div>

                <h4 class="text-2xl font-bold text-gray-800 mb-3">Tentang Paket Ini</h4>
                <p id="tourDetailDescription" class="text-gray-700 mb-6 leading-relaxed"></p>

                <h4 class="text-2xl font-bold text-gray-800 mb-3">Detail Itinerary</h4>
                <ul id="tourDetailItinerary" class="text-gray-700 list-disc list-inside space-y-2 mb-6 ml-4">
                    </ul>

                <h4 class="text-2xl font-bold text-gray-800 mb-3">Yang Termasuk</h4>
                <ul id="tourDetailIncluded" class="text-gray-700 list-disc list-inside space-y-2 mb-6 ml-4">
                    </ul>

                <div class="text-center">
                    <button onclick="closeTourDetail()" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition transform hover:-translate-y-1">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>


    <script>
    // Data untuk destinasi (EXISTING CODE)
    const destinations = {
        kuta: {
            title: "Pantai Kuta",
            image: "https://i.pinimg.com/1200x/f0/e3/6a/f0e36aa82750bfa17944233fe6d1b7a1.jpg",
            content: "Pantai Kuta adalah tujuan paling populer di Bali, dikenal dengan ombaknya yang lembut, menjadikannya tempat ideal untuk belajar berselancar. Pemandangan matahari terbenam di sini sangat legendaris, menarik ribuan pengunjung setiap sore. Pantai ini juga dikelilingi oleh banyak toko, restoran, dan hiburan malam."
        },
        ubud: {
            title: "Ubud",
            image: "https://i.pinimg.com/1200x/08/8d/17/088d17a8031bc8e0b31e43f505d151ee.jpg",
            content: "Ubud adalah jantung budaya dan spiritual Bali. Dikelilingi oleh sawah hijau terasering yang menakjubkan dan hutan monyet, kawasan ini menawarkan ketenangan yang kontras dengan area pantai yang ramai. Ubud menjadi pusat seni rupa, kerajinan, dan juga rumah bagi banyak studio yoga dan retreat kesehatan."
        },
        tanahlot: {
            title: "Tanah Lot",
            image: "https://i.pinimg.com/1200x/93/70/8f/93708f6ae326e7e3c805e6c79f874d35.jpg",
            content: "Tanah Lot adalah salah satu pura paling ikonik dan suci di Bali. Pura ini berdiri megah di atas formasi batu besar yang terisolasi di lepas pantai, menjadikannya pemandangan yang luar biasa terutama saat matahari terbenam. Pura ini sangat penting dalam mitologi Bali sebagai salah satu pura laut penyangga pulau."
        }
    };

    // Data untuk budaya (EXISTING CODE)
    const budayas = {
        legong: {
            title: "Tari Legong",
            image: "https://i.pinimg.com/736x/97/63/3f/97633fead2fad6dc247fb296b3d6694e.jpg",
            content: "Tari Legong adalah bentuk tarian klasik Bali yang sangat dihormati. Tarian ini dicirikan oleh gerakan jari yang rumit, ekspresi wajah yang intens, dan kostum yang mewah. Secara tradisional, Legong ditarikan oleh penari wanita muda dan melambangkan keanggunan serta menceritakan kisah-kisah kerajaan atau mitologi."
        },
        ngaben: {
            title: "Upacara Ngaben",
            image: "https://i.pinimg.com/736x/aa/c1/fe/aac1fede2a8115bdc3e9e0ce50b9b141.jpg",
            content: "Ngaben adalah upacara kremasi jenazah dalam agama Hindu Dharma di Bali. Ritual ini bukan acara yang menyedihkan, melainkan perayaan di mana keluarga melepaskan jiwa orang yang meninggal. Upacara ini dilakukan untuk menyucikan roh dan mengembalikannya ke asalnya. Jenazah diletakkan dalam sarkofagus berbentuk sapi atau menara yang dihias sebelum dibakar."
        },
        besakih: {
            title: "Pura Besakih",
            image: "https://i.pinimg.com/736x/54/a5/e8/54a5e869709ff81c55c514acb7cc767c.jpg",
            content: "Pura Besakih, yang terletak di lereng Gunung Agung, adalah kompleks pura terbesar dan paling suci di Bali, sering disebut sebagai 'Ibu dari semua pura'. Kompleks ini terdiri dari setidaknya 86 pura yang didedikasikan untuk berbagai dewa dan aspek Trimurti, dewa utama Hindu. Besakih adalah tempat ziarah dan perayaan penting bagi umat Hindu Bali."
        }
    };

    // Data untuk paket tur (EXISTING CODE)
    const tours = {
        // Day Trip
        uluwatu: {
            title: "Uluwatu Tour",
            type: "Day Trip",
            price: "600K",
            per: "/car",
            description: "Jelajahi keindahan Bali Selatan. Nikmati Pura Uluwatu yang megah di tepi tebing dan saksikan Tari Kecak yang legendaris saat matahari terbenam.",
            itinerary: [
                "Jemput di Hotel (09:00)",
                "Pura Taman Ayun (Pura Kerajaan)",
                "Pantai Padang Padang atau Suluban",
                "Pura Uluwatu & Sunset",
                "Menonton Tari Kecak",
                "Antar kembali ke Hotel (19:00)"
            ],
            included: ["Mobil Pribadi Ber-AC", "Driver Berpengalaman", "Bahan Bakar"],
            images: [
                "https://i.pinimg.com/1200x/94/4f/6b/944f6bf4b223207ce40d06cecd3b183e.jpg",
                "https://i.pinimg.com/736x/b7/80/a2/b780a2813af70528bfca54254cee641f.jpg",
            ]
        },
        ubud: {
            title: "Ubud & Kintamani Tour",
            type: "Day Trip",
            price: "600K",
            per: "/car",
            description: "Perjalanan ke jantung Bali, menggabungkan sawah terasering yang ikonik di Ubud dengan pemandangan Gunung Batur yang menakjubkan dari Kintamani.",
            itinerary: [
                "Jemput di Hotel (08:30)",
                "Sawah Tegalalang (Rice Terrace)",
                "Pura Tirta Empul (Penyucian)",
                "Kintamani View (Makan siang sambil melihat Gunung Batur)",
                "Monkey Forest Ubud",
                "Antar kembali ke Hotel (18:00)"
            ],
            included: ["Mobil Pribadi Ber-AC", "Driver Berpengalaman", "Bahan Bakar"],
            images: [
                "https://i.pinimg.com/1200x/12/fe/0f/12fe0f8ef99ac642ad7522b56a747724.jpg",
                "https://i.pinimg.com/1200x/5e/13/19/5e1319d9074ada5b9e70fe51d8fe0d72.jpg"
            ]
        },
        tanahlot: {
            title: "Tanah Lot & Bedugul Tour",
            type: "Day Trip",
            price: "600K",
            per: "/car",
            description: "Jelajahi Bali bagian Barat, kunjungi pura laut Tanah Lot yang ikonik dan Pura Ulun Danu Beratan di Bedugul yang sejuk dan indah.",
            itinerary: [
                "Jemput di Hotel (09:00)",
                "Pura Ulun Danu Beratan (Bedugul)",
                "Makan Siang di Restoran Lokal",
                "Taman Ayun Temple",
                "Pura Tanah Lot & Sunset",
                "Antar kembali ke Hotel (19:00)"
            ],
            included: ["Mobil Pribadi Ber-AC", "Driver Berpengalaman", "Bahan Bakar"],
            images: [
                "https://i.pinimg.com/1200x/2d/26/60/2d2660f388d18541bd83a517931b4899.jpg",
                "https://i.pinimg.com/736x/13/02/4a/13024a80784b5d261721b1f99e4d9540.jpg"
            ]
        },

        // Multi-Day (Hanya nama paket yang diubah, detail disamakan dengan deskripsi di kartu)
        multi1: {
            title: "Bali - Thirta Empul & Kintamani Package",
            type: "Multi-Day",
            price: "1.800K",
            per: "/pax",
            description: "Paket lengkap yang membawa Anda ke pusat spiritual dan pemandangan pegunungan. Termasuk transport, makan, tiket masuk, dan day trip lengkap.",
            itinerary: ["Silakan hubungi kami untuk detail itinerary yang lebih lengkap."],
            included: ["Transportasi", "Makan Siang & Malam", "Tiket Masuk Destinasi", "Day Trip Penuh"],
            images: [
                "https://i.pinimg.com/736x/30/ee/7a/30ee7a9ac28ba8c8d48571c647a5c56f.jpg",
                "https://i.pinimg.com/1200x/9b/cd/17/9bcd175f4d89f7d72d5c7d870b20d69a.jpg"
            ]
        },
        multi2: {
            title: "Tanah lot & Jatiluwih Bali Package",
            type: "Multi-Day",
            price: "1.400K",
            per: "/pax",
            description: "Gabungan wisata pura laut ikonik dan keindahan sawah terasering Jatiluwih yang merupakan Warisan Dunia UNESCO.",
            itinerary: ["Silakan hubungi kami untuk detail itinerary yang lebih lengkap."],
            included: ["Transportasi", "Makan Siang & Malam", "Tiket Masuk Destinasi", "Day Trip Penuh"],
            images: [
                "https://i.pinimg.com/1200x/93/70/8f/93708f6ae326e7e3c805e6c79f874d35.jpg",
                "https://i.pinimg.com/1200x/12/fe/0f/12fe0f8ef99ac642ad7522b56a747724.jpg"
            ]
        },
        multi3: {
            title: "Danau Beratan (Bedugul) & Danau Buyan Package",
            type: "Multi-Day",
            price: "1.000K",
            per: "/pax",
            description: "Eksplorasi danau-danau indah di kawasan pegunungan Bedugul. Paket sudah termasuk akomodasi hotel.",
            itinerary: ["Silakan hubungi kami untuk detail itinerary yang lebih lengkap."],
            included: ["Hotel Akomodasi", "Transportasi", "Makan Siang & Malam", "Tiket Masuk Destinasi", "Day Trip Penuh"],
            images: [
                "https://i.pinimg.com/736x/13/02/4a/13024a80784b5d261721b1f99e4d9540.jpg",
                "https://i.pinimg.com/1200x/2d/26/60/2d2660f388d18541bd83a517931b4899.jpg"
            ]
        },
        multi4: {
            title: "Lovina Beach & Menajangan Package",
            type: "Multi-Day",
            price: "1.600K",
            per: "/pax",
            description: "Paket wisata ke Bali Utara dan Barat, terkenal dengan pantai Lovina untuk melihat lumba-lumba dan keindahan bawah laut Menjangan.",
            itinerary: ["Silakan hubungi kami untuk detail itinerary yang lebih lengkap."],
            included: ["Hotel Akomodasi", "Transportasi", "Makan Siang & Malam", "Tiket Masuk Destinasi", "Day Trip Penuh"],
            images: [
                "https://i.pinimg.com/1200x/9b/cd/17/9bcd175f4d89f7d72d5c7d870b20d69a.jpg",
                "https://i.pinimg.com/1200x/c4/e9/7b/c4e97b12c58bc5e95f0a12e842499756.jpg"
            ]
        },
        multi5: {
            title: "Sangeh & Taman beji samuan Package",
            type: "Multi-Day",
            price: "1.800K",
            per: "/pax",
            description: "Eksplorasi Pura Sangeh yang dikelilingi hutan monyet dan Taman Beji Samuan. Paket ini berfokus pada wisata alam dan spiritual.",
            itinerary: ["Silakan hubungi kami untuk detail itinerary yang lebih lengkap."],
            included: ["Transportasi", "Makan Siang & Malam", "Tiket Masuk Destinasi", "Day Trip Penuh"],
            images: [
                "https://i.pinimg.com/1200x/c4/e9/7b/c4e97b12c58bc5e95f0a12e842499756.jpg",
                "https://i.pinimg.com/736x/30/ee/7a/30ee7a9ac28ba8c8d48571c647a5c56f.jpg"
            ]
        },
        multi6: {
            title: "Moneky Forest & Griya Beji Package",
            type: "Multi-Day",
            price: "1.500K",
            per: "/pax",
            description: "Paket yang menawarkan kombinasi kunjungan ke Hutan Monyet Ubud yang terkenal dan tempat wisata spiritual/alam lainnya.",
            itinerary: ["Silakan hubungi kami untuk detail itinerary yang lebih lengkap."],
            included: ["Hotel Akomodasi", "Transportasi", "Makan Siang & Malam", "Tiket Masuk Destinasi", "Day Trip Penuh"],
            images: [
                "https://i.pinimg.com/736x/94/67/0b/94670b2e2e225aee8cac2341565c2d9d.jpg",
                "https://i.pinimg.com/1200x/08/8d/17/088d17a8031bc8e0b31e43f505d151ee.jpg"
            ]
        }
    };


    // Fungsi-fungsi Popup (EXISTING CODE)
    function showDetail(key) {
        const data = destinations[key];
        document.getElementById('detailTitle').textContent = data.title;
        document.getElementById('detailImage').src = data.image;
        document.getElementById('detailImage').alt = data.title;
        document.getElementById('detailContent').textContent = data.content;
        document.getElementById('detailPopup').classList.remove('hidden');
    }

    function closeDetail() {
        document.getElementById('detailPopup').classList.add('hidden');
    }

    function showBudaya(key) {
        const data = budayas[key];
        document.getElementById('budayaTitle').textContent = data.title;
        document.getElementById('budayaImage').src = data.image;
        document.getElementById('budayaImage').alt = data.title;
        document.getElementById('budayaContent').textContent = data.content;
        document.getElementById('budayaPopup').classList.remove('hidden');
    }

    function closeBudaya() {
        document.getElementById('budayaPopup').classList.add('hidden');
    }

    function addDestination() {
        document.getElementById('addDestinasiPopup').classList.remove('hidden');
    }

    function closeAddDestination() {
        document.getElementById('addDestinasiPopup').classList.add('hidden');
        document.getElementById('newDestinasiName').value = '';
        document.getElementById('newDestinasiDesc').value = '';
    }

    function handleNewDestination(event) {
        event.preventDefault();
        const name = document.getElementById('newDestinasiName').value;
        const desc = document.getElementById('newDestinasiDesc').value;

        alert(`Terima kasih atas usulan destinasi Anda: ${name}. Kami akan segera meninjaunya!`);
        closeAddDestination();
    }


    function showTourDetail(key) {
        const data = tours[key];
        document.getElementById('tourDetailTitle').textContent = data.title;
        document.getElementById('tourDetailPrice').textContent = `IDR ${data.price}`;
        document.getElementById('tourDetailPer').textContent = data.per;
        document.getElementById('tourDetailDescription').textContent = data.description;
        document.getElementById('tourDetailImage1').src = data.images[0];
        document.getElementById('tourDetailImage2').src = data.images[1];

        // Buat link WhatsApp di dalam popup
        const waNumber = "6281234567890";
        const waText = encodeURIComponent(`Halo, saya tertarik dengan paket ${data.type} ${data.title} (${data.price}) yang ada di website Jagadhita Bali.id. Mohon informasi selanjutnya.`);
        document.getElementById('tourDetailBookingLink').href = `https://wa.me/${waNumber}?text=${waText}`;


        // Itinerary
        const itineraryList = document.getElementById('tourDetailItinerary');
        itineraryList.innerHTML = '';
        data.itinerary.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item;
            itineraryList.appendChild(li);
        });

        // Included
        const includedList = document.getElementById('tourDetailIncluded');
        includedList.innerHTML = '';
        data.included.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item;
            includedList.appendChild(li);
        });

        document.getElementById('tourDetailPopup').classList.remove('hidden');
    }

    function showMultiDayDetail(key) {
        // Menggunakan fungsi yang sama karena strukturnya serupa
        showTourDetail(key);
    }

    function closeTourDetail() {
        document.getElementById('tourDetailPopup').classList.add('hidden');
    }

    // ===================================
    // NEW JS: SCROLL REVEAL ANIMATION (Intersection Observer)
    // ===================================
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.2 // Trigger when 20% of the element is visible
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                entry.target.style.animation = 'fadeInUp 1s ease-out forwards';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-animate-on-scroll]').forEach(element => {
            observer.observe(element);
        });

        // NEW JS: Show Quick Contact button after scrolling down a bit
        const quickContactBtn = document.getElementById('quickContact');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                quickContactBtn.classList.add('is-visible');
            } else {
                quickContactBtn.classList.remove('is-visible');
            }
        });
    });


    // ===================================
    // NEW JS: CAROUSEL LOGIC
    // ===================================
    let currentIndex = 0;
    const carouselTrack = document.getElementById('carouselTrack');
    const items = 3; // Total 3 carousel items

    function updateCarousel() {
        if (!carouselTrack) return;
        const offset = -currentIndex * 100;
        carouselTrack.style.transform = `translateX(${offset}%)`;
    }

    function moveCarousel(direction) {
        currentIndex += direction;

        if (currentIndex < 0) {
            currentIndex = items - 1;
        } else if (currentIndex >= items) {
            currentIndex = 0;
        }
        updateCarousel();
    }

    // Auto-scroll the carousel every 5 seconds
    setInterval(() => {
        moveCarousel(1);
    }, 5000);

    // Initial load for carousel position
    document.addEventListener('DOMContentLoaded', updateCarousel);


    // ===================================
    // THEME TOGGLE JS LOGIC (EXISTING CODE)
    // ===================================
    (() => {
        const storageKey = 'theme-preference';
        const body = document.body;
        const toggleBtn = document.getElementById('themeToggle');
        const themeLabel = document.getElementById('themeLabel');
        const iconSun = document.getElementById('iconSun');
        const iconMoon = document.getElementById('iconMoon');

        // Initial setup for the icons and label
        function updateIcons(theme) {
            if (theme === 'dark') {
                iconMoon.style.display = 'inline-block';
                iconSun.style.display = 'none';
                themeLabel.textContent = 'Light';
            } else {
                iconMoon.style.display = 'none';
                iconSun.style.display = 'inline-block';
                themeLabel.textContent = 'Dark';
            }
            toggleBtn.setAttribute('aria-pressed', theme === 'dark');
        }

        // The core logic to apply the theme
        function applyTheme(theme) {
            body.classList.remove('light-mode', 'dark-mode');
            if (theme === 'dark') {
                body.classList.add('dark-mode');
            } else {
                body.classList.add('light-mode');
            }
            updateIcons(theme);
        }

        // Get saved preference or system preference
        function getPreferredTheme() {
            try {
                const saved = localStorage.getItem(storageKey);
                if (saved) return saved;
            } catch(e) {}
            // system preference
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            return prefersDark ? 'dark' : 'light';
        }

        // Apply theme on load
        applyTheme(getPreferredTheme());

        // Logic for the button click
        toggleBtn.addEventListener('click', () => {
            const isDark = body.classList.contains('dark-mode');
            const next = isDark ? 'light' : 'dark';
            applyTheme(next);
            try { localStorage.setItem(storageKey, next); } catch(e) {}
        });

        // allow toggle with keyboard (Enter/Space)
        toggleBtn.addEventListener('keydown', (ev) => {
            if (ev.key === 'Enter' || ev.key === ' ') {
                ev.preventDefault();
                toggleBtn.click();
            }
        });

        // update if system preference changes
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                // only change if there's no saved preference
                try {
                    const saved = localStorage.getItem(storageKey);
                    if (!saved) {
                        applyTheme(e.matches ? 'dark' : 'light');
                    }
                } catch(e) {}
            });
        }
    })();
    </script>

<footer class="bg-gray-900 text-white text-center py-10 mt-20">
    <p class="mb-2">© 2025 Jagadhita Bali.id. All rights reserved.</p>
    <div class="flex justify-center space-x-4 text-sm mt-3">
        <a href="#" class="hover:text-amber-500 transition duration-150">Kebijakan Privasi</a>
        <span class="text-gray-600">|</span>
        <a href="#" class="hover:text-amber-500 transition duration-150">Syarat & Ketentuan</a>
    </div>
</footer>

</body>
</html>