@extends('errors.layout')

@section('title', '404 — Halaman Tidak Ditemukan | JDIH DPRD Kabupaten Tanah Datar')

@section('status', '404')
@section('heading', 'Halaman Tidak Ditemukan')

@section('description')
    Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan. Coba gunakan pencarian atau kembali ke beranda untuk menemukan informasi yang Anda butuhkan.
@endsection

@section('icon')
    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
@endsection

@section('actions')
    <a href="{{ url('/') }}"
       class="inline-flex items-center justify-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-xl shadow-slate-950/10 transition hover:-translate-y-0.5 hover:bg-slate-100">
        Beranda
    </a>
    <a href="{{ route('documents.index') }}"
       class="inline-flex items-center justify-center rounded-2xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
        Cari Dokumen
    </a>
@endsection