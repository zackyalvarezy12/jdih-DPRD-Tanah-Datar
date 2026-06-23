@extends('layouts.public')

@section('title', 'Tentang JDIH - JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<!-- Hero Section -->
<section class="hero-pattern relative overflow-hidden py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">
            Tentang JDIH DPRD
            <span class="text-primary-600">Tanah Datar</span>
        </h1>
        <p class="text-xl text-slate-600 leading-relaxed">
            Mengenal lebih dalam tentang sistem dokumentasi dan informasi hukum
            yang melayani masyarakat Kabupaten Tanah Datar
        </p>
    </div>
</section>

<!-- About Content -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-20">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6">
                    Apa itu JDIH?
                </h2>
                <p class="text-lg text-slate-600 mb-6 leading-relaxed">
                    Jaringan Dokumentasi dan Informasi Hukum (JDIH) adalah sistem informasi yang
                    menyediakan akses mudah dan cepat terhadap seluruh produk hukum dan peraturan
                    yang dikeluarkan oleh Dewan Perwakilan Rakyat Daerah Kabupaten Tanah Datar.
                </p>
                <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                    Sistem ini dibangun untuk meningkatkan transparansi, akuntabilitas, dan
                    aksesibilitas informasi hukum bagi masyarakat, peneliti, akademisi, dan
                    stakeholder lainnya.
                </p>

                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-primary-600 mb-2">{{ \App\Models\Document::count() }}</div>
                        <div class="text-sm text-slate-600">Dokumen Tersimpan</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-secondary-600 mb-2">{{ \App\Models\PageView::sum('view_count') }}</div>
                        <div class="text-sm text-slate-600">Total Kunjungan</div>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="bg-gradient-to-br from-primary-50 to-secondary-50 rounded-2xl p-8">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-4">Visi JDIH</h3>
                        <p class="text-slate-700 leading-relaxed">
                            "Menjadi pusat informasi hukum terdepan yang memberikan akses
                            mudah, cepat, dan akurat terhadap produk hukum daerah untuk
                            mendukung transparansi dan akuntabilitas pemerintahan."
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission & Goals -->
        <div class="mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 text-center mb-12">
                Misi & Tujuan
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-slate-50 rounded-xl p-6 text-center">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">Transparansi</h3>
                    <p class="text-slate-600">
                        Memastikan semua produk hukum dapat diakses secara terbuka
                        oleh masyarakat tanpa batasan.
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-6 text-center">
                    <div class="w-12 h-12 bg-secondary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-secondary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">Akuntabilitas</h3>
                    <p class="text-slate-600">
                        Meningkatkan akuntabilitas pemerintah melalui dokumentasi
                        yang akurat dan dapat diverifikasi.
                    </p>
                </div>

                <div class="bg-slate-50 rounded-xl p-6 text-center">
                    <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">Inovasi</h3>
                    <p class="text-slate-600">
                        Menggunakan teknologi modern untuk memudahkan akses
                        informasi hukum secara digital.
                    </p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-slate-900 text-center mb-12">
                Tim JDIH
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white border border-slate-200 rounded-xl p-6 text-center shadow-sm">
                    <div class="w-20 h-20 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-1">Ketua DPRD</h3>
                    <p class="text-slate-600 mb-3">Pimpinan Tertinggi</p>
                    <p class="text-sm text-slate-500">
                        Memimpin dan mengkoordinasikan kegiatan JDIH
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6 text-center shadow-sm">
                    <div class="w-20 h-20 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-1">Sekretaris DPRD</h3>
                    <p class="text-slate-600 mb-3">Koordinator Teknis</p>
                    <p class="text-sm text-slate-500">
                        Mengelola operasional dan pengembangan sistem
                    </p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-6 text-center shadow-sm">
                    <div class="w-20 h-20 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900 mb-1">Tim Teknis</h3>
                    <p class="text-slate-600 mb-3">Pengembang Sistem</p>
                    <p class="text-sm text-slate-500">
                        Mengembangkan dan memelihara platform digital JDIH
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="bg-primary-600 rounded-2xl p-8 md:p-12 text-center text-white">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">
                Butuh Informasi Lebih Lanjut?
            </h2>
            <p class="text-lg text-primary-100 mb-8 max-w-2xl mx-auto">
                Kami siap membantu Anda dalam mengakses informasi hukum dan peraturan
                yang dibutuhkan. Jangan ragu untuk menghubungi kami.
            </p>
            <a href="{{ route('guest-book.index') }}"
               class="inline-flex items-center px-8 py-4 bg-white text-primary-600 font-semibold rounded-lg hover:bg-slate-50 transition-colors">
                Isi Buku Tamu
                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </a>
        </div>
    </div>
</section>
@endsection