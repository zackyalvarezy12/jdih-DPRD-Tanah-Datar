@extends('layouts.public')
@section('title', $document->title . ' — JDIH DPRD Kabupaten Tanah Datar')
@section('meta_description', Str::limit($document->abstract ?? $document->title, 160))
@section('meta_keywords', implode(', ', $document->tags ?? []) . ', peraturan daerah, Tanah Datar')
@section('og_title', $document->title)
@section('og_description', Str::limit($document->abstract ?? '', 200))
@section('og_image', $document->thumbnail ? asset($document->thumbnail) : asset('images/og-default.png'))

@section('content')

{{-- Breadcrumb --}}
<div class="bg-slate-50 border-b border-slate-200 py-8">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-3">
            <a href="{{ route('public.home') }}" class="hover:text-slate-900">Beranda</a>
            <span>/</span>
            <a href="{{ route('documents.index') }}" class="hover:text-slate-900">Dokumen</a>
            <span>/</span>
            <span class="text-slate-500">{{ Str::limit($document->title, 40) }}</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 leading-snug max-w-3xl">
            {{ $document->title }}
        </h1>
        <div class="flex flex-wrap items-center gap-3 mt-3">
            <span class="text-xs px-2.5 py-1 rounded-full text-white font-medium"
                  style="background-color: {{ $document->category->color ?? '#4f46e5' }}">
                {{ $document->category->name ?? '-' }}
            </span>
            @if($document->year)
            <span class="text-xs text-slate-500">Tahun {{ $document->year }}</span>
            @endif
            <span class="text-xs px-2.5 py-1 rounded-full
                {{ $document->status === 'aktif' ? 'bg-indigo-700 text-indigo-100' :
                   ($document->status === 'dicabut' ? 'bg-red-700 text-red-100' : 'bg-amber-700 text-amber-100') }}">
                {{ ucfirst($document->status) }}
            </span>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-6">

        {{-- KONTEN UTAMA --}}
        <div class="flex-1">

            {{-- Info dokumen --}}
            <div class="bg-white border border-gray-100 rounded-xl p-6 mb-5">
                <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">
                    Informasi Dokumen
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @if($document->document_number)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Nomor</p>
                        <p class="text-sm text-gray-900 font-medium">{{ $document->document_number }}</p>
                    </div>
                    @endif
                    @if($document->date_issued)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Tanggal Ditetapkan</p>
                        <p class="text-sm text-gray-900">{{ $document->date_issued->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($document->date_effective)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Tanggal Berlaku</p>
                        <p class="text-sm text-gray-900">{{ $document->date_effective->format('d/m/Y') }}</p>
                    </div>
                    @endif
                    @if($document->place_of_establishment)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Tempat Penetapan</p>
                        <p class="text-sm text-gray-900">{{ $document->place_of_establishment }}</p>
                    </div>
                    @endif
                    @if($document->signing_official)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Pejabat Penandatangan</p>
                        <p class="text-sm text-gray-900">{{ $document->signing_official }}</p>
                    </div>
                    @endif
                    @if($document->regional_gazette_number)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Nomor Lembaran Daerah</p>
                        <p class="text-sm text-gray-900">{{ $document->regional_gazette_number }}</p>
                    </div>
                    @endif
                    @if($document->source)
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Sumber</p>
                        <p class="text-sm text-gray-900">{{ $document->source }}</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Dilihat</p>
                        <p class="text-sm text-gray-900">{{ number_format($document->view_count) }} kali</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Diunduh</p>
                        <p class="text-sm text-gray-900">{{ number_format($document->download_count) }} kali</p>
                    </div>
                </div>

                @if($document->abstract)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-2">Abstrak</p>
                    <p class="text-sm text-gray-700 leading-relaxed">{{ $document->abstract }}</p>
                </div>
                @endif

                @if($document->tags)
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-2">Tags</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($document->tags as $tag)
                        <span class="text-xs bg-indigo-50 text-indigo-800 px-2.5 py-1 rounded-full">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- PDF Viewer --}}
            @if($document->file_path)
            <div class="bg-white border border-gray-100 rounded-xl overflow-hidden mb-5">
                <div class="flex items-center justify-between px-5 py-3 border-b border-gray-100">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm font-medium text-gray-900">{{ $document->file_original_name }}</span>
                        <span class="text-xs text-gray-400">{{ $document->file_size_human }}</span>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('documents.read', $document->slug) }}" target="_blank"
                           class="text-xs text-indigo-800 border border-indigo-200 px-3 py-1.5 rounded-lg hover:bg-indigo-50 transition-colors">
                            Buka Tab Baru
                        </a>
                        <a href="{{ route('documents.download', $document->slug) }}"
                           class="text-xs text-white bg-gradient-to-r from-accent-mid to-accent-light px-3 py-1.5 rounded-lg hover:from-accent-light hover:to-accent-mid transition-colors">
                            Unduh PDF
                        </a>
                    </div>
                </div>
                {{-- Inline PDF Viewer --}}
                <div class="w-full" style="height: 600px;">
                    <iframe src="{{ route('documents.read', $document->slug) }}"
                            class="w-full h-full border-0"
                            title="{{ $document->title }}">
                    </iframe>
                </div>
            </div>
            @else
            <div class="bg-amber-50 border border-amber-100 rounded-xl p-5 mb-5 text-center">
                <p class="text-sm text-amber-700">File PDF belum tersedia untuk dokumen ini</p>
            </div>
            @endif

        </div>

        {{-- SIDEBAR --}}
        <aside class="w-full lg:w-72 flex-shrink-0">

            {{-- Aksi --}}
            @if($document->file_path)
            <div class="bg-white border border-gray-100 rounded-xl p-4 mb-4">
                <a href="{{ route('documents.download', $document->slug) }}"
                   class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-accent-mid to-accent-light hover:from-accent-light hover:to-accent-mid text-gray-900 font-medium py-3 rounded-xl text-sm transition-colors mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Unduh PDF
                </a>
                <a href="{{ route('documents.read', $document->slug) }}" target="_blank"
                   class="flex items-center justify-center gap-2 w-full border border-indigo-800 text-indigo-800 hover:bg-indigo-50 font-medium py-3 rounded-xl text-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Baca Online
                </a>
            </div>
            @endif

            {{-- Dokumen Terkait --}}
            @if($related->count())
            <div class="bg-white border border-gray-100 rounded-xl p-4">
                <h3 class="text-sm font-medium text-gray-900 mb-3">Dokumen Terkait</h3>
                <div class="space-y-3">
                    @foreach($related as $rel)
                    <a href="{{ route('documents.show', $rel->slug) }}"
                       class="flex gap-3 group">
                        <div class="w-8 h-8 bg-indigo-50 rounded-lg flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-100 transition-colors">
                            <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-gray-900 leading-snug group-hover:text-indigo-700 transition-colors line-clamp-2">
                                {{ $rel->title }}
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $rel->year ?? '-' }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </aside>
    </div>
</div>
@endsection