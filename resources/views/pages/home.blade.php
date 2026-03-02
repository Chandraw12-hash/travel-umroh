@extends('layouts.app')

@section('content')

{{-- ================= NAVBAR ================= --}}
<nav class="fixed top-0 left-0 w-full z-50 bg-transparent backdrop-blur-lg border-b border-white/10 transition-all duration-300" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between h-16 md:h-20">
            {{-- Logo --}}
            <div class="flex items-center">
                <a href="/" class="flex items-center space-x-2">
                    <span class="text-white font-semibold text-base md:text-xl tracking-tight">Umroh<span class="text-emerald-400">VIP</span></span>
                </a>
            </div>

            {{-- Menu Desktop --}}
            <div class="hidden md:flex items-center space-x-8">
                <a href="#home" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Beranda</a>
                <a href="#packages" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Paket Umroh</a>
                <a href="#keunggulan" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Keunggulan</a>
                <a href="#testimoni" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Testimoni</a>
                <a href="#faq" class="text-white/90 hover:text-white transition-colors text-sm font-medium">FAQ</a>
                <a href="#kontak" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Kontak</a>
                <a href="#blog" class="text-white/90 hover:text-white transition-colors text-sm font-medium">Blog</a>
            </div>

            {{-- CTA Button & Mobile Menu --}}
            <div class="flex items-center space-x-4">
                <a href="https://wa.me/6281234567890" target="_blank"
                   class="hidden md:inline-flex px-4 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-sm font-semibold transition-all shadow-lg shadow-emerald-500/25">
                    Hubungi Kami
                </a>

                {{-- Mobile Menu Button --}}
                <button class="md:hidden text-white focus:outline-none" id="menu-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="md:hidden hidden bg-slate-900/95 backdrop-blur-lg border-t border-white/10" id="mobile-menu">
        <div class="px-4 py-4 space-y-3">
            <a href="#home" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Beranda</a>
            <a href="#packages" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Paket Umroh</a>
            <a href="#keunggulan" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Keunggulan</a>
            <a href="#testimoni" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Testimoni</a>
            <a href="#faq" class="block text-white/90 hover:text-white py-2 text-sm font-medium">FAQ</a>
            <a href="#kontak" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Kontak</a>
            <a href="#blog" class="block text-white/90 hover:text-white py-2 text-sm font-medium">Blog</a>
            <a href="https://wa.me/6281234567890" target="_blank"
               class="block w-full mt-4 px-4 py-3 bg-emerald-500 text-white rounded-lg text-center text-sm font-semibold">
                Hubungi Kami
            </a>
        </div>
    </div>
</nav>

{{-- ================= HERO SECTION ================= --}}
<header id="home" class="relative w-full min-h-screen flex items-center justify-center overflow-hidden bg-slate-900">
    {{-- Background Image --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1564760055775-d63b17a55c44?auto=format&fit=crop&w=1920&q=80"
             class="absolute inset-0 w-full h-full object-cover opacity-30"
             alt="Masjidil Haram">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/90 via-slate-900/70 to-slate-900/90"></div>
    </div>

    {{-- Floating Elements --}}
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-72 h-72 bg-emerald-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-emerald-500/3 rounded-full blur-3xl"></div>
    </div>

    {{-- Main Content --}}
    <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-6 py-20 md:py-0">
        <div class="text-center md:text-left md:max-w-3xl">
            {{-- Badge --}}
            <div class="mb-4 md:mb-6 animate-fade-in-up">
                <span class="inline-block px-3 py-1 bg-emerald-600/20 border border-emerald-400/30 text-emerald-300 rounded-full text-xs font-medium tracking-wide">
                    TRAVEL UMROH TERPERCAYA SEJAK 2014
                </span>
            </div>

            {{-- Title --}}
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-4 md:mb-6 animate-fade-in-up animation-delay-200">
                Perjalanan Ibadah Umroh
                <span class="block text-emerald-400 mt-2">Bersama UmrohVIP</span>
            </h1>

            {{-- Description --}}
            <p class="text-sm sm:text-base md:text-lg text-gray-300 mb-6 md:mb-8 max-w-2xl md:mx-0 mx-auto leading-relaxed animate-fade-in-up animation-delay-300">
                Nikmati pengalaman ibadah yang tak terlupakan dengan layanan premium,
                hotel bintang 5 dan pembimbing berpengalaman. Kami berkomitmen memberikan
                pelayanan terbaik untuk kekhusyukan ibadah Anda.
            </p>

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4 md:gap-8 mb-8 md:mb-10 max-w-2xl md:mx-0 mx-auto animate-fade-in-up animation-delay-400">
                <div class="text-center md:text-left">
                    <div class="text-xl md:text-2xl font-bold text-white">500+</div>
                    <div class="text-xs md:text-sm text-gray-400">Jamaah per Tahun</div>
                </div>
                <div class="text-center md:text-left">
                    <div class="text-xl md:text-2xl font-bold text-white">10+</div>
                    <div class="text-xs md:text-sm text-gray-400">Tahun Pengalaman</div>
                </div>
                <div class="text-center md:text-left">
                    <div class="text-xl md:text-2xl font-bold text-white">100%</div>
                    <div class="text-xs md:text-sm text-gray-400">Kepuasan Jamaah</div>
                </div>
            </div>

            {{-- CTA Buttons --}}
            <div class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center md:justify-start animate-fade-in-up animation-delay-500">
                <a href="#packages"
                   class="group px-6 md:px-8 py-3 md:py-4 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold rounded-lg transition-all shadow-lg shadow-emerald-500/25 text-sm md:text-base flex items-center justify-center gap-2">
                    Lihat Paket Umroh
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
                <a href="https://wa.me/6281234567890"
                   target="_blank"
                   class="group px-6 md:px-8 py-3 md:py-4 border border-white/30 text-white rounded-lg hover:bg-white hover:text-slate-900 transition-all text-sm md:text-base flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.177.181-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087.159.058 1.011.477 1.184.564.173.087.289.13.332.202.043.072.043.419-.101.824z"></path>
                    </svg>
                    Konsultasi Gratis
                </a>
            </div>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 hidden md:block">
        <div class="w-5 h-9 border-2 border-white/30 rounded-full flex justify-center">
            <div class="w-1 h-2 bg-white/60 rounded-full mt-2 animate-scroll"></div>
        </div>
    </div>
</header>

{{-- ================= KEUNGGULAN ================= --}}
<section id="keunggulan" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Section Header --}}
        <div class="text-center mb-12 md:mb-16">
            <span class="text-emerald-600 font-semibold text-xs tracking-widest uppercase mb-3 block">KEUNGGULAN</span>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 mb-4">Mengapa Memilih Kami?</h2>
            <p class="text-sm md:text-base text-gray-500 max-w-2xl mx-auto">
                Standar pelayanan premium untuk kenyamanan dan kekhusyukan ibadah Anda
            </p>
        </div>

        {{-- Benefits Grid --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6 lg:gap-8">
            @php
            $benefits = [
                [
                    'icon' => 'hotel',
                    'title' => 'Hotel Bintang 5',
                    'desc' => 'Akomodasi premium dekat Masjidil Haram & Nabawi dengan jarak 5-10 menit jalan kaki',
                    'features' => ['AC Central', 'TV LCD', 'Kamar Mandi Dalam', 'Buffet Breakfast']
                ],
                [
                    'icon' => 'user',
                    'title' => 'Muthawif Profesional',
                    'desc' => 'Pendamping ibadah berpengalaman & bersertifikat internasional dari KSA',
                    'features' => ['Hafiz Quran', 'Berpengalaman 10+ Tahun', 'Bersertifikat Resmi', 'Ramah']
                ],
                [
                    'icon' => 'bus',
                    'title' => 'Transportasi VIP',
                    'desc' => 'Bus premium AC & penerbangan maskapai terbaik langsung dari Indonesia',
                    'features' => ['Bus AC', 'Maskapai Terbaik', 'Bagasi 30kg', 'Asuransi Perjalanan']
                ],
                [
                    'icon' => 'visa',
                    'title' => 'Visa & Handling',
                    'desc' => 'Proses cepat, aman, dan 100% beres tanpa ribet',
                    'features' => ['Visa Jadi', 'Paspor', 'Fingerprint', 'Medical Check']
                ],
                [
                    'icon' => 'food',
                    'title' => 'Catering Nusantara',
                    'desc' => 'Menu khas Indonesia 3x sehari dengan standar kebersihan tinggi',
                    'features' => ['Menu Indonesia', 'Halal Certified', '3x Sehari', 'Snack Box']
                ],
                [
                    'icon' => 'support',
                    'title' => 'Support 24 Jam',
                    'desc' => 'Tim profesional siap membantu kapan saja selama perjalanan',
                    'features' => ['Tim Lokal', 'Emergency Call', 'Ambulance 24 Jam', 'Dokter']
                ],
                [
                    'icon' => 'guide',
                    'title' => 'Tour Guide Berpengalaman',
                    'desc' => 'Pemandu wisata yang memahami sejarah Islam dengan baik',
                    'features' => ['Sejarah Islam', 'Multilingual', 'Ramah', 'Professional']
                ],
                [
                    'icon' => 'insurance',
                    'title' => 'Asuransi Perjalanan',
                    'desc' => 'Perlindungan lengkap selama perjalanan ibadah',
                    'features' => ['Kecelakaan', 'Kesehatan', 'Bagasi', 'Pembatalan']
                ],
                [
                    'icon' => 'manasik',
                    'title' => 'Bimbingan Manasik',
                    'desc' => 'Pembelajaran tata cara umroh sebelum keberangkatan',
                    'features' => ['6x Pertemuan', 'Praktik Langsung', 'Modul Lengkap', 'Sertifikat']
                ]
            ];
            @endphp

            @foreach($benefits as $index => $item)
            <div class="group bg-slate-50 p-6 rounded-xl border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-white mb-4 group-hover:scale-110 transition-transform">
                    @if($item['icon'] == 'hotel')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3-2 2 2 2-2 2 2 2-2 3 2z"></path>
                    </svg>
                    @elseif($item['icon'] == 'user')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    @elseif($item['icon'] == 'bus')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    @elseif($item['icon'] == 'visa')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    @elseif($item['icon'] == 'food')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    @elseif($item['icon'] == 'support')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    @elseif($item['icon'] == 'guide')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    @elseif($item['icon'] == 'insurance')
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    @else
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    @endif
                </div>
                <h4 class="text-lg font-semibold text-slate-900 mb-2">{{ $item['title'] }}</h4>
                <p class="text-sm text-gray-500 mb-3">{{ $item['desc'] }}</p>
                <ul class="space-y-1">
                    @foreach($item['features'] as $feature)
                    <li class="text-xs text-gray-500 flex items-center gap-1">
                        <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>

        {{-- Trust Badges --}}
        <div class="mt-12 pt-8 border-t border-gray-200">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="text-center">
                    <div class="text-2xl font-bold text-emerald-600">100%</div>
                    <div class="text-xs text-gray-500">Visa Approval</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-emerald-600">5000+</div>
                    <div class="text-xs text-gray-500">Jamaah Berangkat</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-emerald-600">50+</div>
                    <div class="text-xs text-gray-500">Hotel Partner</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-emerald-600">24/7</div>
                    <div class="text-xs text-gray-500">Support</div>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ================= PAKET UMROH ================= --}}
