@extends('layouts.admin')
@section('title', 'Manajemen Infografis')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-medium text-gray-900">Infografis</h1>
        <p class="text-sm text-gray-500 mt-0.5">Total {{ $infographics->total() }} infografis</p>
    </div>
    <a href="{{ route('admin.infografis.create') }}"
       class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Tambah Infografis
    </a>
</div>

<div class="bg-white border border-gray-100 rounded-xl p-4 mb-4">
    <form method="GET" class="flex gap-3">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Cari infografis..."
            class="flex-1 px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">
        <button type="submit"
            class="bg-blue-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-800 transition-colors">
            Cari
        </button>
    </form>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @forelse($infographics as $item)
    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden hover:border-blue-200 transition-colors">
        <div class="aspect-square bg-gray-50 overflow-hidden">
            <img src="{{ Storage::url($item->image_path) }}"
                 class="w-full h-full object-cover"
                 alt="{{ $item->title }}">
        </div>
        <div class="p-3">
            <p class="text-sm font-medium text-gray-900 truncate">{{ $item->title }}</p>
            <div class="flex items-center justify-between mt-2">
                @if($item->is_published)
                    <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full">Publik</span>
                @else
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Draft</span>
                @endif
                <div class="flex gap-2">
                    <a href="{{ route('admin.infografis.edit', $item) }}"
                       class="text-xs text-blue-700 hover:underline">Edit</a>
                    <form action="{{ route('admin.infografis.destroy', $item) }}" method="POST"
                          onsubmit="return confirm('Hapus infografis ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-4 text-center py-16 text-gray-400 text-sm">
        Belum ada infografis
    </div>
    @endforelse
</div>

@if($infographics->hasPages())
<div class="mt-4">{{ $infographics->links() }}</div>
@endif
@endsection