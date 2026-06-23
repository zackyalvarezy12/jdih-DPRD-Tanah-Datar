@php $old = $galeri ?? null; @endphp

<div class="bg-white border border-gray-100 rounded-xl p-6 space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Judul Album <span class="text-red-500">*</span>
        </label>
        <input type="text" name="title" value="{{ old('title', $old?->title) }}" required
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
            placeholder="Nama album galeri">
        @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
        <textarea name="description" rows="3"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition resize-none"
            placeholder="Keterangan album...">{{ old('description', $old?->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Jenis Galeri</label>
        <select name="type" id="gallery-type" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
            <option value="foto" {{ old('type', $old?->type ?? 'foto') == 'foto' ? 'selected' : '' }}>Foto</option>
            <option value="video" {{ old('type', $old?->type ?? 'foto') == 'video' ? 'selected' : '' }}>Video (YouTube)</option>
        </select>
    </div>

    <div id="gallery-images-field" class="{{ old('type', $old?->type ?? 'foto') == 'video' ? 'hidden' : '' }}">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Upload Foto {{ $old ? '(Tambah foto baru)' : '*' }}
        </label>
        <input type="file" name="images[]" accept="image/*" multiple
            class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
        <p class="text-xs text-gray-400 mt-1">
            Bisa pilih banyak foto sekaligus · Format: JPG, PNG, WebP · Maks 5 MB per foto
        </p>
        @error('images.*')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div id="gallery-videos-field" class="{{ old('type', $old?->type ?? 'foto') == 'video' ? '' : 'hidden' }}">
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Link Video YouTube</label>
        <textarea name="video_links" rows="4"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition resize-none"
            placeholder="Satu link YouTube per baris">{{ old('video_links') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">
            Contoh: https://www.youtube.com/watch?v=dQw4w9WgXcQ atau https://youtu.be/dQw4w9WgXcQ
        </p>
        @error('video_links')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" id="is_published" name="is_published" value="1"
            {{ old('is_published', $old?->is_published ?? true) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-gray-300 text-blue-600">
        <label for="is_published" class="text-sm text-gray-700 cursor-pointer">
            Publikasikan galeri ini
        </label>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('gallery-type');
        const imagesField = document.getElementById('gallery-images-field');
        const videosField = document.getElementById('gallery-videos-field');

        if (!typeSelect || !imagesField || !videosField) {
            return;
        }

        typeSelect.addEventListener('change', function () {
            if (this.value === 'video') {
                imagesField.classList.add('hidden');
                videosField.classList.remove('hidden');
            } else {
                videosField.classList.add('hidden');
                imagesField.classList.remove('hidden');
            }
        });
    });
</script>
@endpush