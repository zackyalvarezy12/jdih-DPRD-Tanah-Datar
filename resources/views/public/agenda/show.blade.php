@extends('layouts.public')
@section('title', $agenda->title . ' — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<div class="bg-red-900 py-10">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-2xl font-semibold text-white mb-2">{{ $agenda->title }}</h1>
        <p class="text-red-300 text-sm">Detail Agenda Kegiatan</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-sm font-semibold text-gray-700 uppercase mb-2">Waktu Mulai</h2>
                <p class="text-lg font-medium text-gray-900">
                    {{ $agenda->start_datetime->translatedFormat('d F Y') }}<br>
                    <span class="text-red-700">{{ $agenda->start_datetime->translatedFormat('H:i') }} WIB</span>
                </p>
            </div>
            @if($agenda->end_datetime)
            <div>
                <h2 class="text-sm font-semibold text-gray-700 uppercase mb-2">Waktu Selesai</h2>
                <p class="text-lg font-medium text-gray-900">
                    {{ $agenda->end_datetime->translatedFormat('d F Y') }}<br>
                    <span class="text-red-700">{{ $agenda->end_datetime->translatedFormat('H:i') }} WIB</span>
                </p>
            </div>
            @endif
            @if($agenda->location)
            <div>
                <h2 class="text-sm font-semibold text-gray-700 uppercase mb-2">Lokasi</h2>
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-red-700 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    </svg>
                    <p class="text-gray-900">{{ $agenda->location }}</p>
                </div>
            </div>
            @endif
            @if($agenda->pic)
            <div>
                <h2 class="text-sm font-semibold text-gray-700 uppercase mb-2">Penanggung Jawab</h2>
                <p class="text-gray-900">{{ $agenda->pic }}</p>
            </div>
            @endif
        </div>
    </div>

    @if($agenda->description)
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Deskripsi</h2>
        <div class="prose prose-sm max-w-none text-gray-700">
            {!! $agenda->description !!}
        </div>
    </div>
    @endif

    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
        <a href="{{ route('agenda.index') }}" class="inline-flex items-center gap-2 text-red-700 hover:text-red-800 font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali ke Agenda
        </a>
        <div class="text-xs text-gray-500">
            Dipublikasikan {{ $agenda->created_at->translatedFormat('d F Y') }}
        </div>
    </div>
</div>
@endsection
