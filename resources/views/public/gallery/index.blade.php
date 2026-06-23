@extends('layouts.public')
@section('title', 'Galeri — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<div class="bg-slate-100 py-14">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid gap-8 lg:grid-cols-[1.6fr_0.9fr] items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.32em] text-slate-500">Galeri Publik</p>
                <h1 class="mt-3 text-4xl md:text-5xl font-bold text-slate-900 tracking-tight">Dokumentasi Kegiatan DPRD</h1>
                <p class="mt-4 text-base text-slate-600 max-w-3xl">Lihat dokumentasi terbaru DPRD Kabupaten Tanah Datar dalam tampilan galeri yang lebih rapi dan mudah dinavigasi.</p>
            </div>
            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-900/5">
                <h2 class="text-lg font-semibold text-slate-900">Akses Cepat</h2>
                <p class="mt-2 text-sm text-slate-500">Temukan foto kegiatan, berita, dan tombol buku tamu dengan cepat.</p>
                <div class="mt-5 grid gap-3">
                    <a href="{{ route('guest-book.index') }}" class="block rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Isi Buku Tamu</a>
                    <a href="{{ route('news.index') }}" class="block rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-50">Berita Terbaru</a>
                    <a href="{{ route('documents.index') }}" class="block rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-50">Semua Dokumen</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div id="gallery-stats" class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Jumlah Galeri</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $galleries->total() }}</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Total Item</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $galleries->sum('items_count') }}</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Tipe Utama</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $galleries->first()?->type ? ucfirst($galleries->first()->type) : 'Foto' }}</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Update Terakhir</p>
            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ optional($galleries->first())->created_at?->translatedFormat('d M Y') ?? '-' }}</p>
        </div>
    </div>

    <div id="gallery-list-section" class="grid gap-10 xl:grid-cols-[2.2fr_0.8fr]">
        <section>
            <div class="mb-6 flex flex-col gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Daftar Galeri</h2>
                    <p class="text-sm text-slate-500">Pilih galeri untuk melihat koleksi {{ $type === 'video' ? 'video' : 'foto' }} DPRD.</p>
                </div>
                <div class="inline-flex overflow-hidden rounded-full border border-slate-200 bg-slate-100">
                    <a href="{{ route('gallery.index', ['type' => 'foto']) }}"
                       class="gallery-type-toggle px-4 py-2 text-sm font-semibold transition {{ $type !== 'video' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:bg-slate-200' }}"
                       data-type="foto">
                        Foto
                    </a>
                    <a href="{{ route('gallery.index', ['type' => 'video']) }}"
                       class="gallery-type-toggle px-4 py-2 text-sm font-semibold transition {{ $type === 'video' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:bg-slate-200' }}"
                       data-type="video">
                        Video
                    </a>
                </div>
            </div>

            <div id="gallery-grid" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($galleries as $gallery)
                <a href="{{ route('gallery.show', $gallery->slug) }}" class="group block overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="relative overflow-hidden bg-slate-100">
                        @php
                            $galleryCover = $gallery->cover_url;
                        @endphp
                        @if($galleryCover)
                        <img src="{{ $galleryCover }}" alt="{{ $gallery->title }}" class="h-64 w-full object-cover transition duration-500 group-hover:scale-105" />
                        @else
                        <div class="flex h-64 items-center justify-center text-slate-400">
                            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        @endif
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 to-transparent px-4 py-4 text-white">
                            <p class="text-[11px] uppercase tracking-[0.25em] text-slate-200">{{ ucfirst($gallery->type) }}</p>
                            <h3 class="mt-2 text-lg font-semibold">{{ $gallery->title }}</h3>
                        </div>
                    </div>
                    <div class="space-y-3 p-5">
                        <p class="text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit($gallery->description ?: 'Lihat foto galeri', 100) }}</p>
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $gallery->created_at->translatedFormat('d F Y') }}</span>
                            <span class="font-semibold text-primary-600">Lihat →</span>
                        </div>
                    </div>
                </a>
                @empty
                <div class="col-span-1 text-center py-16 text-slate-400">Belum ada galeri tersedia.</div>
                @endforelse
            </div>

            @if($galleries->hasPages())
            <div class="mt-8">{{ $galleries->links() }}</div>
            @endif
        </section>

        <aside class="space-y-6">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Foto Terbaru</h2>
                <p class="mt-2 text-sm text-slate-500">Galeri paling baru yang baru saja diunggah.</p>
                <div class="mt-5 space-y-3">
                    @foreach($recentGalleries as $recent)
                    <a href="{{ route('gallery.show', $recent->slug) }}" class="group block rounded-[1.5rem] border border-slate-200 p-4 transition hover:border-indigo-200 hover:bg-slate-50">
                        <div class="flex items-center gap-3">
                            @if($recent->cover_url)
                            <img src="{{ $recent->cover_url }}" alt="{{ $recent->title }}" class="h-16 w-16 rounded-3xl object-cover" />
                            @else
                            <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-slate-100 text-slate-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 truncate">{{ \Illuminate\Support\Str::limit($recent->title, 45) }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $recent->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-slate-50 p-6 text-slate-600 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Info Singkat</h2>
                <p class="mt-3 text-sm leading-relaxed">Klik galeri untuk melihat dokumentasi lengkap kegiatan DPRD. Halaman ini menampilkan album foto resmi yang bisa Anda telusuri.</p>
            </div>

            <div class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Butuh Bantuan?</h2>
                <p class="mt-2 text-sm text-slate-500">Jika Anda ingin informasi tambahan atau foto tertentu, silakan isi buku tamu.</p>
                <a href="{{ route('guest-book.index') }}" class="mt-5 inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">Isi Buku Tamu</a>
            </div>
        </aside>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const gallerySection = document.getElementById('gallery-list-section');
    const galleryStats = document.getElementById('gallery-stats');
    const typeLinks = document.querySelectorAll('.gallery-type-toggle');

    if (!gallerySection || !galleryStats || !typeLinks.length) {
        return;
    }

    async function loadGalleryType(url) {
        try {
            const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) {
                window.location.href = url;
                return;
            }

            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newStats = doc.getElementById('gallery-stats');
            const newList = doc.getElementById('gallery-list-section');

            if (newStats && newList) {
                galleryStats.innerHTML = newStats.innerHTML;
                gallerySection.innerHTML = newList.innerHTML;
                window.history.pushState({}, '', url);
                bindTypeLinks();
            } else {
                window.location.href = url;
            }
        } catch (error) {
            console.error('Gallery load failed', error);
            window.location.href = url;
        }
    }

    function bindTypeLinks() {
        document.querySelectorAll('.gallery-type-toggle').forEach((link) => {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                loadGalleryType(this.href);
            });
        });
    }

    window.addEventListener('popstate', () => {
        loadGalleryType(window.location.href);
    });

    bindTypeLinks();
})();
</script>
@endpush
@endsection