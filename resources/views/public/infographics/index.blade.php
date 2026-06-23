@extends('layouts.public')
@section('title', 'Infografis — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<div class="bg-slate-50 border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-3">Infografis</h1>
        <p class="text-slate-600 text-lg max-w-2xl">Kumpulan visualisasi data dan informasi hukum DPRD Kabupaten Tanah Datar dalam format yang lebih mudah dipahami.</p>

        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total Infografis</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $infographics->total() }}</p>
            </div>
            <div class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total Tampilan</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $infographics->sum('view_count') }}</p>
            </div>
            <div class="rounded-3xl bg-white border border-slate-200 p-5 shadow-sm">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Rata-rata Views</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $infographics->avg('view_count') ? round($infographics->avg('view_count'), 1) : 0 }}</p>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">
    @if($infographics->count())
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @foreach($infographics as $infographic)
        <a href="{{ route('infographics.show', $infographic->slug) }}" class="group block overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
            <div class="h-56 overflow-hidden bg-slate-100">
                <img src="{{ Storage::url($infographic->image_path) }}" alt="{{ $infographic->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            </div>
            <div class="p-5">
                <h2 class="text-xl font-semibold text-slate-900">{{ $infographic->title }}</h2>
                <p class="mt-3 text-sm text-slate-500 line-clamp-3">{{ strip_tags($infographic->description) ?: 'Deskripsi singkat tidak tersedia.' }}</p>
                <div class="mt-5 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                    <span>{{ $infographic->created_at->translatedFormat('d F Y') }}</span>
                    <span>{{ $infographic->view_count ?? 0 }} view{{ $infographic->view_count == 1 ? '' : 's' }}</span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @else
    <div class="rounded-3xl border border-dashed border-slate-300 bg-white/80 p-16 text-center text-slate-500">
        <p class="text-xl font-semibold text-slate-900">Belum ada infografis untuk ditampilkan.</p>
        <p class="mt-3">Silakan tambahkan infografis baru melalui dashboard admin.</p>
    </div>
    @endif

    @if($infographics->hasPages())
    <div class="mt-8">{{ $infographics->links() }}</div>
    @endif
</div>

<div class="max-w-7xl mx-auto px-4 pb-16">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Statistik Infografis</h3>
                </div>
            </div>
            <p class="text-sm text-slate-600">Lihat ringkasan jumlah serta tampilan infografis yang tersedia di portal ini.</p>
        </div>

        <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-1.343 3-3S13.657 2 12 2 9 3.343 9 5s1.343 3 3 3zm0 2c-2.5 0-7.5 1.25-7.5 3.75V18h15v-4.25c0-2.5-5-3.75-7.5-3.75z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Tentang Infografis</h3>
                </div>
            </div>
            <p class="text-sm text-slate-600">Infografis membantu menyajikan informasi DPRD dalam format visual yang lebih mudah dipahami oleh publik.</p>
        </div>

        <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-2xl bg-sky-100 flex items-center justify-center text-sky-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Cara Menggunakan</h3>
                </div>
            </div>
            <ul class="space-y-3 text-sm text-slate-600">
                <li>• Klik kartunya untuk melihat infografis lengkap.</li>
                <li>• Gunakan deskripsi untuk memahami konteks data.</li>
                <li>• Bagikan link infografis jika ingin menyebarkan informasi.</li>
            </ul>
        </div>
    </div>
</div>
@endsection