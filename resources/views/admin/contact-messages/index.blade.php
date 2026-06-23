@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Pesan Kontak</h1>
            <p class="text-sm text-slate-600">Daftar pesan yang dikirim dari halaman Kontak.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="?status=unread" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Belum dibaca</a>
            <a href="?status=read" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Sudah dibaca</a>
            <a href="{{ route('admin.contact-messages.index') }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 hover:bg-slate-50">Semua</a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-3xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($contactMessages->isEmpty())
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-slate-600">
            Tidak ada pesan kontak.
        </div>
    @else
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-left text-sm font-semibold text-slate-700">
                    <tr>
                        <th class="px-4 py-4">Nama</th>
                        <th class="px-4 py-4">Email</th>
                        <th class="px-4 py-4">Subjek</th>
                        <th class="px-4 py-4">Tanggal</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm text-slate-700">
                    @foreach($contactMessages as $message)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">{{ $message->name }}</td>
                            <td class="px-4 py-4">{{ $message->email }}</td>
                            <td class="px-4 py-4 capitalize">{{ str_replace('_', ' ', $message->subject) }}</td>
                            <td class="px-4 py-4">{{ $message->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-4">
                                @if($message->is_read)
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Sudah dibaca</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-900">Belum dibaca</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 space-x-2">
                                <a href="{{ route('admin.contact-messages.show', $message) }}" class="inline-flex items-center rounded-full bg-primary-600 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-700">Lihat</a>
                                <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus pesan ini?')" class="rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $contactMessages->links() }}
        </div>
    @endif
</div>
@endsection