<section id="packages" class="py-16 md:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Section Header --}}
        <div class="text-center mb-12 md:mb-16">
            <span class="text-emerald-600 font-semibold text-xs tracking-widest uppercase mb-3 block">PAKET UMROH</span>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 mb-4">Pilihan Paket Eksklusif</h2>
            <p class="text-sm md:text-base text-gray-500 max-w-2xl mx-auto">
                Pilih paket yang paling sesuai dengan kebutuhan dan budget Anda
            </p>
        </div>

        {{-- Package Categories --}}
        <div class="flex justify-center gap-2 mb-8">
            <button class="px-4 py-2 bg-emerald-500 text-white rounded-lg text-sm font-semibold">Semua Paket</button>
            <button class="px-4 py-2 bg-white text-slate-700 rounded-lg text-sm font-semibold hover:bg-emerald-50 transition">Reguler</button>
            <button class="px-4 py-2 bg-white text-slate-700 rounded-lg text-sm font-semibold hover:bg-emerald-50 transition">Plus Turki</button>
            <button class="px-4 py-2 bg-white text-slate-700 rounded-lg text-sm font-semibold hover:bg-emerald-50 transition">VIP</button>
        </div>

        {{-- Packages Grid --}}
        <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
            @php
            $packages = [
                [
                    'name' => 'Umroh Reguler 9 Hari',
                    'price' => '29.900.000',
                    'original_price' => '32.900.000',
                    'discount' => '10%',
                    'duration' => '9 Hari 8 Malam',
                    'hotel' => 'Bintang 4',
                    'distance' => '500m',
                    'features' => [
                        'Hotel Bintang 4 dekat Masjidil Haram (500m)',
                        'Hotel Bintang 4 dekat Masjid Nabawi (300m)',
                        'Katering Nusantara 3x sehari',
                        'Visa & handling lengkap',
                        'Transportasi VIP bus AC',
                        'Pembimbing profesional',
                        'Air zam-zam 5 liter',
                        'Manasik 6x pertemuan',
                        'Asuransi perjalanan',
                        'Muthawif berpengalaman'
                    ],
                    'popular' => false
                ],
                [
                    'name' => 'Umroh Plus Turki 12 Hari',
                    'price' => '39.900.000',
                    'original_price' => '45.900.000',
                    'discount' => '15%',
                    'duration' => '12 Hari 11 Malam',
                    'hotel' => 'Bintang 5',
                    'distance' => '300m',
                    'features' => [
                        'Hotel Bintang 5 di Makkah (300m)',
                        'Hotel Bintang 5 di Madinah (200m)',
                        'Tour Turki 3 hari 2 malam',
                        'Kunjungan Istanbul, Ankara',
                        'Katering premium',
                        'Visa express 3 hari',
                        'Private muthawif',
                        'Lounge VIP bandara',
                        'Bagasi 40kg',
                        'Souvenir eksklusif'
                    ],
                    'popular' => true
                ],
                [
                    'name' => 'Umroh VIP 5 Star',
                    'price' => '49.900.000',
                    'original_price' => '55.900.000',
                    'discount' => '12%',
                    'duration' => '10 Hari 9 Malam',
                    'hotel' => 'Executive',
                    'distance' => '100m',
                    'features' => [
                        'Hotel Executive full service',
                        'Private muthawif berpengalaman',
                        'Lounge VIP di bandara',
                        'Catering internasional',
                        'Private car selama di tanah suci',
                        'Priority check-in',
                        'Extra bagasi 50kg',
                        'Dokter pribadi',
                        'Ambulance standby',
                        'Semua fasilitas premium'
                    ],
                    'popular' => false
                ]
            ];
            @endphp

            @foreach($packages as $package)
            <div class="relative group">
                @if($package['popular'])
                <div class="absolute -top-3 left-1/2 transform -translate-x-1/2 z-10">
                    <span class="bg-gradient-to-r from-amber-500 to-amber-600 text-white px-4 py-1 rounded-full text-xs font-semibold shadow-lg">
                        PALING POPULER
                    </span>
                </div>
                @endif

                <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 {{ $package['popular'] ? 'border-2 border-emerald-500 scale-105' : 'border border-gray-200' }}">
                    {{-- Discount Badge --}}
                    @if($package['discount'])
                    <div class="absolute top-4 right-4 bg-red-500 text-white px-2 py-1 rounded-lg text-xs font-bold">
                        Hemat {{ $package['discount'] }}
                    </div>
                    @endif

                    {{-- Header --}}
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $package['name'] }}</h3>
                        <div class="flex items-baseline gap-2 mb-2">
                            @if(isset($package['original_price']))
                            <span class="text-sm text-gray-400 line-through">Rp {{ $package['original_price'] }}</span>
                            @endif
                            <span class="text-2xl font-bold text-emerald-600">Rp {{ $package['price'] }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <span class="px-2 py-1 bg-gray-100 rounded">{{ $package['duration'] }}</span>
                            <span class="px-2 py-1 bg-gray-100 rounded">{{ $package['hotel'] }}</span>
                            <span class="px-2 py-1 bg-gray-100 rounded">{{ $package['distance'] }}</span>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="p-6">
                        <ul class="space-y-2 mb-6">
                            @foreach($package['features'] as $feature)
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 text-emerald-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-xs text-gray-600">{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>

                        {{-- CTA Button --}}
                        <a href="https://wa.me/6281234567890?text=Saya%20tertarik%20dengan%20paket%20{{ urlencode($package['name']) }}"
                           target="_blank"
                           class="block w-full py-3 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white text-center font-semibold rounded-lg transition-all text-sm">
                            Daftar Sekarang
                        </a>

                        {{-- Payment Options --}}
                        <div class="mt-3 text-center">
                            <span class="text-xs text-gray-400">*Bisa cicil 0% dengan kartu kredit</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Additional Packages --}}
        <div class="mt-8 grid md:grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded-lg border border-gray-200">
                <h4 class="font-semibold text-slate-900 mb-2">Paket Private</h4>
                <p class="text-xs text-gray-500 mb-2">Untuk keluarga atau group kecil dengan layanan eksklusif</p>
                <a href="https://wa.me/6281234567890" class="text-emerald-600 text-sm font-semibold hover:underline">Request Quote →</a>
            </div>
            <div class="bg-white p-4 rounded-lg border border-gray-200">
                <h4 class="font-semibold text-slate-900 mb-2">Paket Corporate</h4>
                <p class="text-xs text-gray-500 mb-2">Untuk perusahaan atau instansi dengan kebutuhan khusus</p>
                <a href="https://wa.me/6281234567890" class="text-emerald-600 text-sm font-semibold hover:underline">Request Quote →</a>
            </div>
        </div>

        {{-- Additional Info --}}
        <div class="mt-12 text-center">
            <p class="text-sm text-gray-500 mb-4">Butuh paket khusus atau pertanyaan?</p>
            <a href="https://wa.me/6281234567890" target="_blank"
               class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold text-sm transition-all">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.177.181-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087.159.058 1.011.477 1.184.564.173.087.289.13.332.202.043.072.043.419-.101.824z"></path>
                </svg>
                Konsultasi via WhatsApp
            </a>
        </div>

    </div>
