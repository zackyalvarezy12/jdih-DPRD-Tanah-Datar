@extends('layouts.public')
@section('title', 'Agenda AKD — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<div class="bg-slate-50 border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-semibold text-slate-900 mb-3">Agenda AKD</h1>
        <p class="text-slate-600 text-base">Jadwal kegiatan Alat Kelengkapan Dewan DPRD Kabupaten Tanah Datar</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="space-y-4">
        @forelse($agendas as $agenda)
        <div class="bg-white border border-gray-100 rounded-xl p-5 flex gap-5">
            {{-- Tanggal --}}
            <div class="flex-shrink-0 text-center w-16">
                <div class="bg-gradient-to-br from-accent-mid to-accent-light text-white rounded-xl p-2">
                    <p class="text-xl font-bold leading-none">{{ $agenda->start_datetime->format('d') }}</p>
                    <p class="text-xs mt-0.5 text-slate-100">{{ $agenda->start_datetime->translatedFormat('M') }}</p>
                    <p class="text-xs text-slate-200">{{ $agenda->start_datetime->format('Y') }}</p>
                </div>
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    @php
                    $statusColors = [
                        'akan_datang' => 'bg-blue-50 text-blue-700',
                        'berlangsung' => 'bg-indigo-50 text-indigo-700',
                        'selesai'     => 'bg-gray-100 text-gray-500',
                    ];
                    $statusLabels = [
                        'akan_datang' => 'Akan Datang',
                        'berlangsung' => 'Sedang Berlangsung',
                        'selesai'     => 'Selesai',
                    ];
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $statusColors[$agenda->status] ?? '' }}">
                        {{ $statusLabels[$agenda->status] ?? $agenda->status }}
                    </span>
                    @if($agenda->organizer)
                    <span class="text-xs text-indigo-700 font-medium">{{ $agenda->organizer }}</span>
                    @endif
                </div>
                <h3 class="text-sm font-medium text-gray-900">{{ $agenda->title }}</h3>
                @if($agenda->description)
                <p class="text-xs text-gray-500 mt-1">{{ Str::limit(strip_tags($agenda->description), 120) }}</p>
                @endif
                <div class="flex flex-wrap items-center gap-4 mt-2 text-xs text-gray-400">
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $agenda->start_datetime->format('H:i') }}
                        @if($agenda->end_datetime)
                            — {{ $agenda->end_datetime->format('H:i') }} WIB
                        @else
                            WIB
                        @endif
                    </span>
                    @if($agenda->location)
                    <span class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $agenda->location }}
                    </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-16 text-gray-400 text-sm">
            Belum ada agenda
        </div>
        @endforelse
    </div>

    @if($agendas->hasPages())
    <div class="mt-6">{{ $agendas->links() }}</div>
    @endif
</div>

{{-- Informasi Tambahan --}}
<div class="mt-12 grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    {{-- Statistik Agenda --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Statistik Agenda</h3>
        </div>
        <div class="space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Total Agenda</span>
                <span class="text-sm font-semibold text-indigo-600">{{ $agendas->total() }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Agenda Mendatang</span>
                <span class="text-sm font-semibold text-blue-600">{{ \App\Models\Agenda::where('status', 'akan_datang')->count() }}</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Agenda Selesai</span>
                <span class="text-sm font-semibold text-gray-600">{{ \App\Models\Agenda::where('status', 'selesai')->count() }}</span>
            </div>
        </div>
    </div>

    {{-- Tentang Agenda --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Tentang Agenda</h3>
        </div>
        <p class="text-sm text-gray-600 leading-relaxed">
            Agenda AKD (Alat Kelengkapan Dewan) berisi jadwal kegiatan DPRD Kabupaten Tanah Datar 
            seperti rapat paripurna, kunjungan kerja, dan kegiatan sosial kemasyarakatan.
        </p>
    </div>

    {{-- Pengingat --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Pengingat</h3>
        </div>
        <ul class="text-sm text-gray-600 space-y-2">
            <li class="flex items-start gap-2">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mt-2 flex-shrink-0"></span>
                Agenda dapat berubah sewaktu-waktu
            </li>
            <li class="flex items-start gap-2">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mt-2 flex-shrink-0"></span>
                Pastikan untuk memeriksa pembaruan terbaru
            </li>
            <li class="flex items-start gap-2">
                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mt-2 flex-shrink-0"></span>
                Untuk informasi lebih detail, hubungi sekretariat
            </li>
        </ul>
    </div>
</div>

@endsection