@extends('layouts.public')
@section('title', ($page->title ?? 'Dasar Hukum') . ' — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<div class="bg-gradient-to-br from-primary-dark via-accent-dark to-accent-mid py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center gap-2 text-xs text-slate-200 mb-3">
            <a href="{{ route('public.home') }}" class="hover:text-white">Beranda</a>
            <span>/</span>
            <span class="text-white">Tentang</span>
        </div>
        <h1 class="text-2xl font-semibold text-white">{{ $page->title ?? 'Dasar Hukum' }}</h1>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-8">
    @if($page)
    <div class="bg-white border border-gray-100 rounded-xl p-6 md:p-8">
        @if($page->image)
        <img src="{{ Storage::url($page->image) }}"
             class="w-full rounded-xl mb-6 object-contain h-auto max-h-96">
        @endif
        <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed">
            {!! $page->content !!}
        </div>
    </div>
    @else
    <div class="text-center py-16 text-gray-400">
        <p class="text-sm">Konten halaman ini belum tersedia</p>
    </div>
    @endif
</div>
@endsection