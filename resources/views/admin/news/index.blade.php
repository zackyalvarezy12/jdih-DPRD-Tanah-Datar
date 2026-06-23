@extends('layouts.admin')
@section('title', 'Manajemen Berita')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-medium text-gray-900">Berita & Pengumuman</h1>
        <p class="text-sm text-gray-500 mt-0.5">Total {{ $news->total() }} artikel</p>
    </div>
    <a href="{{ route('admin.berita.create') }}"
       class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Tambah Berita
    </a>
</div>

{{-- Filter --}}
<div class="bg-white border border-gray-100 rounded-xl p-4 mb-4">
    <form method="GET" class="flex gap-3">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Cari judul berita..."
            class="flex-1 px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">
        <select name="type"
            class="px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Tipe</option>
            <option value="berita"      {{ request('type') == 'berita'      ? 'selected' : '' }}>Berita</option>
            <option value="pengumuman"  {{ request('type') == 'pengumuman'  ? 'selected' : '' }}>Pengumuman</option>
            <option value="siaran_pers" {{ request('type') == 'siaran_pers' ? 'selected' : '' }}>Siaran Pers</option>
        </select>
        <button type="submit"
            class="bg-blue-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-800 transition-colors">
            Filter
        </button>
        @if(request()->hasAny(['q','type']))
        <a href="{{ route('admin.berita.index') }}"
            class="text-sm text-gray-500 px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
            Reset
        </a>
        @endif
    </form>
</div>

<div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-xs text-gray-400 bg-gray-50 border-b border-gray-100">
                <th class="text-left px-5 py-3 font-medium">Judul</th>
                <th class="text-left px-5 py-3 font-medium">Tipe</th>
                <th class="text-center px-5 py-3 font-medium">Status</th>
                <th class="text-left px-5 py-3 font-medium">Tanggal</th>
                <th class="text-right px-5 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($news as $item)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($item->thumbnail)
                        <img src="{{ Storage::url($item->thumbnail) }}"
                             class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                        @else
                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex-shrink-0"></div>
                        @endif
                        <span class="font-medium text-gray-900">{{ Str::limit($item->title, 50) }}</span>
                    </div>
                </td>
                <td class="px-5 py-3">
                    @php
                    $typeColors = [
                        'berita'      => 'bg-blue-50 text-blue-700',
                        'pengumuman'  => 'bg-amber-50 text-amber-700',
                        'siaran_pers' => 'bg-purple-50 text-purple-700',
                    ];
                    $typeLabels = [
                        'berita'      => 'Berita',
                        'pengumuman'  => 'Pengumuman',
                        'siaran_pers' => 'Siaran Pers',
                    ];
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $typeColors[$item->type] ?? '' }}">
                        {{ $typeLabels[$item->type] ?? $item->type }}
                    </span>
                </td>
                <td class="px-5 py-3 text-center">
                    @if($item->is_published)
                        <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full">Publik</span>
                    @else
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Draft</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-gray-500 text-xs">
                    {{ $item->created_at->format('d/m/Y') }}
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.berita.edit', $item) }}"
                           class="text-xs text-blue-700 hover:underline">Edit</a>
                        <form action="{{ route('admin.berita.destroy', $item) }}" method="POST"
                              onsubmit="return confirm('Hapus berita ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">
                    Belum ada berita
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($news->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $news->links() }}</div>
    @endif
</div>
@endsection