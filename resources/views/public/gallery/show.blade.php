@extends('layouts.public')
@section('title', $gallery->title . ' — JDIH DPRD Kabupaten Tanah Datar')
@section('meta_description', Str::limit($gallery->description ?? $gallery->title, 160))

@section('content')
{{-- Header Section --}}
<div class="bg-slate-50 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-4">
            <a href="{{ route('public.home') }}" class="hover:text-slate-800 transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('gallery.index') }}" class="hover:text-slate-800 transition-colors">Galeri</a>
            <span>/</span>
            <span class="text-slate-500">{{ $gallery->title }}</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-3">{{ $gallery->title }}</h1>
        @if($gallery->description)
        <p class="text-slate-600 text-lg max-w-2xl leading-relaxed">{{ $gallery->description }}</p>
        @endif
        <div class="flex items-center gap-4 mt-6 text-sm text-slate-500">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $gallery->items->count() }} {{ ucfirst($gallery->type ?? 'foto') }}
            </span>
            @if($gallery->created_at)
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $gallery->created_at->translatedFormat('d F Y') }}
            </span>
            @endif
        </div>
    </div>
</div>

{{-- Gallery Content --}}
<div class="max-w-7xl mx-auto px-4 py-10">
    {{-- Filter Info --}}
    <div class="flex items-center justify-between mb-6">
        <p class="text-gray-500 text-sm">{{ $gallery->type === 'video' ? 'Klik pada video untuk memutar.' : 'Klik pada foto untuk melihat ukuran penuh.' }}</p>
    </div>

    {{-- Photo Grid --}}
    <div id="gallery-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($gallery->items as $index => $item)
        @php
            $aspectRatio = $item->width && $item->height ? $item->width / $item->height : 1;
            $isLandscape = $aspectRatio > 1.2;
            $isPortrait = $aspectRatio < 0.8;
        @endphp

        @if($gallery->type === 'video')
        <div class="gallery-video-item group relative rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer {{ $isLandscape ? 'md:col-span-2' : '' }}"
             data-video-url="{{ $item->youtube_embed_url }}"
             data-caption="{{ $item->caption ?? '' }}"
             data-index="{{ $index }}"
             data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
            <div class="aspect-video overflow-hidden bg-slate-900">
                @if($item->youtube_thumbnail)
                <img src="{{ $item->youtube_thumbnail }}"
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                     alt="{{ $item->caption ?? $gallery->title }}">
                @else
                <div class="flex items-center justify-center h-full text-white text-sm">Video YouTube</div>
                @endif
            </div>
            <div class="absolute inset-0 bg-black/25 flex items-center justify-center">
                <div class="rounded-full bg-white/90 p-3 shadow-lg">
                    <svg class="w-7 h-7 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-5.197-3.033A1 1 0 008 8.955v6.09a1 1 0 001.555.832l5.197-3.033a1 1 0 000-1.664z"/>
                    </svg>
                </div>
            </div>
            <div class="p-4">
                <p class="font-semibold text-slate-900 line-clamp-2">{{ $item->caption ?: 'Video YouTube' }}</p>
            </div>
        </div>
        @else
        <div class="gallery-item group relative rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer {{ $isLandscape ? 'md:col-span-2' : '' }}"
             data-src="{{ Storage::url($item->file_path) }}"
             data-caption="{{ $item->caption ?? '' }}"
             data-index="{{ $index }}"
             data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
            <div class="aspect-square overflow-hidden">
                <img src="{{ Storage::url($item->file_path) }}"
                     class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500"
                     alt="{{ $item->caption ?? $gallery->title }}">
            </div>
            {{-- Overlay on hover --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                @if($item->caption)
                <p class="text-white text-sm p-4 font-medium truncate">{{ $item->caption }}</p>
                @endif
            </div>
            {{-- Zoom icon --}}
            <div class="absolute top-3 right-3 w-8 h-8 bg-white/90 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 shadow-lg">
                <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                </svg>
            </div>
        </div>
        @endif
        @empty
        <div class="col-span-full text-center py-20">
            <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <p class="text-gray-400 text-lg">Belum ada foto dalam galeri ini</p>
            <a href="{{ route('gallery.index') }}" class="inline-block mt-4 text-indigo-700 hover:text-indigo-900 font-medium">← Kembali ke Galeri</a>
        </div>
        @endforelse
    </div>
</div>

{{-- Lightbox --}}
<div id="lightbox" class="hidden fixed inset-0 z-50 bg-black/90 backdrop-blur-sm px-4 py-6 sm:px-6 sm:py-8" onclick="closeLightbox(event)">
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative mx-auto flex h-full max-w-6xl flex-col items-center justify-center overflow-hidden rounded-[2rem] bg-slate-950/90 shadow-2xl">
        <button type="button" onclick="event.stopPropagation(); closeLightbox()" aria-label="Tutup galeri" class="absolute right-4 top-4 z-20 inline-flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        @if($gallery->items->count() > 1)
        <button id="lightbox-prev" type="button" onclick="event.stopPropagation(); prevImage()" class="absolute left-4 top-1/2 z-20 inline-flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 lightbox-nav">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <button id="lightbox-next" type="button" onclick="event.stopPropagation(); nextImage()" class="absolute right-4 top-1/2 z-20 inline-flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 lightbox-nav">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        @endif

        <div onclick="event.stopPropagation()" class="relative z-10 flex w-full max-w-[90vw] max-h-[85vh] flex-col items-center justify-center px-4 py-6 sm:px-6">
            <img id="lightbox-img" src="" class="max-h-[68vh] w-auto max-w-full rounded-[1.5rem] object-contain shadow-2xl" alt="">
            <div class="mt-5 w-full max-w-3xl rounded-3xl bg-slate-100/10 p-4 text-center text-sm text-slate-100 shadow-xl backdrop-blur-sm">
                <p id="lightbox-caption" class="min-h-[1.5rem] leading-relaxed"></p>
                @if($gallery->items->count() > 1)
                <p id="lightbox-counter" class="mt-2 text-xs text-slate-300"></p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Video Modal --}}