</section>

{{-- ================= TESTIMONI ================= --}}
<section id="testimoni" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Section Header --}}
        <div class="text-center mb-12 md:mb-16">
            <span class="text-emerald-600 font-semibold text-xs tracking-widest uppercase mb-3 block">TESTIMONI</span>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 mb-4">Apa Kata Mereka</h2>
            <p class="text-sm md:text-base text-gray-500 max-w-2xl mx-auto">
                Kepercayaan dan kepuasan jamaah adalah prioritas utama kami
            </p>
        </div>

        {{-- Testimonials Grid --}}
        <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
            @php
            $testimonials = [
                [
                    'name' => 'Ahmad Fauzi',
                    'role' => 'Pengusaha, Jakarta',
                    'image' => 'AF',
                    'text' => 'Pelayanan sangat memuaskan, hotel dekat sekali dengan Masjidil Haram. Semua terurus dengan baik dari A sampai Z. Tim sangat responsif dan profesional. Alhamdulillah ibadah jadi khusyuk.',
                    'rating' => 5,
                    'date' => 'Januari 2024'
                ],
                [
                    'name' => 'Nurhayati',
                    'role' => 'Ibu Rumah Tangga, Bandung',
                    'image' => 'NH',
                    'text' => 'Alhamdulillah ibadah jadi lebih nyaman dan khusyuk. Pembimbingnya sabar dan profesional. Makanan enak, hotel bersih, transportasi nyaman. Next mau umroh lagi pasti sama UmrohVIP.',
                    'rating' => 5,
                    'date' => 'Februari 2024'
                ],
                [
                    'name' => 'Ridwan Kurniawan',
                    'role' => 'Dokter, Surabaya',
                    'image' => 'RK',
                    'text' => 'Travel terpercaya dan sangat profesional. Fasilitasnya mewah dan pelayanan ramah. Proses visa cepat, briefing jelas, pendampingan 24 jam. Recommended banget!',
                    'rating' => 5,
                    'date' => 'Maret 2024'
                ],
                [
                    'name' => 'Siti Aminah',
                    'role' => 'Guru, Semarang',
                    'image' => 'SA',
                    'text' => 'Baru pertama kali umroh, awalnya khawatir tapi Alhamdulillah lancar. Tim selalu siap membantu. Terima kasih UmrohVIP.',
                    'rating' => 5,
                    'date' => 'April 2024'
                ],
                [
                    'name' => 'Hasan Basri',
                    'role' => 'Pensiunan, Yogyakarta',
                    'image' => 'HB',
                    'text' => 'Pelayanan ramah, hotel strategis, makanan enak. Pembimbingnya sabar menjelaskan. Puas banget.',
                    'rating' => 5,
                    'date' => 'Mei 2024'
                ],
                [
                    'name' => 'Dewi Sartika',
                    'role' => 'Karyawan Swasta, Bali',
                    'image' => 'DS',
                    'text' => 'Worth it banget! Harga sesuai dengan fasilitas. Next mau ajak keluarga.',
                    'rating' => 5,
                    'date' => 'Juni 2024'
                ]
            ];
            @endphp

            @foreach($testimonials as $testimonial)
            <div class="bg-slate-50 p-6 rounded-xl border border-gray-100 hover:shadow-xl transition-all">
                {{-- Rating --}}
                <div class="flex gap-1 mb-4">
                    @for($i = 0; $i < $testimonial['rating']; $i++)
                    <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                    </svg>
                    @endfor
                </div>

                {{-- Quote --}}
                <p class="text-sm text-gray-600 mb-4 italic">
                    "{{ $testimonial['text'] }}"
                </p>

                {{-- Date --}}
                <div class="text-xs text-gray-400 mb-4">{{ $testimonial['date'] }}</div>

                {{-- Author --}}
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-white font-semibold text-sm">
                        {{ $testimonial['image'] }}
                    </div>
                    <div>
                        <div class="font-semibold text-slate-900 text-sm">{{ $testimonial['name'] }}</div>
                        <div class="text-xs text-gray-500">{{ $testimonial['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Video Testimonials --}}
        <div class="mt-12">
            <h3 class="text-lg font-semibold text-slate-900 mb-6 text-center">Testimoni Video</h3>
            <div class="grid md:grid-cols-3 gap-4">
                <div class="aspect-video bg-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="aspect-video bg-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="aspect-video bg-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ================= FAQ SECTION ================= --}}
<section id="faq" class="py-16 md:py-24 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6">

        {{-- Section Header --}}
        <div class="text-center mb-12 md:mb-16">
            <span class="text-emerald-600 font-semibold text-xs tracking-widest uppercase mb-3 block">FAQ</span>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 mb-4">Pertanyaan Umum</h2>
            <p class="text-sm md:text-base text-gray-500 max-w-2xl mx-auto">
                Jawaban untuk pertanyaan yang sering diajukan
            </p>
        </div>

        {{-- FAQ Grid --}}
        <div class="space-y-4">
            @php
            $faqs = [
                [
                    'q' => 'Berapa lama proses visa umroh?',
                    'a' => 'Proses visa umroh biasanya memakan waktu 5-7 hari kerja setelah dokumen lengkap. Kami akan membantu mengurus semua dokumen dengan cepat dan aman.'
                ],
                [
                    'q' => 'Apa saja dokumen yang diperlukan?',
                    'a' => 'Dokumen yang diperlukan: Paspor asli masa berlaku minimal 7 bulan, foto berwarna background putih, KTP, KK, Akta Nikah (untuk suami istri), buku vaksin meningitis, dan surat keterangan sehat.'
                ],
                [
                    'q' => 'Apada fasilitas yang didapat selama di tanah suci?',
                    'a' => 'Fasilitas lengkap: hotel bintang 5 dekat masjid, makan 3x sehari menu nusantara, transportasi bus AC, muthawif berpengalaman, air zam-zam, dan perlengkapan ibadah.'
                ],
                [
                    'q' => 'Bagaimana sistem pembayarannya?',
                    'a' => 'Kami menerima pembayaran transfer bank, kartu kredit (bisa cicil 0%), dan tunai. DP minimal 50% dan pelunasan H-30 sebelum keberangkatan.'
                ],
                [
                    'q' => 'Apakah ada bimbingan manasik?',
                    'a' => 'Ya, kami memberikan bimbingan manasik sebanyak 6x pertemuan sebelum keberangkatan. Dilengkapi dengan modul dan praktik langsung.'
                ],
                [
                    'q' => 'Berapa kg bagasi yang diperbolehkan?',
                    'a' => 'Bagasi 30-50kg tergantung paket yang dipilih. Untuk paket reguler 30kg, paket VIP 40kg, dan paket executive 50kg.'
                ],
                [
                    'q' => 'Apakah ada pendamping dari Indonesia?',
                    'a' => 'Ya, kami menyediakan muthawif berpengalaman yang akan mendampingi dari Indonesia hingga kembali ke tanah air.'
                ],
                [
                    'q' => 'Bagaimana jika ada keadaan darurat?',
                    'a' => 'Kami menyediakan tim support 24 jam di tanah suci, termasuk dokter, ambulans, dan kontak darurat yang bisa dihubungi kapan saja.'
                ]
            ];
            @endphp

            @foreach($faqs as $index => $faq)
            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                <button class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFaq({{ $index }})">
                    <span class="font-semibold text-slate-900">{{ $faq['q'] }}</span>
                    <svg class="w-5 h-5 text-gray-500 transform transition-transform" id="faq-icon-{{ $index }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div class="hidden px-6 pb-4 text-sm text-gray-600" id="faq-answer-{{ $index }}">
                    {{ $faq['a'] }}
                </div>
            </div>
            @endforeach
        </div>

        {{-- Still Have Questions --}}
        <div class="mt-8 text-center">
            <p class="text-sm text-gray-500">Masih ada pertanyaan?</p>
            <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-2 text-emerald-600 font-semibold text-sm hover:underline mt-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.177.181-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087.159.058 1.011.477 1.184.564.173.087.289.13.332.202.043.072.043.419-.101.824z"></path>
                </svg>
                Tanya via WhatsApp
            </a>
        </div>

    </div>
</section>

{{-- ================= BLOG SECTION ================= --}}
<section id="blog" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Section Header --}}
        <div class="text-center mb-12 md:mb-16">
            <span class="text-emerald-600 font-semibold text-xs tracking-widest uppercase mb-3 block">BLOG</span>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 mb-4">Artikel & Tips Umroh</h2>
            <p class="text-sm md:text-base text-gray-500 max-w-2xl mx-auto">
                Informasi dan panduan seputar ibadah umroh
            </p>
        </div>

        {{-- Blog Grid --}}
        <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
            @php
            $blogs = [
                [
                    'title' => 'Panduan Lengkap Umroh untuk Pemula',
                    'excerpt' => 'Langkah-langkah persiapan umroh dari A sampai Z untuk jamaah pertama kali.',
                    'date' => '15 Mei 2024',
                    'read_time' => '5 menit',
                    'image' => ''
                ],
                [
                    'title' => 'Tips Memilih Paket Umroh yang Tepat',
                    'excerpt' => 'Cara memilih paket umroh sesuai budget dan kebutuhan Anda.',
                    'date' => '10 Mei 2024',
                    'read_time' => '4 menit',
                    'image' => ''
                ],
                [
                    'title' => 'Doa dan Zikir Sepanjang Perjalanan Umroh',
                    'excerpt' => 'Kumpulan doa dan zikir yang dibaca selama ibadah umroh.',
                    'date' => '5 Mei 2024',
                    'read_time' => '6 menit',
                    'image' => ''
                ],
                [
                    'title' => 'Sejarah Masjidil Haram dan Kabah',
                    'excerpt' => 'Mengenal sejarah dan keistimewaan Masjidil Haram dan Kabah.',
                    'date' => '1 Mei 2024',
                    'read_time' => '7 menit',
                    'image' => ''
                ],
                [
                    'title' => 'Perbedaan Umroh dan Haji',
                    'excerpt' => 'Memahami perbedaan mendasar antara ibadah umroh dan haji.',
                    'date' => '25 April 2024',
                    'read_time' => '3 menit',
                    'image' => ''
                ],
                [
                    'title' => 'Persiapan Fisik Sebelum Berangkat Umroh',
                    'excerpt' => 'Tips menjaga kesehatan dan kebugaran sebelum berangkat umroh.',
                    'date' => '20 April 2024',
                    'read_time' => '4 menit',
                    'image' => ''
                ]
            ];
            @endphp

            @foreach($blogs as $blog)
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all">
                <div class="h-40 bg-gradient-to-br from-emerald-100 to-emerald-50 flex items-center justify-center text-4xl">
                    {{ $blog['image'] }}
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                        <span>{{ $blog['date'] }}</span>
                        <span>•</span>
                        <span>{{ $blog['read_time'] }}</span>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2">{{ $blog['title'] }}</h3>
                    <p class="text-xs text-gray-500 mb-4">{{ $blog['excerpt'] }}</p>
                    <a href="#" class="text-emerald-600 text-sm font-semibold hover:underline">Baca Selengkapnya →</a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- View All Button --}}
        <div class="text-center mt-8">
            <a href="#" class="inline-flex items-center gap-2 text-emerald-600 font-semibold text-sm hover:underline">
                Lihat Semua Artikel
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>

    </div>
