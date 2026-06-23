@extends('errors.layout')

@section('title', '500 — Terjadi Kesalahan Server | JDIH DPRD Kabupaten Tanah Datar')

@section('status', '500')
@section('heading', 'Terjadi Kesalahan Server')

@section('description')
    Maaf, terjadi kesalahan pada server kami. Tim teknis sedang menangani masalah ini. Silakan coba lagi dalam beberapa saat atau gunakan pencarian untuk melanjutkan.
@endsection

@section('icon')
    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
@endsection

@section('actions')
    <a href="{{ url('/') }}"
       class="inline-flex items-center justify-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-xl shadow-slate-950/10 transition hover:-translate-y-0.5 hover:bg-slate-100">
        Kembali ke Beranda
    </a>
    <button type="button" onclick="window.history.back()"
       class="inline-flex items-center justify-center rounded-2xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
        Kembali
    </button>
@endsection
