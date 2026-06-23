@extends('layouts.admin')
@section('title', 'Edit Galeri')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.galeri.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-xl font-medium text-gray-900">Edit Album Galeri</h1>
    </div>
    <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.galleries._form')

        {{-- Foto existing --}}
        @if($galeri->items->count())
        <div class="bg-white border border-gray-100 rounded-xl p-6 mt-5">
            <h2 class="text-sm font-medium text-gray-900 mb-4">Konten Saat Ini ({{ $galeri->items->count() }})</h2>
            <div class="grid grid-cols-4 gap-3">
                @foreach($galeri->items as $item)
                    @if($galeri->type === 'video')
                    <a href="{{ $item->url }}" target="_blank" class="group block overflow-hidden rounded-xl border border-gray-200 bg-slate-50 p-3 text-center text-sm text-slate-700 hover:border-blue-300 transition">
                        <div class="relative overflow-hidden rounded-xl bg-black/5">
                            @if($item->youtube_thumbnail)
                            <img src="{{ $item->youtube_thumbnail }}" class="w-full aspect-video object-cover" alt="Video thumbnail">
                            @else
                            <div class="h-32 flex items-center justify-center text-gray-400">Tidak ada thumbnail</div>
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-black/60 text-white">
                                    ▶
                                </span>
                            </div>
                        </div>
                        <p class="mt-2 line-clamp-2">{{ $item->caption ?: $item->file_path }}</p>
                    </a>
                    @else
                    <div class="relative group">
                        <img src="{{ $item->url }}"
                             class="w-full aspect-square object-cover rounded-lg border border-gray-200">
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        <div class="flex gap-3 mt-6">
            <button type="submit"
                class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                Perbarui Galeri
            </button>
            <a href="{{ route('admin.galeri.index') }}"
                class="text-sm text-gray-600 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection