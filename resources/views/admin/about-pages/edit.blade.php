@extends('layouts.admin')
@section('title', 'Edit Halaman')

@section('content')
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.halaman-tentang.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-xl font-medium text-gray-900">Edit — {{ $halamanTentang->title }}</h1>
    </div>

    <form action="{{ route('admin.halaman-tentang.update', $halamanTentang) }}"
          method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="bg-white border border-gray-100 rounded-xl p-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Halaman</label>
                <input type="text" name="title" value="{{ old('title', $halamanTentang->title) }}" required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Konten</label>
                <textarea name="content" id="content-editor" class="w-full">{!! old('content', $halamanTentang->content) !!}</textarea>
                <p class="text-xs text-gray-400 mt-1">Gunakan toolbar untuk memformat teks</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar (opsional)</label>
                @if($halamanTentang->image)
                <div class="mb-3">
                    <img src="{{ Storage::url($halamanTentang->image) }}"
                         class="h-24 rounded-lg object-cover border border-gray-200">
                    <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti</p>
                </div>
                @endif
                <input type="file" name="image" accept="image/*"
                    class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit"
                class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition-colors">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.halaman-tentang.index') }}"
                class="text-sm text-gray-600 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@vite('resources/js/editor.js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editorElement = document.querySelector('#content-editor');
    if (!editorElement) {
        return;
    }

    window.loadClassicEditor()
        .then(ClassicEditor => {
            ClassicEditor
                .create(editorElement, {
                    toolbar: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'strikethrough', '|',
                        'fontColor', 'fontBackgroundColor', '|',
                        'bulletedList', 'numberedList', '|',
                        'alignment:left', 'alignment:center', 'alignment:right', 'alignment:justify', '|',
                        'indent', 'outdent', '|',
                        'link', 'imageUpload', 'blockQuote', 'insertTable', '|',
                        'undo', 'redo'
                    ],
                    language: 'id',
                    image: {
                        toolbar: ['imageTextAlternative', 'imageStyle:full', 'imageStyle:side']
                    },
                    table: {
                        contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                    }
                })
                .catch(error => {
                    console.error(error);
                });
        })
        .catch(error => {
            console.error('CKEditor dynamic import failed:', error);
        });
});
</script>
@endpush
