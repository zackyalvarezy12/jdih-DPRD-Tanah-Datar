@extends('layouts.admin')

@section('title', 'Detail Pesan Kontak')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Detail Pesan Kontak</h1>
            <p class="text-sm text-slate-600">Informasi lengkap pesan kontak yang dikirim oleh pengunjung.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.contact-messages.index') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Kembali</a>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <p class="text-sm text-slate-500">Nama</p>
                <p class="mt-2 text-base font-semibold text-slate-900">{{ $contactMessage->name }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Email</p>
                <p class="mt-2 text-base font-semibold text-slate-900">{{ $contactMessage->email }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Subjek</p>
                <p class="mt-2 text-base font-semibold text-slate-900">{{ str_replace('_', ' ', $contactMessage->subject) }}</p>
            </div>
            <div>
                <p class="text-sm text-slate-500">Tanggal dikirim</p>
                <p class="mt-2 text-base font-semibold text-slate-900">{{ $contactMessage->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        <div class="mt-8">
            <p class="text-sm text-slate-500">Pesan</p>
            <div class="mt-3 rounded-3xl border border-slate-200 bg-slate-50 p-6 text-slate-700 whitespace-pre-wrap">{{ $contactMessage->message }}</div>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <form action="{{ route('admin.contact-messages.destroy', $contactMessage) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Hapus pesan ini?')" class="rounded-full bg-red-600 px-5 py-3 text-sm font-semibold text-white hover:bg-red-700">Hapus</button>
            </form>
            <a href="{{ route('admin.contact-messages.index') }}" class="rounded-full border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali ke daftar</a>
        </div>
    </div>
</div>
@endsection
