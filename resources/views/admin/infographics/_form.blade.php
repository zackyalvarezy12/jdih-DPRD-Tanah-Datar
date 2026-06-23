@php $old = $infografi ?? null; @endphp

<div class="bg-white border border-gray-100 rounded-xl p-6 space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Judul <span class="text-red-500">*</span>
        </label>
        <input type="text" name="title" value="{{ old('title', $old?->title) }}" required
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
            placeholder="Judul infografis">
        @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
        <textarea name="description" id="description-editor" class="w-full">{{ old('description', $old?->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Gambar Infografis {{ $old ? '' : '*' }}
        </label>
        @if($old?->image_path)
        <div class="mb-3">
            <img src="{{ Storage::url($old->image_path) }}"
                 class="h-32 rounded-lg object-cover border border-gray-200">
            <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti</p>
        </div>
        @endif
        <input type="file" name="image_path" accept="image/*"
               {{ $old ? '' : 'required' }}
               class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WebP. Maks 5 MB</p>
        @error('image_path')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" id="is_published" name="is_published" value="1"
            {{ old('is_published', $old?->is_published) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-gray-300 text-blue-600">
        <label for="is_published" class="text-sm text-gray-700 cursor-pointer">
            Publikasikan infografis ini
        </label>
    </div>
</div>