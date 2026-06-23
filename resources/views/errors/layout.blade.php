<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="JDIH DPRD Kabupaten Tanah Datar — Halaman error">
    <title>@yield('title', 'JDIH DPRD Kabupaten Tanah Datar')</title>
    <link rel="stylesheet" href="{{ asset('css/jdih-public.css') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">

<div class="min-h-screen">
    <section class="relative overflow-hidden bg-gradient-to-br from-primary-dark via-accent-dark to-accent-mid py-20">
        <div class="absolute inset-0 opacity-10">
            <svg class="jdih-error-gonjong" viewBox="0 0 500 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <polygon points="250,25 450,125 450,475 50,475 50,125" fill="white"/>
                <polygon points="250,25 310,100 310,200 190,200 190,100" fill="white"/>
                <polygon points="100,130 160,85 160,235 100,235" fill="white"/>
                <polygon points="400,130 460,85 460,235 400,235" fill="white"/>
            </svg>
        </div>

        <div class="relative mx-auto max-w-6xl px-4 text-center">
            <div class="mx-auto mb-8 flex h-28 w-28 items-center justify-center rounded-[2rem] border border-white/20 bg-white/10 shadow-2xl shadow-slate-950/10 backdrop-blur-xl">
                @yield('icon')
            </div>

            <div class="space-y-4">
                <p class="text-sm uppercase tracking-[0.35em] text-white/70">Terjadi kesalahan</p>
                <h1 class="text-[clamp(4rem,10vw,7.5rem)] font-black text-white tracking-tight">@yield('status')</h1>
                <h2 class="text-3xl md:text-4xl font-semibold text-white">@yield('heading')</h2>
                <p class="mx-auto max-w-2xl text-slate-200 text-base md:text-lg leading-relaxed">@yield('description')</p>
            </div>

            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                @yield('actions')
            </div>

            <div class="mt-16 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
                <form action="{{ route('search.index') }}" method="GET" class="rounded-[2rem] border border-white/15 bg-white/10 p-6 shadow-2xl shadow-slate-950/10 backdrop-blur-xl">
                    <p class="text-sm font-semibold text-white mb-3">Cari konten JDIH</p>
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input type="text" name="q" placeholder="Cari peraturan, berita, infografis..." class="w-full rounded-2xl border border-white/20 bg-white/90 px-4 py-3 text-slate-900 outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200">
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-yellow-400 px-5 py-3 text-sm font-semibold text-slate-900 transition hover:bg-yellow-300">Cari</button>
                    </div>
                </form>

                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('public.home') }}" class="rounded-3xl border border-white/20 bg-white/10 p-5 text-left text-white transition hover:bg-white/20">
                        <p class="font-semibold text-lg">Beranda</p>
                        <p class="text-sm text-slate-200">Kembali ke halaman utama.</p>
                    </a>
                    <a href="{{ route('documents.index') }}" class="rounded-3xl border border-white/20 bg-white/10 p-5 text-left text-white transition hover:bg-white/20">
                        <p class="font-semibold text-lg">Dokumen</p>
                        <p class="text-sm text-slate-200">Cari peraturan, monografi, artikel, yurisprudensi.</p>
                    </a>
                    <a href="{{ route('news.index') }}" class="rounded-3xl border border-white/20 bg-white/10 p-5 text-left text-white transition hover:bg-white/20">
                        <p class="font-semibold text-lg">Berita</p>
                        <p class="text-sm text-slate-200">Lihat berita terbaru.</p>
                    </a>
                    <a href="{{ route('guest-book.index') }}" class="rounded-3xl border border-white/20 bg-white/10 p-5 text-left text-white transition hover:bg-white/20">
                        <p class="font-semibold text-lg">Buku Tamu</p>
                        <p class="text-sm text-slate-200">Isi buku tamu digital untuk pesan atau saran.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<footer class="bg-white py-8">
    <div class="mx-auto max-w-6xl px-4 text-center text-sm text-slate-500">
        JDIH DPRD Kabupaten Tanah Datar · Batusangkar, Sumatera Barat
    </div>
</footer>

</body>
</html>
