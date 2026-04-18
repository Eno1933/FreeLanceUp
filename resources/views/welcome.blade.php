<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FreelanceUp - Temukan Talenta atau Proyek Impian Anda</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Animasi untuk mobile menu */
        .mobile-menu-enter {
            opacity: 0;
            transform: translateY(-10px);
        }
        .mobile-menu-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: all 0.2s ease-out;
        }
    </style>
</head>
<body class="antialiased bg-[#F9FAFB] text-[#1F2937] overflow-x-hidden">

    {{-- Navigasi (Glassmorphism) --}}
    <header class="fixed w-full top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                {{-- Logo dengan Gambar --}}
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="FreelanceUp Logo" class="h-8 md:h-10 w-auto">
                    </a>
                </div>

                {{-- Menu Desktop --}}
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Fitur</a>
                    <a href="#how-it-works" class="text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Cara Kerja</a>
                    <a href="#" class="text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Cari Proyek</a>
                    <a href="#" class="text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Cari Talenta</a>
                </div>

                {{-- Tombol Auth (Desktop) --}}
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-sm font-bold text-[#214392] hover:text-[#1a346e] transition-colors px-4 py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="text-sm font-bold text-white px-5 py-2.5 rounded-xl shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200" style="background-color: #214392;">Daftar Gratis</a>
                </div>

                {{-- Mobile Menu Button (Hamburger) --}}
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-button" class="text-gray-600 hover:text-[#214392] focus:outline-none p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path id="menu-icon-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path id="menu-icon-close" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu (Hidden by default) --}}
            <div id="mobile-menu" class="md:hidden hidden pb-4 px-2">
                <div class="flex flex-col space-y-3 pt-2 border-t border-gray-100">
                    <a href="#features" class="py-2 text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Fitur</a>
                    <a href="#how-it-works" class="py-2 text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Cara Kerja</a>
                    <a href="#" class="py-2 text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Cari Proyek</a>
                    <a href="#" class="py-2 text-sm font-semibold text-gray-600 hover:text-[#214392] transition-colors">Cari Talenta</a>
                    <div class="flex flex-col space-y-3 pt-3">
                        <a href="{{ route('login') }}" class="py-2 text-center text-sm font-bold text-[#214392] hover:text-[#1a346e] transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="py-2 text-center text-sm font-bold text-white rounded-xl shadow-md" style="background-color: #214392;">Daftar Gratis</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    {{-- Script Toggle Mobile Menu --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            const openIcon = document.getElementById('menu-icon-open');
            const closeIcon = document.getElementById('menu-icon-close');

            if (menuButton) {
                menuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                    openIcon.classList.toggle('hidden');
                    closeIcon.classList.toggle('hidden');
                    
                    // Animasi opsional
                    if (!mobileMenu.classList.contains('hidden')) {
                        mobileMenu.classList.add('mobile-menu-enter-active');
                    }
                });
            }

            // Tutup menu saat link diklik (opsional)
            const mobileLinks = mobileMenu.querySelectorAll('a');
            mobileLinks.forEach(link => {
                link.addEventListener('click', function() {
                    mobileMenu.classList.add('hidden');
                    openIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                });
            });
        });
    </script>

    <main class="pt-20">
        {{-- Hero Section Modern --}}
        <section class="relative overflow-hidden pt-16 pb-24 lg:pt-32 lg:pb-40">
            {{-- Background Blur Blobs (Modern Trend) --}}
            <div class="absolute top-0 left-1/2 w-full -translate-x-1/2 h-full overflow-hidden -z-10 pointer-events-none">
                <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-[#214392]/10 blur-[120px]"></div>
                <div class="absolute top-[20%] -right-[10%] w-[40%] h-[40%] rounded-full bg-[#F59E0B]/10 blur-[100px]"></div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                {{-- Badge --}}
                <div class="inline-flex items-center rounded-full px-4 py-1.5 text-sm font-semibold text-[#214392] bg-[#214392]/10 border border-[#214392]/20 mb-8 animate-fade-in-up">
                    <span class="flex w-2 h-2 rounded-full bg-[#214392] mr-2 animate-pulse"></span>
                    Platform Freelance Berkembang Pesat di 2026
                </div>

                {{-- Headline --}}
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight text-[#1F2937] leading-[1.1] mb-8">
                    Bangun Tim Hebat,<br class="hidden md:block">
                    Mulai <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#214392] to-[#3b66d4]">Proyek Impian</span> Anda.
                </h1>

                <p class="mt-4 text-lg md:text-xl text-gray-600 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Hubungkan bisnis Anda dengan talenta profesional terbaik. Atau temukan pekerjaan lepas yang sesuai dengan keahlian Anda, semuanya dalam satu platform yang aman.
                </p>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-12">
                    <a href="{{ route('register') }}?role=client" class="w-full sm:w-auto px-8 py-4 rounded-xl text-white font-bold text-lg shadow-[0_8px_30px_rgb(33,67,146,0.3)] hover:shadow-[0_8px_30px_rgb(33,67,146,0.5)] transform hover:-translate-y-1 transition-all duration-300" style="background-color: #214392;">
                        Saya Cari Freelancer
                    </a>
                    <a href="{{ route('register') }}?role=freelancer" class="w-full sm:w-auto px-8 py-4 rounded-xl font-bold text-lg bg-white text-[#1F2937] border-2 border-gray-200 hover:border-[#214392] hover:text-[#214392] shadow-sm hover:shadow-md transform hover:-translate-y-1 transition-all duration-300">
                        Saya Ingin Bekerja
                    </a>
                </div>

                {{-- Social Proof Mini --}}
                <div class="flex items-center justify-center space-x-4 text-sm font-medium text-gray-500">
                    <div class="flex -space-x-2">
                        <img class="w-8 h-8 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=1" alt="User">
                        <img class="w-8 h-8 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=2" alt="User">
                        <img class="w-8 h-8 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=3" alt="User">
                        <img class="w-8 h-8 rounded-full border-2 border-white object-cover" src="https://i.pravatar.cc/100?img=4" alt="User">
                    </div>
                    <p>Bergabung dengan <span class="text-[#1F2937] font-bold">10,000+</span> profesional</p>
                </div>
            </div>
        </section>

        {{-- Trusted By / Klien Section (Meningkatkan Profesionalisme) --}}
        <section class="py-10 border-y border-gray-100 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <p class="text-center text-sm font-semibold text-gray-400 uppercase tracking-wider mb-6">Dipercaya oleh tim inovatif di</p>
                <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                    {{-- Placeholder untuk logo perusahaan. Ganti dengan logo SVG/PNG yang nyata --}}
                    <div class="text-xl font-black font-serif">TechCorp</div>
                    <div class="text-xl font-black font-sans tracking-widest">STUDIO.</div>
                    <div class="text-xl font-bold italic">GlobalMedia</div>
                    <div class="text-xl font-black tracking-tighter">NexGen</div>
                    <div class="text-xl font-bold">FinTrust</div>
                </div>
            </div>
        </section>

        {{-- Features Section --}}
        <section id="features" class="py-24 bg-[#F9FAFB]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-[#214392] font-semibold tracking-wide uppercase text-sm mb-3">Keunggulan Platform</h2>
                    <h3 class="text-3xl md:text-4xl font-extrabold text-[#1F2937]">Dibangun untuk Keamanan dan Kecepatan</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
                    {{-- Fitur 1 --}}
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-[#214392]/20 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 bg-gradient-to-br from-[#214392]/10 to-[#214392]/5 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-[#214392]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-[#1F2937] mb-3">Sistem Escrow Aman</h4>
                        <p class="text-gray-500 leading-relaxed">Dana ditahan dengan aman dan hanya dilepaskan ketika pekerjaan telah disetujui 100% oleh klien.</p>
                    </div>

                    {{-- Fitur 2 --}}
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-[#F59E0B]/20 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 bg-gradient-to-br from-[#F59E0B]/10 to-[#F59E0B]/5 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-[#F59E0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-[#1F2937] mb-3">Kolaborasi Seamless</h4>
                        <p class="text-gray-500 leading-relaxed">Chat real-time, berbagi file, dan meeting langsung dalam platform tanpa perlu aplikasi pihak ketiga.</p>
                    </div>

                    {{-- Fitur 3 --}}
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-[#214392]/20 transition-all duration-300 group">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 bg-gradient-to-br from-[#214392]/10 to-[#214392]/5 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-[#214392]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-[#1F2937] mb-3">Pencocokan Cerdas</h4>
                        <p class="text-gray-500 leading-relaxed">Algoritma kami mencocokkan proyek Anda dengan freelancer yang memiliki keahlian paling relevan secara instan.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- How It Works (Modern Steps) --}}
        <section id="how-it-works" class="py-24 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h3 class="text-3xl md:text-4xl font-extrabold text-[#1F2937]">Cara Kerja Terstruktur</h3>
                </div>

                <div class="relative">
                    {{-- Garis Penghubung (Desktop saja) --}}
                    <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-gradient-to-r from-gray-100 via-[#214392]/20 to-gray-100 -z-10 -translate-y-1/2"></div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                        {{-- Step 1 --}}
                        <div class="relative text-center">
                            <div class="w-20 h-20 mx-auto bg-white rounded-full flex items-center justify-center border-4 border-[#F9FAFB] shadow-lg mb-6">
                                <span class="w-14 h-14 rounded-full bg-[#214392] flex items-center justify-center text-white text-2xl font-bold">1</span>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Buat Profil</h4>
                            <p class="text-gray-500 px-4">Daftar dalam 2 menit. Jelaskan keahlian Anda atau deskripsikan proyek yang Anda butuhkan.</p>
                        </div>
                        {{-- Step 2 --}}
                        <div class="relative text-center">
                            <div class="w-20 h-20 mx-auto bg-white rounded-full flex items-center justify-center border-4 border-[#F9FAFB] shadow-lg mb-6">
                                <span class="w-14 h-14 rounded-full bg-[#214392] flex items-center justify-center text-white text-2xl font-bold">2</span>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Temukan Pasangan</h4>
                            <p class="text-gray-500 px-4">Terima tawaran dari freelancer berkualitas atau temukan proyek yang cocok dengan keahlian Anda.</p>
                        </div>
                        {{-- Step 3 --}}
                        <div class="relative text-center">
                            <div class="w-20 h-20 mx-auto bg-white rounded-full flex items-center justify-center border-4 border-[#F9FAFB] shadow-lg mb-6">
                                <span class="w-14 h-14 rounded-full bg-[#214392] flex items-center justify-center text-white text-2xl font-bold">3</span>
                            </div>
                            <h4 class="text-xl font-bold mb-2">Mulai Bekerja</h4>
                            <p class="text-gray-500 px-4">Berkolaborasi via workspace kami. Pembayaran dilepaskan hanya setelah pekerjaan selesai.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Call To Action Section (High Conversion) --}}
        <section class="py-20 relative overflow-hidden">
            {{-- Solid Blue Background with subtle pattern --}}
            <div class="absolute inset-0 bg-[#214392] -z-20"></div>
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9InJnYmEoMjU1LDI1NSwyNTUsMC4wNSkiLz48L3N2Zz4=')] opacity-50 -z-10"></div>
            
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6">Siap Meningkatkan Karier Anda?</h2>
                <p class="text-xl text-blue-100 mb-10 max-w-2xl mx-auto font-light">Bergabunglah dengan ribuan freelancer dan klien yang telah sukses berkolaborasi di FreeLanceUp.</p>
                
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-4 rounded-xl font-bold text-[#1F2937] text-lg shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300" style="background-color: #F59E0B;">
                        Daftar Sekarang — Gratis!
                    </a>
                </div>
                <p class="mt-6 text-sm text-blue-200">Tidak perlu kartu kredit. Setup dalam 2 menit.</p>
            </div>
        </section>
    </main>

    {{-- Footer Modern & Bersih --}}
    <footer class="bg-white border-t border-gray-200 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 lg:gap-8 mb-12">
                <div class="lg:col-span-2">
                    <a href="{{ url('/') }}" class="inline-block mb-6">
                        <img src="{{ asset('images/logo.png') }}" alt="FreelanceUp Logo" class="h-8 w-auto">
                    </a>
                    <p class="text-gray-500 text-sm leading-relaxed max-w-xs mb-6">Platform freelance terkemuka yang menghubungkan profesional berbakat dengan proyek luar biasa di seluruh dunia.</p>
                    {{-- Social Icons --}}
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#214392] hover:text-white transition-colors duration-300">
                            <span class="sr-only">Twitter</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-[#214392] hover:text-white transition-colors duration-300">
                            <span class="sr-only">LinkedIn</span>
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-[#1F2937] mb-5 tracking-wide">Produk</h4>
                    <ul class="space-y-3 text-sm text-gray-500">
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Cari Pekerjaan</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Cari Talenta</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Enterprise</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Harga & Biaya</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-[#1F2937] mb-5 tracking-wide">Perusahaan</h4>
                    <ul class="space-y-3 text-sm text-gray-500">
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Karir</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-[#1F2937] mb-5 tracking-wide">Legal</h4>
                    <ul class="space-y-3 text-sm text-gray-500">
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-[#214392] transition-colors">Keamanan</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-100 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} FreelanceUp. All rights reserved.</p>
                <div class="mt-4 md:mt-0 space-x-4">
                    <span>Dibuat dengan ❤️ di Indonesia</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>