@php $old = $beritum ?? null; @endphp

<div class="space-y-5">
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">Informasi Berita</h2>
        <div class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Judul <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $old?->title) }}" required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('title') border-red-400 @enderror"
                    placeholder="Judul berita atau pengumuman">
                @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipe *</label>
                    <select name="type"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="berita"      {{ old('type', $old?->type) == 'berita'      ? 'selected' : '' }}>Berita</option>
                        <option value="pengumuman"  {{ old('type', $old?->type) == 'pengumuman'  ? 'selected' : '' }}>Pengumuman</option>
                        <option value="siaran_pers" {{ old('type', $old?->type) == 'siaran_pers' ? 'selected' : '' }}>Siaran Pers</option>
                    </select>
                        @error('type')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*"
                        class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
                        @error('thumbnail')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    @if($old?->thumbnail)
                    <p class="text-xs text-gray-400 mt-1">Sudah ada gambar. Upload baru untuk mengganti.</p>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Ringkasan</label>
                <textarea name="excerpt" rows="2"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition resize-none"
                    placeholder="Ringkasan singkat (maks 500 karakter)...">{{ old('excerpt', $old?->excerpt) }}</textarea>
                @error('excerpt')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Konten <span class="text-red-500">*</span>
                </label>
                <textarea name="content" id="content-editor" class="w-full" required>{!! old('content', $old?->content) !!}</textarea>
                @error('content')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">Publikasi</h2>
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" id="is_published" name="is_published" value="1"
                {{ old('is_published', $old?->is_published) ? 'checked' : '' }}
                class="w-4 h-4 rounded border-gray-300 text-blue-600">
            <div>
                <label for="is_published" class="text-sm font-medium text-gray-700 cursor-pointer">
                    Publikasikan berita ini
                </label>
                <p class="text-xs text-gray-400">Berita akan tampil di halaman publik</p>
            </div>
        </div>
    </div>
</div>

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
                .then(editor => {
                    const form = editorElement.closest('form');
                    if (form) {
                        form.addEventListener('submit', () => {
                            if (typeof editor.updateSourceElement === 'function') {
                                editor.updateSourceElement();
                            }
                            editorElement.value = editor.getData();
                        });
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
