<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="@yield('meta_description', 'JDIH DPRD Kabupaten Tanah Datar - Sistem Informasi Dokumentasi Hukum')">
    <meta name="keywords" content="@yield('meta_keywords', 'JDIH, DPRD, Tanah Datar, peraturan, hukum, dokumentasi')">
    <title>@yield('title', 'JDIH DPRD Kabupaten Tanah Datar')</title>
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'JDIH DPRD Kabupaten Tanah Datar')">
    <meta property="og:description" content="@yield('meta_description', 'JDIH DPRD Kabupaten Tanah Datar - Sistem Informasi Dokumentasi Hukum')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('image/logo/Kabupaten Tanah Datar-logobase.net.svg') }}">

    <link rel="stylesheet" href="{{ asset('css/jdih-public.css') }}">
    @vite(['resources/css/app.css'])

    <style>
        body {
            margin: 0;
            font-family: Inter, system-ui, sans-serif;
            background-color: #f8fafc;
        }

        .page-header {
            background: linear-gradient(180deg, rgba(15,23,42,0.98), rgba(15,23,42,0.92));
            backdrop-filter: blur(14px);
            width: 100%;
        }

        .nav-link:hover {
            color: #0ea5e9;
        }

        .hero-pattern {
            background-image: radial-gradient(circle at 25% 25%, rgba(14, 165, 233, 0.12) 0%, transparent 48%),
                              radial-gradient(circle at 75% 75%, rgba(56, 189, 248, 0.12) 0%, transparent 48%);
        }

        .js-dropdown:hover .js-dropdown-menu,
        .js-dropdown:focus-within .js-dropdown-menu {
            display: block !important;
        }
    </style>

    @stack('styles')
