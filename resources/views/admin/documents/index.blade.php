@extends('layouts.admin')
@section('title', 'Manajemen Dokumen')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-medium text-gray-900">Dokumen Hukum</h1>
        <p class="text-sm text-gray-500 mt-0.5">Total {{ $documents->total() }} dokumen</p>
    </div>
    <a href="{{ route('admin.dokumen.create') }}"
       class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Unggah Dokumen
    </a>
</div>

{{-- Filter --}}
<div class="bg-white border border-gray-100 rounded-xl p-4 mb-4">
    <form method="GET" class="flex flex-wrap gap-3">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Cari judul atau nomor dokumen..."
            class="flex-1 min-w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">

        <select name="category_id"
            class="px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <select name="year"
            class="px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Tahun</option>
            @foreach($years as $year)
                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
        </select>

        <select name="status"
            class="px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Status</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Dipublikasi</option>
            <option value="draft"     {{ request('status') == 'draft'     ? 'selected' : '' }}>Draft</option>
        </select>

        <button type="submit"
            class="bg-blue-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-800 transition-colors">
            Filter
        </button>
        @if(request()->hasAny(['q','category_id','year','status']))
        <a href="{{ route('admin.dokumen.index') }}"
            class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
            Reset
        </a>
        @endif
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-xs text-gray-400 bg-gray-50 border-b border-gray-100">
                <th class="text-left px-5 py-3 font-medium">Judul Dokumen</th>
                <th class="text-left px-5 py-3 font-medium">Kategori</th>
                <th class="text-left px-5 py-3 font-medium">Tahun</th>
                <th class="text-left px-5 py-3 font-medium">File</th>
                <th class="text-center px-5 py-3 font-medium">Status</th>
                <th class="text-center px-5 py-3 font-medium">Unduhan</th>
                <th class="text-right px-5 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $doc)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-900">{{ Str::limit($doc->title, 50) }}</p>
                    @if($doc->document_number)
                    <p class="text-xs text-gray-400 mt-0.5">No. {{ $doc->document_number }}</p>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <span class="text-xs px-2 py-0.5 rounded-full text-white"
                          style="background-color: {{ $doc->category->color ?? '#6B7280' }}">
                        {{ Str::limit($doc->category->name, 20) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $doc->year ?? '-' }}</td>
                <td class="px-5 py-3">
                    @if($doc->file_path)
                        <div class="flex items-center gap-1 text-green-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="text-xs">{{ $doc->file_size_human }}</span>
                        </div>
                    @else
                        <span class="text-xs text-red-400">Belum ada PDF</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-center">
                    @if($doc->is_published)
                        <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full">Publik</span>
                    @else
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Draft</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-center text-gray-600">{{ number_format($doc->download_count) }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.dokumen.show', $doc) }}"
                           class="text-xs text-gray-500 hover:text-gray-700">Lihat</a>
                        <a href="{{ route('admin.dokumen.edit', $doc) }}"
                           class="text-xs text-blue-700 hover:underline">Edit</a>
                        <form action="{{ route('admin.dokumen.destroy', $doc) }}" method="POST"
                              onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <p class="text-sm">Belum ada dokumen</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($documents->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $documents->links() }}
    </div>
    @endif
</div>
@endsection