</section>

{{-- ================= CTA SECTION ================= --}}
<section class="py-16 md:py-20 bg-gradient-to-r from-emerald-600 to-emerald-700 relative overflow-hidden">
    {{-- Decorative Elements --}}
    <div class="absolute inset-0">
        <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-white/5 rounded-full"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 text-center">
        <h3 class="text-xl md:text-2xl lg:text-3xl font-bold text-white mb-4">
            Siap Untuk Ibadah Umroh yang Nyaman?
        </h3>
        <p class="text-sm md:text-base text-emerald-100 mb-8 max-w-2xl mx-auto">
            Dapatkan pengalaman ibadah terbaik dengan layanan premium kami.
            Tim kami siap membantu Anda dari awal hingga kembali ke tanah air.
        </p>

        {{-- Countdown Timer --}}
        <div class="flex justify-center gap-4 mb-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-white/10 rounded-lg flex items-center justify-center text-2xl font-bold text-white">15</div>
                <div class="text-xs text-emerald-200 mt-1">Hari</div>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-white/10 rounded-lg flex items-center justify-center text-2xl font-bold text-white">08</div>
                <div class="text-xs text-emerald-200 mt-1">Jam</div>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-white/10 rounded-lg flex items-center justify-center text-2xl font-bold text-white">45</div>
                <div class="text-xs text-emerald-200 mt-1">Menit</div>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-white/10 rounded-lg flex items-center justify-center text-2xl font-bold text-white">30</div>
                <div class="text-xs text-emerald-200 mt-1">Detik</div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://wa.me/6281234567890" target="_blank"
               class="group px-6 md:px-8 py-3 md:py-4 bg-white text-emerald-600 font-semibold rounded-lg hover:bg-emerald-50 transition-all shadow-lg text-sm md:text-base flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.087-.177.181-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087.159.058 1.011.477 1.184.564.173.087.289.13.332.202.043.072.043.419-.101.824z"></path>
                </svg>
                Hubungi Kami Sekarang
            </a>
            <a href="#packages"
               class="group px-6 md:px-8 py-3 md:py-4 border-2 border-white text-white rounded-lg hover:bg-white hover:text-emerald-600 transition-all text-sm md:text-base flex items-center justify-center gap-2">
                Lihat Semua Paket
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- ================= CONTACT SECTION ================= --}}
<section id="kontak" class="py-16 md:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- Section Header --}}
        <div class="text-center mb-12 md:mb-16">
            <span class="text-emerald-600 font-semibold text-xs tracking-widest uppercase mb-3 block">KONTAK</span>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-slate-900 mb-4">Hubungi Kami</h2>
            <p class="text-sm md:text-base text-gray-500 max-w-2xl mx-auto">
                Kami siap membantu menjawab pertanyaan Anda
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
            {{-- Contact Form --}}
            <div class="bg-slate-50 p-6 md:p-8 rounded-xl border border-gray-200">
                <h3 class="text-lg font-semibold text-slate-900 mb-6">Kirim Pesan</h3>
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent" placeholder="Masukkan nama Anda">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                        <input type="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent" placeholder="Masukkan email Anda">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">No. WhatsApp</label>
                        <input type="tel" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent" placeholder="Masukkan nomor WhatsApp">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pesan</label>
                        <textarea rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent" placeholder="Tulis pesan Anda..."></textarea>
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold rounded-lg transition-all">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            {{-- Contact Info & Map --}}
            <div>
                <div class="bg-slate-50 p-6 rounded-xl border border-gray-200 mb-6">
                    <h3 class="text-lg font-semibold text-slate-900 mb-4">Informasi Kontak</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Kantor Pusat</div>
                                <div class="text-sm text-gray-500">Jl. Sudirman No. 123, Jakarta Pusat 12345</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Telepon</div>
                                <div class="text-sm text-gray-500">+62 21 1234 5678</div>
                                <div class="text-sm text-gray-500">+62 812 3456 7890 (WhatsApp)</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Email</div>
                                <div class="text-sm text-gray-500">info@umrohvip.com</div>
                                <div class="text-sm text-gray-500">marketing@umrohvip.com</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center text-emerald-600 flex-shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-slate-900">Jam Operasional</div>
                                <div class="text-sm text-gray-500">Senin - Jumat: 09.00 - 17.00</div>
                                <div class="text-sm text-gray-500">Sabtu: 09.00 - 13.00</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Map --}}
                <div class="bg-slate-200 h-64 rounded-xl overflow-hidden">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.865561!3d-6.2087634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f4f5a5b5b5b5%3A0x5b5b5b5b5b5b5b5b!2sJakarta!5e0!3m2!1sen!2sid!4v1620000000000!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ================= FOOTER ================= --}}