</head>
<body class="antialiased text-slate-900">
    <header class="page-header text-white fixed top-0 left-0 right-0 z-50 shadow-xl">
        <div class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('public.home') }}" class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center">
                            <img src="{{ asset('image/logo/Kabupaten Tanah Datar-logobase.net.svg') }}" alt="Logo" class="w-8 h-8 object-contain">
                        </div>
                        <div>
                            <p class="text-sm font-semibold leading-tight">JDIH DPRD</p>
                            <p class="text-xs text-slate-200/90 leading-tight">Kabupaten Tanah Datar</p>
                        </div>
                    </a>
                </div>

                <nav class="hidden lg:flex items-center gap-3 text-sm font-medium min-w-0">
                    <a href="{{ route('public.home') }}" class="nav-link rounded-full px-4 py-2 {{ request()->routeIs('public.home') ? 'bg-white/10 text-white' : 'text-slate-100 hover:bg-white/10' }}">Beranda</a>

                    <div class="relative js-dropdown">
                        <button type="button" class="nav-link rounded-full px-4 py-2 text-slate-100 hover:bg-white/10 flex items-center gap-2" data-dropdown-toggle>
                            Tentang
                            <span class="text-xs">▾</span>
                        </button>
                        <div class="js-dropdown-menu hidden absolute left-0 top-full mt-2 min-w-[14rem] rounded-3xl border border-slate-200 bg-white/95 p-3 shadow-2xl shadow-slate-950/20 backdrop-blur-xl">
                            <a href="{{ route('about.dasar-hukum') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Dasar Hukum</a>
                            <a href="{{ route('about.visi-misi') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Visi &amp; Misi</a>
                            <a href="{{ route('about.struktur-organisasi') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Struktur Organisasi</a>
                            <a href="{{ route('about.sejarah') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Sejarah</a>
                        </div>
                    </div>

                    <div class="relative js-dropdown">
                        <button type="button" class="nav-link rounded-full px-4 py-2 text-slate-100 hover:bg-white/10 flex items-center gap-2" data-dropdown-toggle>
                            Informasi
                            <span class="text-xs">▾</span>
                        </button>
                        <div class="js-dropdown-menu hidden absolute left-0 top-full mt-2 min-w-[14rem] rounded-3xl border border-slate-200 bg-white/95 p-3 shadow-2xl shadow-slate-950/20 backdrop-blur-xl">
                            <a href="{{ route('news.index') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Berita</a>
                            <a href="{{ route('infographics.index') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Infografis</a>
                            <a href="{{ route('gallery.index') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Galeri</a>
                            <a href="{{ route('agenda.index') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Agenda AKD</a>
                        </div>
                    </div>

                    <div class="relative js-dropdown">
                        <button type="button" class="nav-link rounded-full px-4 py-2 text-slate-100 hover:bg-white/10 flex items-center gap-2" data-dropdown-toggle>
                            Dokumen
                            <span class="text-xs">▾</span>
                        </button>
                        <div class="js-dropdown-menu hidden absolute left-0 top-full mt-2 min-w-[14rem] rounded-3xl border border-slate-200 bg-white/95 p-3 shadow-2xl shadow-slate-950/20 backdrop-blur-xl">
                            <a href="{{ route('documents.peraturan') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Peraturan</a>
                            <a href="{{ route('documents.monografi') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Monografi Hukum</a>
                            <a href="{{ route('documents.artikel') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Artikel</a>
                            <a href="{{ route('documents.yurisprudensi') }}" class="block rounded-2xl px-4 py-2 text-sm text-slate-900 hover:bg-slate-100">Yurisprudensi</a>
                        </div>
                    </div>

                    <a href="{{ route('guest-book.index') }}" class="nav-link rounded-full px-4 py-2 text-slate-100 hover:bg-white/10">Buku Tamu</a>
                </nav>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('guest-book.index') }}" class="hidden md:inline-flex items-center justify-center rounded-full bg-white text-slate-900 px-5 py-2 text-sm font-semibold shadow-lg shadow-slate-900/10 transition hover:bg-slate-100">
                        Buku Tamu
                    </a>
                    <button type="button" id="mobile-menu-toggle" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white transition hover:bg-white/15 lg:hidden" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
                        <span class="text-xl">☰</span>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden lg:hidden bg-slate-950/95 border-t border-white/10 max-h-[calc(100vh-4.75rem)] overflow-y-auto overscroll-behavior-contain">
            <div class="space-y-1 px-4 py-4">
                <a href="{{ route('public.home') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Beranda</a>
                <button type="button" id="mobile-menu-close" class="block w-full rounded-xl px-4 py-3 text-left text-sm text-slate-100 hover:bg-white/10">Tutup Menu</button>
                <div class="space-y-1">
                    <p class="mt-3 px-4 text-xs uppercase tracking-[0.24em] text-slate-400">Tentang</p>
                    <a href="{{ route('about.dasar-hukum') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Dasar Hukum</a>
                    <a href="{{ route('about.visi-misi') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Visi &amp; Misi</a>
                    <a href="{{ route('about.struktur-organisasi') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Struktur Organisasi</a>
                    <a href="{{ route('about.sejarah') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Sejarah</a>
                </div>
                <div class="space-y-1">
                    <p class="mt-3 px-4 text-xs uppercase tracking-[0.24em] text-slate-400">Informasi</p>
                    <a href="{{ route('news.index') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Berita</a>
                    <a href="{{ route('infographics.index') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Infografis</a>
                    <a href="{{ route('gallery.index') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Galeri</a>
                    <a href="{{ route('agenda.index') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Agenda AKD</a>
                </div>
                <div class="space-y-1">
                    <p class="mt-3 px-4 text-xs uppercase tracking-[0.24em] text-slate-400">Dokumen</p>
                    <a href="{{ route('documents.peraturan') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Peraturan</a>
                    <a href="{{ route('documents.monografi') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Monografi Hukum</a>
                    <a href="{{ route('documents.artikel') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Artikel</a>
                    <a href="{{ route('documents.yurisprudensi') }}" class="block rounded-xl px-4 py-3 text-sm text-slate-100 hover:bg-white/10">Yurisprudensi</a>
                </div>
                <a href="{{ route('guest-book.index') }}" class="block rounded-xl bg-white px-4 py-3 text-sm font-semibold text-slate-900 text-center">Buku Tamu</a>
            </div>
        </div>
    </header>

    <main class="min-h-[calc(100vh-130px)] pt-28 lg:pt-24">
        @yield('content')
    </main>

    @include('layouts.partials.public.footer')

    @stack('scripts')
    <script>
        document.querySelectorAll('[data-dropdown-toggle]').forEach((button) => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                const menu = button.parentElement.querySelector('.js-dropdown-menu');
                document.querySelectorAll('.js-dropdown-menu').forEach((item) => {
                    if (item !== menu) item.classList.add('hidden');
                });
                menu.classList.toggle('hidden');
            });
        });

        document.addEventListener('click', (event) => {
            if (!event.target.closest('.js-dropdown')) {
                document.querySelectorAll('.js-dropdown-menu').forEach((menu) => menu.classList.add('hidden'));
            }
        });

        const mobileMenu = document.getElementById('mobile-menu');
        const mobileToggle = document.getElementById('mobile-menu-toggle');
        const mobileClose = document.getElementById('mobile-menu-close');

        function setMobileMenu(open) {
            mobileMenu.classList.toggle('hidden', !open);
            mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        mobileToggle.addEventListener('click', () => setMobileMenu(mobileMenu.classList.contains('hidden')));
        mobileClose.addEventListener('click', () => setMobileMenu(false));
    </script>
</body>
</html>