<div id="video-modal" class="hidden fixed inset-0 z-50 bg-black/90 backdrop-blur-sm px-4 py-6 sm:px-6 sm:py-8" onclick="closeVideoModal(event)">
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative mx-auto flex h-full max-w-6xl flex-col items-center justify-center overflow-hidden rounded-[2rem] bg-slate-950/90 shadow-2xl">
        <button type="button" onclick="event.stopPropagation(); closeVideoModal()" aria-label="Tutup video" class="absolute right-4 top-4 z-20 inline-flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <div onclick="event.stopPropagation()" class="relative z-10 mx-auto w-full max-w-[90vw] max-h-[85vh] rounded-[1.5rem] overflow-hidden bg-black">
            <iframe id="video-iframe" class="h-[60vh] w-full" src="" title="Galeri Video" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentIndex = 0;
const totalImages = {{ $gallery->items->count() }};
const images = @json($gallery->items->map(fn($i) => Storage::url($i->file_path)));
const captions = @json($gallery->items->map(fn($i) => $i->caption ?? ''));

function openLightbox(index) {
    currentIndex = index;
    document.getElementById('lightbox-img').src = images[index];
    document.getElementById('lightbox-caption').textContent = captions[index] || '';

    const counterEl = document.getElementById('lightbox-counter');
    if (counterEl) {
        counterEl.textContent = (index + 1) + ' / ' + totalImages;
    }

    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeLightbox(event) {
    if (event && event.target !== event.currentTarget) return;
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = '';
}

function prevImage() {
    currentIndex = (currentIndex - 1 + totalImages) % totalImages;
    updateLightboxImage();
}

function nextImage() {
    currentIndex = (currentIndex + 1) % totalImages;
    updateLightboxImage();
}

function updateLightboxImage() {
    document.getElementById('lightbox-img').src = images[currentIndex];
    document.getElementById('lightbox-caption').textContent = captions[currentIndex] || '';

    const counterEl = document.getElementById('lightbox-counter');
    if (counterEl) {
        counterEl.textContent = (currentIndex + 1) + ' / ' + totalImages;
    }
}

function bindGalleryItems() {
    document.querySelectorAll('.gallery-item').forEach((item) => {
        item.addEventListener('click', () => {
            openLightbox(Number(item.dataset.index));
        });
    });
}

function bindVideoItems() {
    document.querySelectorAll('.gallery-video-item').forEach((item) => {
        item.addEventListener('click', () => {
            const url = item.dataset.videoUrl;
            if (!url) return;
            openVideoModal(url);
        });
    });
}

function openVideoModal(url) {
    const iframe = document.getElementById('video-iframe');
    iframe.src = url + (url.includes('?') ? '&' : '?') + 'autoplay=1';
    document.getElementById('video-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeVideoModal(event) {
    if (event && event.target !== event.currentTarget) return;
    const iframe = document.getElementById('video-iframe');
    iframe.src = '';
    document.getElementById('video-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (!document.getElementById('lightbox').classList.contains('hidden')) {
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowLeft') prevImage();
        if (e.key === 'ArrowRight') nextImage();
    }
});

function initLightboxControls() {
    if (totalImages <= 1) {
        document.querySelectorAll('.lightbox-nav').forEach((btn) => {
            btn.classList.add('hidden');
        });
        const counter = document.getElementById('lightbox-counter');
        if (counter) {
            counter.classList.add('hidden');
        }
    }
}

window.addEventListener('DOMContentLoaded', () => {
    bindGalleryItems();
    bindVideoItems();
    initLightboxControls();
});
</script>
@endpush
@endsection