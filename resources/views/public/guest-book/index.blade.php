@extends('layouts.public')
@section('title', 'Buku Tamu — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<div class="bg-slate-50 border-b border-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-semibold text-slate-900 mb-3">Buku Tamu Digital (E-Tamu)</h1>
        <p class="text-slate-600 text-base">Silakan isi data kunjungan Anda ke portal JDIH DPRD Kabupaten Tanah Datar</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

        {{-- FORM --}}
        <div class="lg:col-span-3">
            <div class="bg-white border border-gray-100 rounded-xl p-6">
                <h2 class="text-base font-medium text-gray-900 mb-5 pb-4 border-b border-gray-100">
                    Isi Buku Tamu
                </h2>

                @if(session('success'))
                <div class="mb-5 p-4 bg-indigo-50 border border-indigo-200 text-indigo-800 rounded-xl text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('guest-book.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light transition @error('name') border-red-400 @enderror"
                                placeholder="Nama lengkap Anda">
                            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Instansi / Lembaga
                            </label>
                            <input type="text" name="institution" value="{{ old('institution') }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light transition"
                                placeholder="Nama instansi Anda">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light transition"
                                placeholder="email@contoh.com">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">No. Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light transition"
                                placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Tujuan Kunjungan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="purpose" value="{{ old('purpose') }}" required
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light transition @error('purpose') border-red-400 @enderror"
                                placeholder="cth: Mencari referensi peraturan daerah tentang APBD">
                            @error('purpose')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Pesan / Saran (opsional)
                            </label>
                            <textarea name="message" rows="4" value="{{ old('message') }}"
                                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-accent-light transition resize-none"
                                placeholder="Pesan, saran, atau masukan untuk kami...">{{ old('message') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-accent-mid to-accent-light hover:from-accent-light hover:to-accent-mid text-gray-900 font-medium py-3 rounded-xl text-sm transition-colors">
                                Kirim Data Kunjungan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- DAFTAR TAMU --}}
        <div class="lg:col-span-2">
            <div class="bg-white border border-gray-100 rounded-xl p-5">
                <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">
                    Pengunjung Terbaru
                </h2>

                @if($guests->count())
                <div class="space-y-3">
                    @foreach($guests as $guest)
                    <div class="flex gap-3 p-3 rounded-lg bg-gray-50">
                        <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                            <span class="text-sm font-medium text-indigo-800">
                                {{ strtoupper(substr($guest->name, 0, 1)) }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900">{{ $guest->name }}</p>
                            @if($guest->institution)
                            <p class="text-xs text-gray-500">{{ $guest->institution }}</p>
                            @endif
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $guest->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($guests->hasPages())
                <div class="mt-4">{{ $guests->links() }}</div>
                @endif

                @else
                <p class="text-sm text-gray-400 text-center py-8">
                    Belum ada tamu yang terdaftar
                </p>
                @endif
            </div>

            {{-- Info kontak --}}
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-5 mt-4">
                <h3 class="text-sm font-medium text-indigo-900 mb-3">Informasi Kontak</h3>
                <div class="space-y-2 text-xs text-indigo-800">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Jl. Sultan Alam Bagagarsyah, Batusangkar, Kabupaten Tanah Datar, Sumatera Barat 27213</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>(0752) 71234</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>sekretariat@dprd-tanahdatar.go.id</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection