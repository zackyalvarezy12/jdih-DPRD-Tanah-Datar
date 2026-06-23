@extends('layouts.admin')
@section('title', 'Manajemen Galeri')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-medium text-gray-900">
            @if($type === 'video')
                Galeri Video
            @else
                Galeri Foto
            @endif
        </h1>
        <p class="text-sm text-gray-500 mt-0.5">Total {{ $galleries->total() }} album</p>
    </div>
    <a href="{{ route('admin.galeri.create') }}"
       class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Tambah Album
    </a>
</div>

{{-- Tabs --}}
<div class="flex gap-2 mb-6 border-b border-gray-200">
    <a href="{{ route('admin.galeri.index', ['type' => 'foto']) }}"
       class="px-4 py-2 font-medium {{ $type === 'foto' ? 'text-blue-900 border-b-2 border-blue-900' : 'text-gray-500 hover:text-gray-700' }} transition-colors">
        Foto
    </a>
    <a href="{{ route('admin.galeri.index', ['type' => 'video']) }}"
       class="px-4 py-2 font-medium {{ $type === 'video' ? 'text-blue-900 border-b-2 border-blue-900' : 'text-gray-500 hover:text-gray-700' }} transition-colors">
        Video
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($galleries as $gallery)
    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:border-blue-200 transition-colors">

        {{-- Preview foto/video cover --}}
        <div class="h-40 bg-gray-100 overflow-hidden">
            @if($type === 'video' && $gallery->items->first()?->youtube_thumbnail)
            <img src="{{ $gallery->items->first()->youtube_thumbnail }}"
                 class="w-full h-full object-cover" alt="{{ $gallery->title }}">
            @elseif($gallery->cover_url)
            <img src="{{ $gallery->cover_url }}"
                 class="w-full h-full object-cover" alt="{{ $gallery->title }}">
            @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($type === 'video')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-5.197-3.033A1 1 0 008 8.955v6.09a1 1 0 001.555.832l5.197-3.033a1 1 0 000-1.664z"/>
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    @endif
                </svg>
            </div>
            @endif
        </div>

        <div class="p-4">
            <p class="text-sm font-medium text-gray-900">{{ $gallery->title }}</p>
            @if($gallery->description)
            <p class="text-xs text-gray-400 mt-1 line-clamp-1">{{ $gallery->description }}</p>
            @endif
            <div class="flex items-center justify-between mt-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400">
                        {{ $gallery->items_count }}
                        @if($type === 'video')
                            video
                        @else
                            foto
                        @endif
                    </span>
                    @if($gallery->is_published)
                        <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full">Publik</span>
                    @else
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Draft</span>
                    @endif
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.galeri.edit', $gallery) }}"
                       class="text-xs text-blue-700 hover:underline">Edit</a>
                    <form action="{{ route('admin.galeri.destroy', $gallery) }}" method="POST"
                          onsubmit="return confirm('Hapus galeri ini beserta semua {{ $type === 'video' ? 'videonya' : 'fotonya' }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-gray-400 text-sm">
        @if($type === 'video')
            Belum ada galeri video
        @else
            Belum ada galeri foto
        @endif
    </div>
    @endforelse
</div>

@if($galleries->hasPages())
<div class="mt-4">{{ $galleries->links() }}</div>
@endif
@endsection