@extends('layouts.public')

@section('title', $document->title . ' - JDIH DPRD Kabupaten Tanah Datar')

@section('content')
<!-- Breadcrumb -->
<section class="bg-slate-50 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li>
                    <a href="{{ route('public.home') }}" class="text-slate-600 hover:text-primary-600">Beranda</a>
                </li>
                <li class="flex items-center">
                    <svg class="w-4 h-4 text-slate-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    <a href="{{ route('public.documents') }}" class="text-slate-600 hover:text-primary-600">Dokumen</a>
                </li>
                <li class="flex items-center">
                    <svg class="w-4 h-4 text-slate-400 mx-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-slate-900">{{ Str::limit($document->title, 50) }}</span>
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- Document Detail -->
<section class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Document Header -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8 mb-8">
            <div class="flex items-start justify-between mb-6">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-3 py-1 bg-primary-100 text-primary-700 text-sm font-medium rounded-full">
                            {{ $document->category->name ?? 'Umum' }}
                        </span>
                        <span class="text-sm text-slate-500">
                            Dipublikasikan {{ $document->created_at->format('d F Y') }}
                        </span>
                    </div>
                    <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-4">
                        {{ $document->title }}
                    </h1>
                    @if($document->description)
                    <p class="text-lg text-slate-600 leading-relaxed">
                        {{ $document->description }}
                    </p>
                    @endif
                </div>
            </div>

            <!-- Document Meta -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-slate-50 rounded-lg">
                <div>
                    <h4 class="font-semibold text-slate-900 mb-2">Informasi Dokumen</h4>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-slate-600">Kategori:</dt>
                            <dd class="font-medium text-slate-900">{{ $document->category->name ?? 'Umum' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600">Tanggal Publikasi:</dt>
                            <dd class="font-medium text-slate-900">{{ $document->created_at->format('d F Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600">Status:</dt>
                            <dd class="font-medium text-slate-900">
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-full">
                                    {{ $document->is_published ? 'Dipublikasikan' : 'Draft' }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h4 class="font-semibold text-slate-900 mb-2">File Dokumen</h4>
                    @if($document->files->count() > 0)
                    <div class="space-y-2">
                        @foreach($document->files as $file)
                        <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-slate-200">
                            <div class="flex items-center space-x-3">
                                <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                                </svg>
                                <div>
                                    <p class="font-medium text-slate-900">{{ $file->original_name }}</p>
                                    <p class="text-sm text-slate-500">{{ number_format($file->size / 1024, 1) }} KB</p>
                                </div>
                            </div>
                            <a href="{{ route('document.download', $file) }}"
                               class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                Download
                            </a>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-slate-500 text-sm">Tidak ada file yang dilampirkan</p>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-4 mt-6">
                @if($document->files->count() > 0)
                <a href="{{ route('document.download', $document->files->first()) }}"
                   class="inline-flex items-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Download Dokumen
                </a>
                @endif

                <button onclick="window.print()"
                        class="inline-flex items-center px-6 py-3 bg-slate-600 hover:bg-slate-700 text-white font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak
                </button>

                <button onclick="shareDocument()"
                        class="inline-flex items-center px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                    </svg>
                    Bagikan
                </button>
            </div>
        </div>

        <!-- Related Documents -->
        @php
        $relatedDocuments = \App\Models\Document::where('category_id', $document->category_id)
                                               ->where('id', '!=', $document->id)
                                               ->latest()
                                               ->take(4)
                                               ->get();
        @endphp

        @if($relatedDocuments->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Dokumen Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($relatedDocuments as $related)
                <div class="border border-slate-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-3">
                        <span class="px-2 py-1 bg-primary-100 text-primary-700 text-xs font-medium rounded-full">
                            {{ $related->category->name ?? 'Umum' }}
                        </span>
                        <span class="text-xs text-slate-500">
                            {{ $related->created_at->format('d M Y') }}
                        </span>
                    </div>
                    <h3 class="font-semibold text-slate-900 mb-2 line-clamp-2">
                        {{ $related->title }}
                    </h3>
                    <p class="text-sm text-slate-600 mb-4 line-clamp-2">
                        {{ Str::limit($related->description, 80) }}
                    </p>
                    <a href="{{ route('public.document.show', $related) }}"
                       class="text-primary-600 hover:text-primary-700 text-sm font-medium">
                        Lihat Detail →
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

<script>
function shareDocument() {
    if (navigator.share) {
        navigator.share({
            title: '{{ $document->title }}',
            text: 'Lihat dokumen: {{ $document->title }}',
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Link berhasil disalin ke clipboard!');
        });
    }
}
</script>
@endsection