<footer class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 md:py-16">
        {{-- Main Footer --}}
        <div class="grid md:grid-cols-4 gap-8 md:gap-10 mb-8 md:mb-12">
            {{-- Company Info --}}
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    <span class="text-white font-semibold text-base md:text-xl">Umroh<span class="text-emerald-400">VIP</span></span>
                </div>
                <p class="text-xs md:text-sm text-gray-400 leading-relaxed mb-4">
                    Travel umroh terpercaya dengan pengalaman lebih dari 10 tahun melayani ribuan jamaah ke tanah suci. Berizin resmi Kemenag RI.
                </p>
                <div class="flex space-x-3">
                    <a href="#" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition-colors">
                        <span class="sr-only">Facebook</span>
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"></path>
                        </svg>
                    </a>
                    <a href="#" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition-colors">
                        <span class="sr-only">Instagram</span>
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1112.324 0 6.162 6.162 0 01-12.324 0zM12 16a4 4 0 110-8 4 4 0 010 8zm4.965-10.405a1.44 1.44 0 112.881.001 1.44 1.44 0 01-2.881-.001z"></path>
                        </svg>
                    </a>
                    <a href="#" class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-emerald-600 transition-colors">
                        <span class="sr-only">YouTube</span>
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"></path>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="text-white font-semibold text-sm md:text-base mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="#home" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Beranda</a></li>
                    <li><a href="#packages" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Paket Umroh</a></li>
                    <li><a href="#keunggulan" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Keunggulan</a></li>
                    <li><a href="#testimoni" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Testimoni</a></li>
                    <li><a href="#faq" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">FAQ</a></li>
                    <li><a href="#blog" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Blog</a></li>
                </ul>
            </div>

            {{-- Support --}}
            <div>
                <h4 class="text-white font-semibold text-sm md:text-base mb-4">Support</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">FAQ</a></li>
                    <li><a href="#" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="#" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Cara Pembayaran</a></li>
                    <li><a href="#" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">SOP Keberangkatan</a></li>
                    <li><a href="#" class="text-xs md:text-sm text-gray-400 hover:text-emerald-400 transition-colors">Info Terkini</a></li>
                </ul>
            </div>

            {{-- Download App --}}
            <div>
                <h4 class="text-white font-semibold text-sm md:text-base mb-4">Download App</h4>
                <p class="text-xs text-gray-400 mb-3">Dapatkan kemudahan akses informasi melalui aplikasi mobile</p>
                <div class="space-y-2">
                    <a href="#" class="flex items-center gap-2 bg-slate-800 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3.609 1.814L13.792 12 3.61 22.186 18.217 12 3.608 1.814z"></path>
                        </svg>
                        <span class="text-xs">Download di App Store</span>
                    </a>
                    <a href="#" class="flex items-center gap-2 bg-slate-800 px-4 py-2 rounded-lg hover:bg-slate-700 transition">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3.609 1.814L13.792 12 3.61 22.186 18.217 12 3.608 1.814z"></path>
                        </svg>
                        <span class="text-xs">Download di Play Store</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Partners --}}
        <div class="py-6 border-t border-slate-800">
            <p class="text-xs text-gray-400 text-center mb-4">Partner Resmi Kami</p>
            <div class="flex flex-wrap justify-center gap-4 md:gap-8">
                <span class="text-xs text-gray-500">Garuda Indonesia</span>
                <span class="text-xs text-gray-500">Saudi Airlines</span>
                <span class="text-xs text-gray-500">Emirates</span>
                <span class="text-xs text-gray-500">Kemenag RI</span>
                <span class="text-xs text-gray-500">Hilton Hotels</span>
                <span class="text-xs text-gray-500">Accor Hotels</span>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="pt-6 border-t border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-xs text-gray-400">
                © 2024 UmrohVIP. All rights reserved. | PPIU No. 123/2024
            </p>
            <div class="flex gap-4">
                <a href="#" class="text-xs text-gray-400 hover:text-emerald-400 transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="text-xs text-gray-400 hover:text-emerald-400 transition-colors">Kebijakan Privasi</a>
                <a href="#" class="text-xs text-gray-400 hover:text-emerald-400 transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

