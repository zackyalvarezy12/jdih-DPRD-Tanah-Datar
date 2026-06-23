@php $old = $kategori ?? null; @endphp

<div class="space-y-5">
    {{-- Nama --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
            Nama Kategori <span class="text-red-500">*</span>
        </label>
        <input type="text" name="name"
            value="{{ old('name', $old?->name) }}"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('name') border-red-400 @enderror"
            placeholder="cth: Peraturan Daerah">
        @error('name')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- Tipe & Kelompok --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Tipe Dokumen <span class="text-red-500">*</span>
            </label>
            <select name="document_type"
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('document_type') border-red-400 @enderror">
                @foreach([
                    'peraturan'     => 'Peraturan',
                    'monografi'     => 'Monografi Hukum',
                    'artikel'       => 'Artikel',
                    'yurisprudensi' => 'Yurisprudensi',
                    'umum'          => 'Umum',
                ] as $val => $label)
                <option value="{{ $val }}" {{ old('document_type', $old?->document_type) == $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Kelompok <span class="text-red-500">*</span>
            </label>
            <select name="group"
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('group') border-red-400 @enderror">
                @foreach([
                    'pusat'    => 'Peraturan Pusat',
                    'provinsi' => 'Peraturan Provinsi',
                    'daerah'   => 'Peraturan Daerah',
                    'dewan'    => 'DPRD',
                    'lainnya'  => 'Lainnya',
                ] as $val => $label)
                <option value="{{ $val }}" {{ old('group', $old?->group) == $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Warna & Urutan --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Warna Badge</label>
            <div class="flex gap-2 items-center">
                <input type="color"
                    name="color"
                    value="{{ old('color', $old?->color ?? '#1B4F8A') }}"
                    class="w-10 h-10 rounded-lg border border-gray-200 cursor-pointer p-0.5">
                <input type="text"
                    id="colorText"
                    value="{{ old('color', $old?->color ?? '#1B4F8A') }}"
                    class="flex-1 px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition font-mono"
                    placeholder="#1B4F8A">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Urutan Tampil</label>
            <input type="number" name="sort_order"
                value="{{ old('sort_order', $old?->sort_order ?? 0) }}"
                min="0"
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
        </div>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
        <textarea name="description" rows="3"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition resize-none"
            placeholder="Deskripsi singkat kategori ini...">{{ old('description', $old?->description) }}</textarea>
    </div>

    {{-- Status --}}
    <div class="flex items-center gap-3">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1"
            {{ old('is_active', $old?->is_active ?? true) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-gray-300 text-blue-600">
        <label for="is_active" class="text-sm text-gray-700">Kategori aktif dan tampil di publik</label>
    </div>
</div>

@push('scripts')
<script>
    // Sync color picker <-> text input
    const colorPicker = document.querySelector('input[type="color"]');
    const colorText   = document.getElementById('colorText');

    colorPicker.addEventListener('input', () => colorText.value = colorPicker.value);
    colorText.addEventListener('input', () => {
        if (/^#[0-9A-Fa-f]{6}$/.test(colorText.value)) {
            colorPicker.value = colorText.value;
        }
    });
</script>
@endpush