@php $old = $agenda ?? null; @endphp

<div class="bg-white border border-gray-100 rounded-xl p-6 space-y-4">
    <h2 class="text-sm font-medium text-gray-900 pb-3 border-b border-gray-100">Detail Agenda</h2>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Agenda *</label>
        <input type="text" name="title" value="{{ old('title', $old?->title) }}" required
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('title') border-red-400 @enderror"
            placeholder="Nama kegiatan/agenda">
        @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Penyelenggara (AKD)</label>
            <input type="text" name="organizer" value="{{ old('organizer', $old?->organizer) }}"
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
                placeholder="cth: Komisi I, Badan Anggaran">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $old?->location) }}"
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
                placeholder="cth: Ruang Rapat Utama">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Waktu Mulai *</label>
            <input type="datetime-local" name="start_datetime"
                value="{{ old('start_datetime', $old?->start_datetime?->format('Y-m-d\TH:i')) }}" required
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Waktu Selesai</label>
            <input type="datetime-local" name="end_datetime"
                value="{{ old('end_datetime', $old?->end_datetime?->format('Y-m-d\TH:i')) }}"
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
        <select name="status"
            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
            <option value="akan_datang" {{ old('status', $old?->status ?? 'akan_datang') == 'akan_datang' ? 'selected' : '' }}>Akan Datang</option>
            <option value="berlangsung" {{ old('status', $old?->status) == 'berlangsung' ? 'selected' : '' }}>Sedang Berlangsung</option>
            <option value="selesai"     {{ old('status', $old?->status) == 'selesai'     ? 'selected' : '' }}>Selesai</option>
            <option value="gagal_verifikasi" {{ old('status', $old?->status) == 'gagal_verifikasi' ? 'selected' : '' }}>Gagal Verifikasi</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
        <div id="editor-container">
            <textarea name="description" id="description-editor"
                class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
                style="min-height:120px;" rows="6">{{ old('description', $old?->description) }}</textarea>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" id="is_published" name="is_published" value="1"
            {{ old('is_published', $old?->is_published ?? true) ? 'checked' : '' }}
            class="w-4 h-4 rounded border-gray-300 text-blue-600">
        <label for="is_published" class="text-sm text-gray-700 cursor-pointer">
            Tampilkan di halaman publik
        </label>
    </div>
</div>

@push('scripts')
@vite('resources/js/editor.js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editorElement = document.querySelector('#description-editor');
    if (!editorElement) {
        return;
    }

    window.loadClassicEditor()
        .then(ClassicEditor => {
            const currentContent = editorElement.value;

            return ClassicEditor
                .create(editorElement, {
                    toolbar: [
                        'bold', 'italic', 'underline', 'strikethrough', '|',
                        'bulletedList', 'numberedList', '|',
                        'alignment:left', 'alignment:center', 'alignment:right', '|',
                        'indent', 'outdent', '|',
                        'link', '|',
                        'undo', 'redo'
                    ],
                    language: 'id',
                    height: '200px'
                })
                .then(editor => {
                    if (currentContent) {
                        editor.setData(currentContent);
                    }
                });
        })
        .catch(error => {
            console.error('CKEditor initialization failed:', error);
        });
});
</script>
@endpush
