<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pariwisata Bali - Pulau Dewata</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

    <style>
        :root {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fcfcfc;
        }
        .hero {
            position: relative;
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)),
                url('https://i.pinimg.com/1200x/a5/cc/19/a5cc19cf37ae81b7f7186f1173df2446.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .budaya-bg {
            background-color: #fef3c7;
            background-image: url('https://i.pinimg.com/1200x/4d/20/b3/4d20b39f3a1af56ecf0e6653e9e33ff9.jpg');
            background-size: cover;
            background-blend-mode: multiply;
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
        .tour-card-img {
            position: relative;
        }
        .tour-rating {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .tour-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        .tour-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .tour-footer {
            background-color: #1a1a2e; /* Warna ungu gelap dari gambar */
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
        }
        .tour-footer .price {
            font-weight: bold;
            font-size: 1.25rem;
        }
        .tour-footer .read-more {
            display: flex;
            align-items: center;
            font-weight: 600;
            color: #ffcc00; /* Warna kuning emas */
            transition: color 0.15s;
        }
        .tour-footer .read-more:hover {
            color: #fff;
        }
        /* Styling untuk Tur Detail Popup */
        .tour-detail-popup .gallery img {
            transition: transform 0.3s ease;
        }
        .tour-detail-popup .gallery img:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
        }
    </style>
</head>
<body class="text-gray-900 pt-20">

    <nav class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-sm shadow-xl transition duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center py-4">
            <h1 class="text-2xl font-extrabold text-amber-700 tracking-wider">Explore Bali.id</h1>
            <ul class="flex space-x-6 lg:space-x-8 font-medium items-center text-sm">
                <li><a href="#home" class="text-gray-700 hover:text-amber-600 transition duration-150">Beranda</a></li>
                <li><a href="#daytrip" class="text-gray-700 hover:text-amber-600 transition duration-150">Day Trip</a></li> 
                <li><a href="#multiday" class="text-gray-700 hover:text-amber-600 transition duration-150">Multi-Day</a></li>
                <li><a href="#destinasi" class="text-gray-700 hover:text-amber-600 transition duration-150">Destinasi</a></li>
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
            </ul>
        </div>
    </nav>
    <section id="home" class="hero h-screen min-h-[600px] flex flex-col justify-center items-center text-center text-white px-4 pt-20">
        <div class="bg-black/40 absolute inset-0"></div>
        <div class="relative z-10">
            <h2 class="text-5xl sm:text-7xl font-extrabold mb-6 drop-shadow-2xl leading-tight">
                Bali: Pulau Para Dewa, <br> Penuh Pesona Abadi
            </h2>
            <p class="text-xl sm:text-2xl max-w-3xl mb-10 drop-shadow-lg font-light">
                Temukan ketenangan spiritual, pantai-pantai memukau, dan warisan budaya Hindu yang kental.
            </p>
            <a href="#daytrip" class="bg-amber-500 hover:bg-amber-600 text-white px-10 py-4 rounded-full font-bold transition duration-300 text-lg shadow-xl hover:shadow-2xl">
                Jelajahi Surga Sekarang
            </a>
        </div>
    </section>
    <section id="daytrip" class="py-24 bg-white text-center">
        <div class="max-w-7xl mx-auto px-6">
            <h4 class="text-lg font-medium tracking-widest text-gray-500 mb-2">DAY TRIP BALI</h4>
            <h3 class="text-4xl font-bold text-gray-800 mb-12">Best Bali Day Tour Packages</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div onclick="showTourDetail('uluwatu')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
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
                        <h4 class="text-2xl font-bold text-gray-900 mb-4">Uluwatu Tour</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 600K <span class="text-sm font-normal text-white/70">/car</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div onclick="showTourDetail('ubud')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
                    <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/736x/57/e6/66/57e666aaacca53d180a492db4186553e.jpg" alt="Tegalalang Rice Terrace" class="w-full h-full object-cover">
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
                        </div>
                    </div>
                </div>

                <div onclick="showTourDetail('tanahlot')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
                    <div class="tour-card-img h-64">
                        <img src="https://i.pinimg.com/736x/9d/47/03/9d4703384b42da2fa5d4cd6ce3e4bd6c.jpg" alt="Tanah Lot Temple" class="w-full h-full object-cover">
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
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="multiday" class="py-24 bg-white text-center">
        <div class="max-w-7xl mx-auto px-6">
            <h4 class="text-lg font-medium tracking-widest text-gray-500 mb-2">OVERNIGHT BALI TOURS</h4>
            <h3 class="text-4xl font-bold text-gray-800 mb-12">Multi-Day Journeys Across the Island</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div onclick="showMultiDayDetail('multi1')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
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
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">4D3N Bali & Nusa Penida Package (Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 2.800K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi2')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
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
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">4D3N Bali & Nusa Penida Package (Transport Only & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 1.400K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi3')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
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
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">4D3N All-Inclusive Bali & Nusa Penida Package (Hotel, Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 3.000K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi4')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
                    <div class="tour-card-img h-64">
                        <img src="https://images.unsplash.com/photo-1545648580-ff64f331985f?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Kintamani View" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            4.9
                        </div>
                    </div>
                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">5D4N All-Inclusive Bali & Nusa Penida Package (Hotel, Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 3.600K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi5')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
                    <div class="tour-card-img h-64">
                        <img src="https://images.unsplash.com/photo-1554160350-f1c50e42d99d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Kelingking Beach" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            5.0
                        </div>
                    </div>
                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">5D4N Bali & Nusa Penida Package (Transport Only & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 1.800K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div onclick="showMultiDayDetail('multi6')" class="tour-card bg-white rounded-xl shadow-2xl overflow-hidden">
                    <div class="tour-card-img h-64">
                        <img src="https://images.unsplash.com/photo-1594917992928-e4b0c273295c?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Rice Field Hut" class="w-full h-full object-cover">
                        <div class="tour-rating flex items-center">
                            <svg class="w-4 h-4 mr-1 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            4.7
                        </div>
                    </div>
                    <div class="p-5 text-left">
                        <p class="text-sm font-light text-amber-600 mb-1 flex items-center">
                            <span class="text-xl mr-1">📍</span> Bali, Indonesia
                        </p>
                        <h4 class="text-xl font-bold text-gray-900 mb-3 leading-snug">5D4N All-Inclusive Bali & Nusa Penida Package (Hotel, Transport, Meal, Entrance Fee & Day Trip)</h4>
                        <div class="tour-footer">
                            <span class="price">
                                IDR 3.800K <span class="text-sm font-normal text-white/70">/pax</span>
                            </span>
                            <span class="read-more">
                                Read More <span class="ml-1 text-xl">›</span>
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section id="destinasi" class="py-24 bg-gray-50 text-center">
        <h3 class="text-4xl font-bold text-amber-700 mb-4">Destinasi Populer Pilihan</h3>
        <p class="text-lg text-gray-600 mb-6 max-w-4xl mx-auto">
            Dari pantai berpasir hingga pegunungan hijau, Bali menawarkan keindahan di setiap sudutnya.
        </p>

        <button onclick="addDestination()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-full shadow-lg transition duration-300 mb-12 transform hover:-translate-y-1">
            ➕ Tambahkan Destinasi
        </button>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-7xl mx-auto px-6">
            <div onclick="showDetail('kuta')" class="cursor-pointer bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-amber-400/50 transition duration-300 transform hover:-translate-y-2">
                <img src="https://i.pinimg.com/1200x/f0/e3/6a/f0e36aa82750bfa17944233fe6d1b7a1.jpg" class="w-full h-64 object-cover" alt="Pantai Kuta">
                <div class="p-7">
                    <h4 class="text-2xl font-bold text-amber-700 mb-2">Pantai Kuta</h4>
                    <p class="text-gray-600 text-left">
                        Pantai paling terkenal di Bali, sempurna untuk berselancar dan menikmati pemandangan matahari terbenam yang legendaris.
                    </p>
                </div>
            </div>

            <div onclick="showDetail('ubud')" class="cursor-pointer bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-amber-400/50 transition duration-300 transform hover:-translate-y-2">
                <img src="https://i.pinimg.com/1200x/08/8d/17/088d17a8031bc8e0b31e43f505d151ee.jpg" class="w-full h-64 object-cover" alt="Ubud">
                <div class="p-7">
                    <h4 class="text-2xl font-bold text-amber-700 mb-2">Ubud</h4>
                    <p class="text-gray-600 text-left">
                        Pusat spiritualitas dan seni di Bali, dikelilingi sawah hijau serta tempat yoga dan meditasi.
                    </p>
                </div>
            </div>

            <div onclick="showDetail('tanahlot')" class="cursor-pointer bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-amber-400/50 transition duration-300 transform hover:-translate-y-2">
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

    <section id="budaya" class="budaya-bg py-24 text-center text-gray-800">
        <h3 class="text-4xl font-bold text-amber-700 mb-6">Warisan Budaya Bali</h3>
        <p class="max-w-3xl mx-auto text-lg mb-10 text-gray-700">
            Bali bukan hanya tentang pantai, tetapi juga tentang tarian sakral, upacara adat, dan seni ukir yang diwariskan turun-temurun.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-6xl mx-auto px-6">
            <div onclick="showBudaya('legong')" class="budaya-card bg-white rounded-2xl shadow-lg p-6 overflow-hidden">
                <img src="https://i.pinimg.com/736x/97/63/3f/97633fead2fad6dc247fb296b3d6694e.jpg" alt="Tari Legong" class="w-full h-56 object-cover rounded-xl mb-4">
                <h4 class="text-xl font-semibold text-amber-700 mb-2">Tari Legong</h4>
                <p class="text-gray-700 text-sm">Tarian klasik Bali yang melambangkan keanggunan para dewi.</p>
            </div>

            <div onclick="showBudaya('ngaben')" class="budaya-card bg-white rounded-2xl shadow-lg p-6 overflow-hidden">
                <img src="https://i.pinimg.com/736x/aa/c1/fe/aac1fede2a8115bdc3e9e0ce50b9b141.jpg" alt="Upacara Ngaben" class="w-full h-56 object-cover rounded-xl mb-4">
                <h4 class="text-xl font-semibold text-amber-700 mb-2">Upacara Ngaben</h4>
                <p class="text-gray-700 text-sm">Ritual pembakaran jenazah sebagai simbol penyucian roh menuju kehidupan berikutnya.</p>
            </div>

            <div onclick="showBudaya('besakih')" class="budaya-card bg-white rounded-2xl shadow-lg p-6 overflow-hidden">
                <img src="https://i.pinimg.com/736x/54/a5/e8/54a5e869709ff81c55c514acb7cc767c.jpg" alt="Pura Besakih" class="w-full h-56 object-cover rounded-xl mb-4">
                <h4 class="text-xl font-semibold text-amber-700 mb-2">Pura Besakih</h4>
                <p class="text-gray-700 text-sm">Pura terbesar dan paling suci di Bali, disebut sebagai “Ibu dari semua pura”.</p>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-24 bg-gray-100 text-center">
        <h3 class="text-4xl font-bold text-amber-700 mb-4">Hubungi Kami</h3>
        <p class="text-lg text-gray-600 mb-10 max-w-3xl mx-auto">
            Punya pertanyaan, saran, atau ingin berkolaborasi? Kami siap membantu kamu mengenal Bali lebih dekat 🌺
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-6xl mx-auto px-6">
            <form class="bg-white rounded-3xl shadow-xl p-8 text-left">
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
                <p><strong>Email:</strong> explorebaliid@gmail.com</p>
                <p><strong>Telepon:</strong> +62 812-3456-7890</p>
                <p><strong>Alamat:</strong> Jl. Raya Canggu No. 88, Badung, Bali</p>
                <iframe 
                    class="w-full h-60 rounded-2xl shadow-md"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.248170885055!2d115.13139897580338!3d-8.647377688929635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd2473c4d5db4b7%3A0xe4a2d3b1df26b0e!2sCanggu%2C%20Kuta%20Utara%2C%20Kabupaten%20Badung%2C%20Bali!5e0!3m2!1sid!2sid!4v1698852296921!5m2!1sid!2sid"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>
    <div id="budayaPopup" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center z-[9999] p-6">
        <div class="popup bg-white rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl relative">
            <button onclick="closeBudaya()" class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full font-bold">✕</button>
            <img id="budayaImage" class="w-full h-80 object-cover" src="" alt="">
            <div class="p-8">
                <h2 id="budayaTitle" class="text-3xl font-extrabold text-amber-700 mb-3"></h2>
                <p id="budayaText" class="text-gray-700 leading-relaxed text-lg"></p>
            </div>
        </div>
    </div>

    <div id="detailPopup" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center z-[9999] p-6">
        <div class="popup bg-white rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl relative">
            <button onclick="closeDetail()" class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full font-bold">✕</button>
            <img id="detailImage" class="w-full h-80 object-cover" src="" alt="">
            <div class="p-8">
                <h2 id="detailTitle" class="text-3xl font-extrabold text-amber-700 mb-3"></h2>
                <p id="detailText" class="text-gray-700 leading-relaxed text-lg"></p>
            </div>
        </div>
    </div>

    <div id="addDestinasiPopup" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center z-[9999] p-6">
        <div class="popup bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl relative p-8">
            <button onclick="closeAddDestination()" class="absolute top-4 right-4 bg-red-500 text-white w-8 h-8 rounded-full font-bold flex items-center justify-center text-xl leading-none">✕</button>
            <h2 class="text-3xl font-extrabold text-amber-700 mb-6 text-center">Tambahkan Destinasi Baru</h2>
            <form>
                <label class="block mb-3 text-sm font-semibold text-gray-700">Nama Destinasi</label>
                <input type="text" id="newDestinasiTitle" class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-4 focus:ring-2 focus:ring-amber-500 outline-none">

                <label class="block mb-3 text-sm font-semibold text-gray-700">Deskripsi Singkat</label>
                <textarea rows="3" id="newDestinasiDesc" class="w-full border border-gray-300 rounded-xl px-4 py-2 mb-6 focus:ring-2 focus:ring-amber-500 outline-none"></textarea>

                <button type="button" onclick="submitNewDestination()" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-semibold px-6 py-3 rounded-full shadow-lg transition transform hover:-translate-y-1">
                    Kirim Usulan
                </button>
            </form>
        </div>
    </div>
    <div id="tourDetailPopup" class="hidden fixed inset-0 bg-black/70 flex items-center justify-center z-[9999] p-6">
        <div class="tour-detail-popup popup bg-white rounded-3xl max-w-4xl w-full overflow-hidden shadow-2xl relative">
            <button onclick="closeTourDetail()" class="absolute top-4 right-4 bg-red-500 text-white w-8 h-8 rounded-full font-bold flex items-center justify-center text-xl leading-none z-10">✕</button>
            
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="p-4">
                    <img id="tourMainImage" class="w-full h-80 object-cover rounded-xl mb-4 shadow-lg" src="" alt="Main Tour Image">
                    <div id="tourGallery" class="gallery grid grid-cols-3 gap-3">
                        </div>
                </div>

                <div class="p-6 lg:p-8 flex flex-col justify-between">
                    <div>
                        <h2 id="tourTitle" class="text-4xl font-extrabold text-amber-700 mb-2"></h2>
                        <div class="flex items-center text-yellow-500 mb-4">
                            <svg class="w-5 h-5 fill-current mr-1" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.487 6.91l6.572-.955L10 0l2.941 5.955 6.572.955-4.758 4.635 1.123 6.545z"/></svg>
                            <span id="tourRating" class="font-semibold text-lg text-gray-800">5.0</span>
                            <span id="tourReviews" class="text-gray-500 ml-2">(150 reviews)</span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3 border-b pb-2">Highlights</h3>
                        <ul id="tourHighlights" class="list-disc list-inside text-gray-700 space-y-2 mb-6 pl-4">
                            </ul>
                        
                        <p id="tourDescription" class="text-gray-600 leading-relaxed text-md mb-6"></p>
                    </div>

                    <div class="mt-6 p-4 bg-indigo-50 rounded-xl flex items-center justify-between shadow-inner">
                        <div class="text-left">
                            <span class="text-sm font-medium text-gray-600">Mulai Dari</span>
                            <p class="text-3xl font-extrabold text-indigo-700">
                                <span id="tourPrice">IDR 600K</span> <span class="text-base font-normal text-gray-500">/car</span>
                            </p>
                        </div>
                        <button onclick="alert('Booking berhasil!\nSilakan lanjutkan ke halaman pembayaran.')" class="bg-amber-600 hover:bg-amber-700 text-white font-bold text-lg px-8 py-3 rounded-full shadow-lg transition transform hover:-translate-y-0.5">
                            BOOK NOW
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const destinations = {
            tanahlot: {
                title: "Pura Tanah Lot",
                image: "https://i.pinimg.com/1200x/93/70/8f/93708f6ae326e7e3c805e6c79f874d35.jpg",
                desc: "Pura Tanah Lot adalah pura laut yang ikonik di Bali dengan latar matahari terbenam yang menakjubkan."
            },
            ubud: {
                title: "Ubud",
                image: "https://i.pinimg.com/1200x/08/8d/17/088d17a8031bc8e0b31e43f505d151ee.jpg",
                desc: "Ubud dikenal sebagai pusat spiritualitas dan seni di Bali, dikelilingi sawah hijau subur dan hutan monyet sakral."
            },
            kuta: {
                title: "Pantai Kuta",
                image: "https://i.pinimg.com/1200x/f0/e3/6a/f0e36aa82750bfa17944233fe6d1b7a1.jpg",
                desc: "Pantai Kuta merupakan destinasi paling populer di Bali, terkenal untuk berselancar dan menikmati sunset."
            }
        };

        const budayaData = {
            legong: {
                title: "Tari Legong",
                image: "https://i.pinimg.com/736x/32/ea/90/32ea90b53541c1790d6d65380a2788a2.jpg",
                desc: "Tari Legong merupakan tarian klasik yang melambangkan keanggunan dan keindahan wanita Bali."
            },
            ngaben: {
                title: "Upacara Ngaben",
                image: "https://i.pinimg.com/736x/aa/c1/fe/aac1fede2a8115bdc3e9e0ce50b9b141.jpg",
                desc: "Upacara Ngaben adalah ritual pembakaran jenazah sebagai simbol penyucian roh menuju kehidupan berikutnya."
            },
            besakih: {
                title: "Pura Besakih",
                image: "https://i.pinimg.com/736x/54/a5/e8/54a5e869709ff81c55c514acb7cc767c.jpg",
                desc: "Pura Besakih merupakan pura terbesar dan paling suci di Bali, dikenal sebagai Pura Ibu."
            }
        };

 // Data Tur Day Trip
const tourPackages = {
    uluwatu: {
        title: "Uluwatu Sunset and Kecak Dance Tour",
        rating: 5.0,
        reviews: 150,
        price: "IDR 600K",
        mainImage: "https://i.pinimg.com/1200x/cf/12/a8/cf12a80ece555579df39be82de1b330b.jpg",
        gallery: [
            "https://i.pinimg.com/1200x/5b/d6/83/5bd683afd25feea75d43b803347f332f.jpg",
            "https://i.pinimg.com/736x/f5/66/ea/f566eac3fb3e4e093b4d1d879319c8c3.jpg",
            "https://i.pinimg.com/736x/e5/31/e8/e531e8cb599b8469e848b95d4929510a.jpg"
        ],
        highlights: [
            "Kunjungi Pura Uluwatu yang spektakuler di tepi tebing.",
            "Nikmati pertunjukan Tari Kecak dengan latar matahari terbenam.",
            "Jelajahi pantai tersembunyi seperti Padang Padang atau Suluban."
        ],
        description: "Tur sehari penuh ini akan membawa Anda ke bagian selatan Bali yang terkenal. Saksikan pemandangan laut yang dramatis di Pura Uluwatu dan tutup hari Anda dengan pertunjukan tari Kecak yang memukau saat matahari terbenam."
    },
    ubud: {
        title: "Ubud & Kintamani Volcano View Tour",
        rating: 5.0,
        reviews: 125,
        price: "IDR 600K",
        mainImage: "https://i.pinimg.com/736x/57/e6/66/57e666aaacca53d180a492db4186553e.jpg",
        gallery: [
            "https://images.unsplash.com/photo-1582266853569-b59a68c0490f?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1599824647348-ff359c533e4b?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1554522434-ae32709e8b15?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
        ],
        highlights: [
            "Saksikan panorama Gunung Batur dan Danau Batur dari Kintamani.",
            "Jelajahi sawah terasering Tegalalang yang ikonik.",
            "Kunjungi Pura Tirta Empul untuk ritual penyucian suci."
        ],
        description: "Rasakan jantung budaya Bali dengan tur ke Ubud. Nikmati pemandangan alam yang mempesona dari sawah, pegunungan berapi, hingga kuil-kuil air suci, semuanya dalam satu perjalanan yang menenangkan."
    },
    tanahlot: {
        title: "Tanah Lot, Bedugul, and Hidden Temple Tour",
        rating: 5.0,
        reviews: 90,
        price: "IDR 600K",
        mainImage: "https://i.pinimg.com/736x/9d/47/03/9d4703384b42da2fa5d4cd6ce3e4bd6c.jpg",
        gallery: [
            "https://images.unsplash.com/photo-1579737190587-f83b16982631?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1594917992928-e4b0c273295c?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1549487532-6a8497672957?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
        ],
        highlights: [
            "Kunjungi Pura Ulun Danu Beratan yang tenang di Danau Beratan, Bedugul.",
            "Saksikan keindahan Pura Tanah Lot di atas batu karang.",
            "Mampir ke Gerbang Handara (opsional) untuk foto ikonik."
        ],
        description: "Jelajahi Bali bagian barat yang menyejukkan. Mulai dari keindahan Pura Ulun Danu Beratan di danau yang dingin, hingga pemandangan dramatis matahari terbenam di Pura Tanah Lot, ini adalah tur yang penuh kedamaian."
    }
};

// Data Tur Multi-Day (Baru)
const multiDayPackages = {
    multi1: {
        // JUDUL DIPERBARUI SESUAI PERMINTAAN
        title: "Bali & Thirta empul - kintamani Package (Transport, Meal, Entrance Fee & Day Trip)", 
        rating: 4.9,
        reviews: 80,
        price: "IDR 2.800K",
        // ⭐ PERUBAHAN DI SINI (GAMBAR PERTAMA) ⭐
        mainImage: "https://i.pinimg.com/1200x/5e/13/19/5e1319d9074ada5b9e70fe51d8fe0d72.jpg", 
        // GALLERY DIPERBARUI DENGAN 6 LINK BARU DARI PINTAR
        gallery: [
            "https://i.pinimg.com/736x/30/ee/7a/30ee7a9ac28ba8c8d48571c647a5c56f.jpg", 
            "https://i.pinimg.com/1200x/e5/23/74/e523741d374c1ed98c82807d3ffb7a84.jpg",
            "https://i.pinimg.com/736x/e6/7b/07/e67b07358579597b971cb8a37d792ed2.jpg",
            "https://i.pinimg.com/1200x/84/b9/04/84b904a513e7a381bb80548cc5f815aa.jpg",
            "https://i.pinimg.com/736x/9a/ac/1d/9aac1d6abfd6e7b8285148b9e79c1a02.jpg",
            "https://i.pinimg.com/1200x/de/c6/5f/dec65fe2ff83ebd55616999a59a49283.jpg"
        ],
        highlights: [
            "Transportasi, Makan, Tiket Masuk, dan Tur Harian Termasuk.",
            "Penginapan Hotel Bintang 3 selama 3 malam di Bali.",
            "Jelajahi keindahan Nusa Penida Barat (Kelingking Beach, Broken Beach)."
        ],
        description: "Paket lengkap 4 hari 3 malam yang mencakup semua kebutuhan Anda untuk menjelajahi Bali dan Nusa Penida tanpa repot. Nikmati layanan all-in mulai dari transportasi hingga makanan."
    },
    multi2: {
        // JUDUL DIPERBARUI SESUAI PERMINTAAN SEBELUMNYA
        title: "Bali & Nusa Penida Package (Transport Only & Day Trip)", 
        rating: 5.0,
        reviews: 100,
        price: "IDR 1.400K",
        // ⭐ PERUBAHAN DI SINI (GAMBAR KEDUA/TENGAH) ⭐
        mainImage: "https://i.pinimg.com/736x/3c/28/f7/3c28f710e00f9799d02df8a8a33a5789.jpg", 
        gallery: [
            "https://images.unsplash.com/photo-1548483864-75471d440c9d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D", 
            "https://images.unsplash.com/photo-1545648580-ff64f331985f?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1588661730046-6415f94d0752?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
        ],
        highlights: [
            "Termasuk Transportasi dan Tur Harian.",
            "Ideal untuk Pelancong Hemat.",
            "Tidak termasuk akomodasi, makan, dan tiket masuk."
        ],
        description: "Paket 4 hari 3 malam yang fokus pada transportasi dan rute tur harian, cocok bagi Anda yang ingin fleksibilitas dalam memilih akomodasi dan makanan sendiri."
    },
    multi3: {
        title: "4D3N All-Inclusive Bali & Nusa Penida Package (Premium)",
        rating: 4.8,
        reviews: 50,
        price: "IDR 3.000K",
        // ⭐ PERUBAHAN DI SINI (GAMBAR KETIGA/KANAN) ⭐
        mainImage: "https://i.pinimg.com/1200x/86/54/fb/8654fbfe00de8a18d4ea70b04fad4b73.jpg", 
        gallery: [
            "https://images.unsplash.com/photo-1588661730046-6415f94d0752?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1545648580-ff64f331985f?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1554160350-f1c50e42d99d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
        ],
        highlights: [
            "Akomodasi Hotel Bintang 4 pilihan di kawasan populer (Seminyak/Ubud).",
            "Layanan Transportasi Pribadi Premium.",
            "Termasuk semua kegiatan populer (Bali Swing, Watersport, dsb)."
        ],
        description: "Pengalaman tur mewah 4 hari 3 malam dengan akomodasi dan layanan premium. Semua sudah diatur untuk Anda, termasuk kunjungan ke lokasi-lokasi paling fotogenik."
    },
    // Tur 5D4N juga perlu ditambahkan data detailnya
    multi4: {
        title: "5D4N All-Inclusive Bali & Nusa Penida Package (Full Service)",
        rating: 4.9,
        reviews: 65,
        price: "IDR 3.600K",
        mainImage: "https://images.unsplash.com/photo-1545648580-ff64f331985f?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
        gallery: [
            "https://images.unsplash.com/photo-1545648580-ff64f331985f?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1554160350-f1c50e42d99d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1543355529-676b71891b65?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
        ],
        highlights: [
            "Durasi lebih panjang (5 hari) untuk menjelajahi Bali Utara dan Selatan.",
            "Termasuk Hotel, Transportasi, dan semua biaya.",
            "Jadwal fleksibel dengan pilihan wisata yang lebih banyak."
        ],
        description: "Nikmati liburan 5 hari 4 malam tanpa khawatir. Kami menyediakan segalanya mulai dari penginapan, transportasi, hingga tiket masuk, memberikan Anda lebih banyak waktu untuk bersantai dan menikmati Bali."
    },
    multi5: {
        title: "5D4N Bali & Nusa Penida Package (Basic)",
        rating: 5.0,
        reviews: 75,
        price: "IDR 1.800K",
        mainImage: "https://images.unsplash.com/photo-1554160350-f1c50e42d99d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
        gallery: [
            "https://images.unsplash.com/photo-1554160350-f1c50e42d99d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1548483864-75471d440c9d?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1594917992928-e4b0c273295c?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
        ],
        highlights: [
            "Transportasi dan Tur Harian selama 5 hari.",
            "Waktu luang yang banyak untuk eksplorasi pribadi.",
            "Ideal untuk pelancong yang ingin mengatur hotel sendiri."
        ],
        description: "Paket dasar 5 hari 4 malam yang menyediakan panduan transportasi dan rute perjalanan terbaik di Bali dan Nusa Penida, memberi Anda kebebasan penuh dalam memilih akomodasi."
    },
    multi6: {
        title: "5D4N All-Inclusive Bali & Nusa Penida Package (VIP)",
        rating: 4.7,
        reviews: 40,
        price: "IDR 3.800K",
        mainImage: "https://images.unsplash.com/photo-1594917992928-e4b0c273295c?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
        gallery: [
            "https://images.unsplash.com/photo-1594917992928-e4b0c273295c?q=80&w=1887&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1543355529-676b71891b65?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D",
            "https://images.unsplash.com/photo-1545648580-ff64f331985f?q=80&w=1974&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
        ],
        highlights: [
            "Hotel dan Resor Bintang 5.",
            "Pemandu Wisata Pribadi Eksklusif.",
            "Termasuk makan malam romantis di tempat-tempat terbaik."
        ],
        description: "Paket liburan 5 hari 4 malam paling eksklusif dengan fasilitas VIP, cocok untuk bulan madu atau perjalanan mewah. Semua detail akan diurus dengan standar tertinggi."
    }
};

function showDetail(id) {
    // ... (Fungsi Destinasi Populer tetap sama)
    const d = destinations[id];
    document.getElementById('detailImage').src = d.image;
    document.getElementById('detailTitle').textContent = d.title;
    document.getElementById('detailText').textContent = d.desc;
    document.getElementById('detailPopup').classList.remove('hidden');
}

function closeDetail() {
    document.getElementById('detailPopup').classList.add('hidden');
}

function showBudaya(id) {
    // ... (Fungsi Budaya tetap sama)
    const b = budayaData[id];
    document.getElementById('budayaImage').src = b.image;
    document.getElementById('budayaTitle').textContent = b.title;
    document.getElementById('budayaText').textContent = b.desc;
    document.getElementById('budayaPopup').classList.remove('hidden');
}

function closeBudaya() {
    document.getElementById('budayaPopup').classList.add('hidden');
}

function addDestination() {
    // ... (Fungsi Tambah Destinasi tetap sama)
    document.getElementById('addDestinasiPopup').classList.remove('hidden');
    document.getElementById('newDestinasiTitle').value = '';
    document.getElementById('newDestinasiDesc').value = '';
}

function closeAddDestination() {
    document.getElementById('addDestinasiPopup').classList.add('hidden');
}

function submitNewDestination() {
    // ... (Fungsi Submit Destinasi tetap sama)
    const title = document.getElementById('newDestinasiTitle').value.trim();
    const desc = document.getElementById('newDestinasiDesc').value.trim();

    if (title && desc) {
        alert(`Usulan Destinasi Baru\nNama: ${title}\nDeskripsi: ${desc}\n\nTerima kasih atas usulanmu! Kami akan meninjaunya.`);
        closeAddDestination();
    } else {
        alert('Mohon lengkapi Nama Destinasi dan Deskripsi Singkat.');
    }
}

// FUNGSI UNTUK DETAIL TUR DAY TRIP (sudah ada)
function showTourDetail(id) {
    const tour = tourPackages[id];
    if (!tour) return; 

    document.getElementById('tourTitle').textContent = tour.title;
    document.getElementById('tourRating').textContent = tour.rating.toFixed(1);
    document.getElementById('tourReviews').textContent = `(${tour.reviews} reviews)`;
    document.getElementById('tourDescription').textContent = tour.description;
    document.getElementById('tourPrice').textContent = tour.price;

    document.getElementById('tourMainImage').src = tour.mainImage;

    const highlightsList = document.getElementById('tourHighlights');
    highlightsList.innerHTML = ''; 
    tour.highlights.forEach(h => {
        const li = document.createElement('li');
        li.textContent = h;
        highlightsList.appendChild(li);
    });

    const galleryDiv = document.getElementById('tourGallery');
    galleryDiv.innerHTML = ''; 
    if (tour.gallery && tour.gallery.length > 0) {
        tour.gallery.forEach(imgSrc => {
            const img = document.createElement('img');
            img.src = imgSrc;
            img.alt = `Gallery Image for ${tour.title}`;
            img.classList.add('w-full', 'h-24', 'object-cover', 'rounded-lg', 'shadow-md', 'cursor-pointer');
            img.onclick = () => {
                document.getElementById('tourMainImage').src = imgSrc;
            };
            galleryDiv.appendChild(img);
        });
    } else {
        galleryDiv.innerHTML = '<p class="text-gray-500 col-span-3">Galeri belum tersedia.</p>';
    }


    document.getElementById('tourDetailPopup').classList.remove('hidden');
}

function closeTourDetail() {
    document.getElementById('tourDetailPopup').classList.add('hidden');
}

// FUNGSI BARU UNTUK DETAIL TUR MULTI-DAY
function showMultiDayDetail(id) {
    const tour = multiDayPackages[id];
    if (!tour) return; // Exit if tour ID is invalid

    // Menggunakan fungsi yang sama untuk detail popup, hanya perlu update data
    document.getElementById('tourTitle').textContent = tour.title;
    document.getElementById('tourRating').textContent = tour.rating.toFixed(1);
    document.getElementById('tourReviews').textContent = `(${tour.reviews} reviews)`;
    document.getElementById('tourDescription').textContent = tour.description;
    document.getElementById('tourPrice').textContent = tour.price;

    document.getElementById('tourMainImage').src = tour.mainImage;

    const highlightsList = document.getElementById('tourHighlights');
    highlightsList.innerHTML = ''; // Clear previous content
    tour.highlights.forEach(h => {
        const li = document.createElement('li');
        li.textContent = h;
        highlightsList.appendChild(li);
    });

    const galleryDiv = document.getElementById('tourGallery');
    galleryDiv.innerHTML = ''; // Clear previous content
    if (tour.gallery && tour.gallery.length > 0) {
        tour.gallery.forEach(imgSrc => {
            const img = document.createElement('img');
            img.src = imgSrc;
            img.alt = `Gallery Image for ${tour.title}`;
            img.classList.add('w-full', 'h-24', 'object-cover', 'rounded-lg', 'shadow-md', 'cursor-pointer');
            img.onclick = () => {
                document.getElementById('tourMainImage').src = imgSrc;
            };
            galleryDiv.appendChild(img);
        });
    } else {
        galleryDiv.innerHTML = '<p class="text-gray-500 col-span-3">Galeri belum tersedia.</p>';
    }

    // Show the popup
    document.getElementById('tourDetailPopup').classList.remove('hidden');
}

</script>

<footer class="bg-gray-900 text-white text-center py-10 mt-20">
    <p class="mb-2">© 2025 Explore Bali.id. All Rights Reserved.</p>
    <p class="text-gray-400 text-sm">
        Dibuat dengan ❤️ oleh Satria Shanta untuk memperkenalkan keindahan budaya dan pariwisata Bali.
    </p>
</footer>

</body>
</html>