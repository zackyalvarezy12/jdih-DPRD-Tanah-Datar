@extends('layouts.public')
@section('title', $news->title . ' — JDIH DPRD Kabupaten Tanah Datar')
@section('meta_description', Str::limit($news->excerpt ?? strip_tags($news->content), 160))

@section('content')
{{-- Header Section --}}
<div class="bg-slate-50 py-10">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-4">
            <a href="{{ route('public.home') }}" class="hover:text-slate-800 transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('news.index') }}" class="hover:text-slate-800 transition-colors">Berita</a>
            <span>/</span>
            <span class="text-slate-500">{{ Str::limit($news->title, 40) }}</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 leading-tight">{{ $news->title }}</h1>
        
        <div class="flex flex-wrap items-center gap-4 mt-6 text-sm text-slate-500">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $news->created_at->translatedFormat('d F Y') }}
            </span>
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ number_format($news->view_count) }} dilihat
            </span>
            @if($news->category)
            <span class="inline-flex items-center gap-1 px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-medium">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                {{ $news->category->name }}
            </span>
            @endif
        </div>
    </div>
</div>

{{-- Article Content with Sidebar --}}
<div class="max-w-5xl mx-auto px-4 py-10">
    @if($news->thumbnail)
    <div class="mb-8 rounded-3xl overflow-hidden shadow-xl">
        <img src="{{ Storage::url($news->thumbnail) }}"
             class="w-full h-80 md:h-[420px] object-cover"
             alt="{{ $news->title }}">
    </div>
    <div class="bg-gray-50 px-4 py-2 text-xs text-gray-400 text-center">
        DPRD: {{ $news->created_at->translatedFormat('d F Y') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        {{-- Main article --}}
        <div class="md:col-span-2">
            <div class="bg-white border border-gray-100 rounded-2xl p-6 md:p-10 shadow-sm max-w-4xl mx-auto">
        <article class="prose prose-lg max-w-none">
            <div class="text-gray-700 leading-loose text-lg">
                {!! $news->content !!}
            </div>
        </article>
        
        {{-- Share & Actions --}}
        <div class="mt-10 pt-6 border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500">Bagikan:</span>
                <button onclick="copyLink()" class="p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors" title="Salin tautan">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                    </svg>
                </button>
            </div>
            <a href="{{ route('news.index') }}"
               class="inline-flex items-center gap-2 text-sm text-indigo-700 hover:text-indigo-900 font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Berita
            </a>
        </div>
            </div>
        </div>

        {{-- Right sidebar: Related News / Suggestions --}}
        <aside class="md:col-span-1">
            <div class="space-y-6">
                @if($relatedNews->count() > 0)
                <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Saran Berita Lainnya</h3>
                    <div class="space-y-3">
                        @foreach($relatedNews as $related)
                        <a href="{{ route('news.show', $related->slug) }}" class="block overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-md transition-shadow">
                            @if($related->thumbnail)
                                <div class="h-28 overflow-hidden bg-gray-100">
                                    <img src="{{ Storage::url($related->thumbnail) }}" alt="{{ $related->title }}" class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                                </div>
                            @endif
                            <div class="p-3">
                                <h4 class="text-sm font-medium text-gray-900 line-clamp-2">{{ $related->title }}</h4>
                                <p class="text-[11px] text-gray-500 mt-1">{{ $related->created_at->translatedFormat('d F Y') }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Optional: other sidebar blocks (e.g., latest news) --}}
                @if(isset($latestNews) && $latestNews->count() > 0)
                <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Berita Terbaru</h3>
                    <div class="space-y-2">
                        @foreach($latestNews as $item)
                        <a href="{{ route('news.show', $item->slug) }}" class="block text-sm text-gray-700 hover:text-indigo-700">{{ Str::limit($item->title, 60) }}</a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </aside>
    </div>
</div>

{{-- Lightbox for thumbnail --}}
<div id="image-lightbox" class="hidden fixed inset-0 bg-black/95 z-50 flex items-center justify-center p-4 cursor-zoom-out" onclick="this.classList.add('hidden')">
    <img id="lightbox-img" src="" class="max-w-full max-h-full object-contain rounded-lg">
    <button onclick="document.getElementById('image-lightbox').classList.add('hidden')" class="absolute top-4 right-4 w-12 h-12 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition-colors">
        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

@push('scripts')
<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        alert('Tautan berhasil disalin!');
    });
}

// Open lightbox on thumbnail click
document.querySelectorAll('.prose img').forEach(img => {
    img.style.cursor = 'zoom-in';
    img.addEventListener('click', function() {
        document.getElementById('lightbox-img').src = this.src;
        document.getElementById('image-lightbox').classList.remove('hidden');
    });
});
</script>
@endpush
@endsection