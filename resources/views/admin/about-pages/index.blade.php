@extends('layouts.admin')
@section('title', 'Halaman Tentang')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-medium text-gray-900">Halaman Tentang</h1>
    <p class="text-sm text-gray-500 mt-0.5">Kelola konten halaman informasi JDIH</p>
</div>

@php
$pageKeys = [
    'dasar_hukum'          => ['label' => 'Dasar Hukum',          'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    'visi_misi'            => ['label' => 'Visi & Misi',           'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'],
    'struktur_organisasi'  => ['label' => 'Struktur Organisasi',   'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
    'sejarah'              => ['label' => 'Sejarah',               'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($pageKeys as $key => $info)
    @php $page = $pages[$key] ?? null; @endphp
    <div class="bg-white border border-gray-100 rounded-xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $info['icon'] }}"/>
            </svg>
        </div>
        <div class="flex-1">
            <p class="text-sm font-medium text-gray-900">{{ $info['label'] }}</p>
            @if($page)
                <p class="text-xs text-gray-400 mt-0.5">
                    Terakhir diperbarui: {{ $page->updated_at->diffForHumans() }}
                </p>
            @else
                <p class="text-xs text-red-400 mt-0.5">Belum ada konten</p>
            @endif
        </div>
        @if($page)
        <a href="{{ route('admin.halaman-tentang.edit', $page) }}"
           class="text-sm text-blue-700 hover:underline flex-shrink-0">Edit</a>
        @else
        <span class="text-xs text-gray-400">Buat konten</span>
        @endif
    </div>
    @endforeach
</div>
@endsection