{{-- ================= WHATSAPP FLOATING BUTTON ================= --}}


{{-- ================= CUSTOM STYLES ================= --}}
<style>
    /* Custom Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scroll {
        0% {
            transform: translateY(0);
            opacity: 1;
        }
        100% {
            transform: translateY(15px);
            opacity: 0;
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    .animate-scroll {
        animation: scroll 2s infinite;
    }

    .animation-delay-200 {
        animation-delay: 200ms;
        opacity: 0;
    }

    .animation-delay-300 {
        animation-delay: 300ms;
        opacity: 0;
    }

    .animation-delay-400 {
        animation-delay: 400ms;
        opacity: 0;
    }

    .animation-delay-500 {
        animation-delay: 500ms;
        opacity: 0;
    }

    /* Navbar Scroll Effect */
    .navbar-scrolled {
        background: rgba(15, 23, 42, 0.95) !important;
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Smooth Scroll */
    html {
        scroll-behavior: smooth;
    }

    /* Better transitions */
    a, button {
        transition: all 0.3s ease;
    }

    /* Hide elements by default for animation */
    .animate-fade-in-up {
        opacity: 0;
    }
</style>

{{-- ================= SCRIPTS ================= --}}
<script>
    // Navbar Scroll Effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });

    // Mobile Menu Toggle
    document.getElementById('menu-btn').addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });

    // Close mobile menu when clicking a link
    document.querySelectorAll('#mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.add('hidden');
        });
    });

    // Smooth scroll for anchor links - PERBAIKAN
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');

            // Skip jika linknya WhatsApp atau link eksternal
            if (href === '#' || href.startsWith('http') || this.href.includes('wa.me') || this.target === '_blank') {
                return; // Biarkan link bekerja normal
            }

            e.preventDefault();
            const target = document.querySelector(href);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // FAQ Toggle
    window.toggleFaq = function(index) {
        const answer = document.getElementById(`faq-answer-${index}`);
        const icon = document.getElementById(`faq-icon-${index}`);

        if (answer.classList.contains('hidden')) {
            answer.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        } else {
            answer.classList.add('hidden');
            icon.style.transform = 'rotate(0deg)';
        }
    };

    // Form submission
    document.querySelector('form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Terima kasih! Pesan Anda telah terkirim. Tim kami akan segera menghubungi Anda.');
        this.reset();
    });
</script>

@endsection
