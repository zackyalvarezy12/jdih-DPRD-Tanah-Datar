@extends('errors.layout')

@section('title', '403 — Akses Ditolak | JDIH DPRD Kabupaten Tanah Datar')

@section('status', '403')
@section('heading', 'Akses Ditolak')

@section('description')
    Anda tidak memiliki izin untuk mengakses halaman ini. Silakan login dengan akun yang memiliki hak akses sesuai atau kembali ke beranda.
@endsection

@section('icon')
    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
    </svg>
@endsection

@section('actions')
    <a href="{{ url('/') }}"
       class="inline-flex items-center justify-center rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 shadow-xl shadow-slate-950/10 transition hover:-translate-y-0.5 hover:bg-slate-100">
        Kembali ke Beranda
    </a>
    <a href="{{ route('login') }}"
       class="inline-flex items-center justify-center rounded-2xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
        Login
    </a>
@endsection
