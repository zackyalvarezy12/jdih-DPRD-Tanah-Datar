@extends('layouts.public')
@section('title', $infographic->title . ' — JDIH DPRD Kabupaten Tanah Datar')
@section('meta_description', Str::limit($infographic->description ?? $infographic->title, 160))

@section('content')
<div class="bg-slate-50 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-4">
            <a href="{{ route('public.home') }}" class="hover:text-slate-800 transition-colors">Beranda</a>
            <span>/</span>
            <a href="{{ route('infographics.index') }}" class="hover:text-slate-800 transition-colors">Infografis</a>
            <span>/</span>
            <span class="text-slate-500">{{ Str::limit($infographic->title, 40) }}</span>
        </div>

        <h1 class="text-3xl md:text-4xl font-bold text-slate-900 leading-tight">{{ $infographic->title }}</h1>
        @if($infographic->description)
        <div class="mt-4 text-lg text-slate-600 max-w-3xl leading-relaxed">
            {{ strip_tags($infographic->description) }}
        </div>
        @endif

        <div class="mt-6 flex flex-wrap items-center gap-4 text-sm text-slate-500">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                {{ $infographic->created_at->translatedFormat('d F Y') }}
            </span>
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                {{ number_format($infographic->view_count) }} dilihat
            </span>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="grid gap-8 lg:grid-cols-[1.5fr_0.9fr]">
        <div class="space-y-6">
            <div class="rounded-3xl overflow-hidden border border-slate-200 bg-white shadow-sm">
                <img src="{{ Storage::url($infographic->image_path) }}" alt="{{ $infographic->title }}" class="w-full object-contain">
            </div>

            @if($infographic->description)
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm text-slate-700">
                <div class="prose prose-slate max-w-none">
                    {!! $infographic->description !!}
                </div>
            </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Detail Infografis</h2>
                <dl class="mt-5 space-y-4 text-sm text-slate-600">
                    <div>
                        <dt class="font-medium text-slate-500">Tanggal Publikasi</dt>
                        <dd class="mt-2 text-slate-900">{{ $infographic->created_at->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Jumlah Tampilan</dt>
                        <dd class="mt-2 text-slate-900">{{ number_format($infographic->view_count) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-slate-500">Status</dt>
                        <dd class="mt-2 text-slate-900">{{ $infographic->is_published ? 'Publik' : 'Draft' }}</dd>
                    </div>
                </dl>
            </div>

            <a href="{{ route('infographics.index') }}" class="block rounded-3xl border border-slate-200 bg-white px-5 py-4 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 transition">← Kembali ke Infografis</a>
        </aside>
    </div>
</div>
@endsection