@extends('layouts.admin')
@section('title', 'Detail Buku Tamu')

@section('content')
<div class="max-w-2xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.e-tamu.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-xl font-medium text-gray-900">Detail Buku Tamu</h1>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-400 mb-1">Nama</p>
                <p class="text-sm font-medium text-gray-900">{{ $eTamu->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Instansi</p>
                <p class="text-sm text-gray-900">{{ $eTamu->institution ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Email</p>
                <p class="text-sm text-gray-900">{{ $eTamu->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">No. Telepon</p>
                <p class="text-sm text-gray-900">{{ $eTamu->phone ?? '-' }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-xs text-gray-400 mb-1">Tujuan Kunjungan</p>
                <p class="text-sm text-gray-900">{{ $eTamu->purpose }}</p>
            </div>
            @if($eTamu->message)
            <div class="col-span-2">
                <p class="text-xs text-gray-400 mb-1">Pesan</p>
                <p class="text-sm text-gray-900">{{ $eTamu->message }}</p>
            </div>
            @endif
            <div>
                <p class="text-xs text-gray-400 mb-1">IP Address</p>
                <p class="text-sm text-gray-500 font-mono">{{ $eTamu->ip_address ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Tanggal</p>
                <p class="text-sm text-gray-900">{{ $eTamu->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex gap-3">
            <form action="{{ route('admin.e-tamu.approve', $eTamu) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit"
                    class="text-sm px-4 py-2 rounded-lg transition-colors
                        {{ $eTamu->is_approved
                            ? 'bg-amber-50 text-amber-700 hover:bg-amber-100'
                            : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                    {{ $eTamu->is_approved ? 'Batalkan Persetujuan' : 'Setujui' }}
                </button>
            </form>
            <form action="{{ route('admin.e-tamu.destroy', $eTamu) }}" method="POST"
                  onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="text-sm px-4 py-2 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection