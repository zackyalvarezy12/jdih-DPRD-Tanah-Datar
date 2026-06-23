@extends('layouts.admin')
@section('title', 'Detail Dokumen')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.dokumen.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-xl font-medium text-gray-900">Detail Dokumen</h1>
        <div class="ml-auto flex gap-2">
            <a href="{{ route('admin.dokumen.edit', ['dokumen' => $dokumen]) }}"
               class="text-sm bg-blue-900 text-white px-4 py-2 rounded-lg hover:bg-blue-800 transition-colors">
                Edit
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
        {{-- Header --}}
        <div class="p-6 border-b border-gray-100">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs px-2 py-0.5 rounded-full text-white"
                              style="background-color: {{ $dokumen->category->color ?? '#6B7280' }}">
                            {{ $dokumen->category->name ?? '-' }}
                        </span>
                        @if($dokumen->is_published)
                            <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full">Dipublikasi</span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Draft</span>
                        @endif
                        <span class="text-xs bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full">{{ ucfirst($dokumen->status) }}</span>
                    </div>
                    <h2 class="text-lg font-medium text-gray-900">{{ $dokumen->title }}</h2>
                    @if($dokumen->document_number)
                    <p class="text-sm text-gray-500 mt-0.5">Nomor: {{ $dokumen->document_number }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Info Grid --}}
        <div class="p-6 grid grid-cols-2 gap-6 border-b border-gray-100">
            <div>
                <p class="text-xs text-gray-400 mb-1">Tahun</p>
                <p class="text-sm text-gray-900">{{ $dokumen->year ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Sumber</p>
                <p class="text-sm text-gray-900">{{ $dokumen->source ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Tanggal Ditetapkan</p>
                <p class="text-sm text-gray-900">{{ $dokumen->date_issued?->format('d/m/Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Tanggal Berlaku</p>
                <p class="text-sm text-gray-900">{{ $dokumen->date_effective?->format('d/m/Y') ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Dilihat</p>
                <p class="text-sm text-gray-900">{{ number_format($dokumen->view_count) }} kali</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 mb-1">Diunduh</p>
                <p class="text-sm text-gray-900">{{ number_format($dokumen->download_count) }} kali</p>
            </div>
        </div>

        {{-- Kelengkapan Administrasi --}}
        @if($dokumen->place_of_establishment || $dokumen->signing_official || $dokumen->regional_gazette_number)
        <div class="p-6 grid grid-cols-2 gap-6 border-b border-gray-100">
            @if($dokumen->place_of_establishment)
            <div>
                <p class="text-xs text-gray-400 mb-1">Tempat Penetapan</p>
                <p class="text-sm text-gray-900">{{ $dokumen->place_of_establishment }}</p>
            </div>
            @endif
            @if($dokumen->signing_official)
            <div>
                <p class="text-xs text-gray-400 mb-1">Pejabat Penandatangan</p>
                <p class="text-sm text-gray-900">{{ $dokumen->signing_official }}</p>
            </div>
            @endif
            @if($dokumen->regional_gazette_number)
            <div>
                <p class="text-xs text-gray-400 mb-1">Nomor Lembaran Daerah</p>
                <p class="text-sm text-gray-900">{{ $dokumen->regional_gazette_number }}</p>
            </div>
            @endif
        </div>
        @endif

        {{-- Abstrak --}}
        @if($dokumen->abstract)
        <div class="p-6 border-b border-gray-100">
            <p class="text-xs text-gray-400 mb-2">Abstrak</p>
            <p class="text-sm text-gray-700 leading-relaxed">{{ $dokumen->abstract }}</p>
        </div>
        @endif

        {{-- Tags --}}
        @if($dokumen->tags)
        <div class="p-6 border-b border-gray-100">
            <p class="text-xs text-gray-400 mb-2">Tags</p>
            <div class="flex flex-wrap gap-2">
                @foreach($dokumen->tags as $tag)
                <span class="text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
        @endif

        {{-- File PDF --}}
        <div class="p-6 border-b border-gray-100">
            <p class="text-xs text-gray-400 mb-3">File PDF</p>
            @if($dokumen->file_path)
            <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg border border-green-100 mb-4">
                <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <div class="flex-1">
                    <p class="text-sm font-medium text-gray-900">{{ $dokumen->file_original_name }}</p>
                    <p class="text-xs text-gray-500">{{ $dokumen->file_size_human }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('documents.read', $dokumen->slug) }}" target="_blank"
                       class="text-xs text-blue-700 hover:underline px-3 py-1.5 border border-blue-200 rounded-lg">
                        Buka di Tab Baru
                    </a>
                    <button type="button" onclick="togglePDFViewer()"
                       class="text-xs text-white bg-blue-700 hover:bg-blue-800 px-3 py-1.5 border border-blue-700 rounded-lg transition-colors">
                        Pratinjau
                    </button>
                </div>
            </div>

            {{-- PDF Viewer --}}
            <div id="pdf-viewer-container" class="hidden mt-4 bg-gray-50 rounded-lg border border-gray-200 overflow-hidden">
                <div class="flex items-center justify-between bg-gray-100 px-4 py-2 border-b border-gray-200">
                    <p class="text-xs font-medium text-gray-700">Pratinjau PDF</p>
                    <button type="button" onclick="togglePDFViewer()"
                            class="text-gray-500 hover:text-gray-700 text-lg">✕</button>
                </div>
                <iframe src="{{ route('documents.read', $dokumen->slug) }}"
                        class="w-full h-96 border-0"
                        style="border-radius: 0;">
                </iframe>
            </div>
            @else
            <p class="text-sm text-red-400">Belum ada file PDF</p>
            @endif
        </div>

        {{-- Ringkasan Dokumen --}}
        <div class="p-6 bg-gray-50">
            <h3 class="text-sm font-medium text-gray-900 mb-4">Ringkasan Informasi</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Kategori:</span>
                    <span class="font-medium text-gray-900">{{ $dokumen->category->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Status:</span>
                    <span class="font-medium text-gray-900">{{ ucfirst($dokumen->status) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Nomor Dokumen:</span>
                    <span class="font-medium text-gray-900">{{ $dokumen->document_number ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Publikasi:</span>
                    <span class="font-medium text-gray-900">{{ $dokumen->is_published ? 'Ya' : 'Tidak (Draft)' }}</span>
                </div>
                @if($dokumen->place_of_establishment)
                <div class="flex justify-between">
                    <span class="text-gray-600">Tempat Penetapan:</span>
                    <span class="font-medium text-gray-900">{{ $dokumen->place_of_establishment }}</span>
                </div>
                @endif
                @if($dokumen->signing_official)
                <div class="flex justify-between">
                    <span class="text-gray-600">Pejabat Penandatangan:</span>
                    <span class="font-medium text-gray-900">{{ $dokumen->signing_official }}</span>
                </div>
                @endif
                @if($dokumen->regional_gazette_number)
                <div class="flex justify-between">
                    <span class="text-gray-600">Nomor Lembaran Daerah:</span>
                    <span class="font-medium text-gray-900">{{ $dokumen->regional_gazette_number }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function togglePDFViewer() {
    const container = document.getElementById('pdf-viewer-container');
    container.classList.toggle('hidden');
}
</script>
@endsection