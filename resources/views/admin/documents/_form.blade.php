@php $old = $dokumen ?? null; @endphp

<div class="space-y-5">

    {{-- SECTION: Informasi Dokumen --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">
            Informasi Dokumen
        </h2>
        <div class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Judul Dokumen <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title"
                    value="{{ old('title', $old?->title) }}"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('title') border-red-400 @enderror"
                    placeholder="cth: Peraturan Daerah Kabupaten Tanah Datar Nomor 3 Tahun 2025">
                @error('title')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select name="category_id"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('category_id') border-red-400 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @php
                        $groupLabels = [
                            'pusat'    => 'Peraturan Pusat',
                            'provinsi' => 'Peraturan Provinsi',
                            'daerah'   => 'Peraturan Daerah',
                            'dewan'    => 'DPRD',
                            'lainnya'  => 'Lainnya',
                        ];
                        @endphp
                        @foreach($categories as $group => $cats)
                            <optgroup label="{{ $groupLabels[$group] ?? $group }}">
                                @foreach($cats as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $old?->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('category_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Dokumen</label>
                    <input type="text" name="document_number"
                        value="{{ old('document_number', $old?->document_number) }}"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="cth: 3/2025">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tahun</label>
                    <input type="number" name="year"
                        value="{{ old('year', $old?->year) }}"
                        min="1945" max="{{ date('Y') + 1 }}"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="{{ date('Y') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Ditetapkan</label>
                    <input type="date" name="date_issued"
                        value="{{ old('date_issued', $old?->date_issued?->format('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Berlaku</label>
                    <input type="date" name="date_effective"
                        value="{{ old('date_effective', $old?->date_effective?->format('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Sumber / Lembaga Penerbit</label>
                    <input type="text" name="source"
                        value="{{ old('source', $old?->source) }}"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
                        placeholder="cth: DPRD Kab. Tanah Datar">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Status Dokumen</label>
                    <select name="status"
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="aktif"   {{ old('status', $old?->status ?? 'aktif') == 'aktif'   ? 'selected' : '' }}>Aktif</option>
                        <option value="dicabut" {{ old('status', $old?->status)            == 'dicabut' ? 'selected' : '' }}>Dicabut</option>
                        <option value="diubah"  {{ old('status', $old?->status)            == 'diubah'  ? 'selected' : '' }}>Diubah</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Abstrak / Ringkasan</label>
                <textarea name="abstract" rows="4"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition resize-none"
                    placeholder="Ringkasan isi dokumen...">{{ old('abstract', $old?->abstract) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Tags <span class="text-gray-400 font-normal">(pisahkan dengan koma)</span>
                </label>
                <input type="text" name="tags"
                    value="{{ old('tags', $old ? implode(', ', $old->tags ?? []) : '') }}"
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition"
                    placeholder="cth: perda, 2025, anggaran">
            </div>
        </div>
    </div>

    {{-- SECTION: Kelengkapan Administrasi --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">
            Kelengkapan Administrasi <span class="text-gray-400 font-normal text-xs">(Wajib)</span>
        </h2>
        <div class="space-y-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tempat Penetapan <span class="text-red-500">*</span></label>
                <input type="text" name="place_of_establishment"
                    value="{{ old('place_of_establishment', $old?->place_of_establishment) }}"
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('place_of_establishment') border-red-400 @enderror"
                    placeholder="cth: Batusangkar">
                @error('place_of_establishment')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-400 mt-1">Lokasi tempat dokumen ditetapkan</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Pejabat Penandatangan <span class="text-red-500">*</span></label>
                <input type="text" name="signing_official"
                    value="{{ old('signing_official', $old?->signing_official) }}"
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('signing_official') border-red-400 @enderror"
                    placeholder="cth: Ketua DPRD / Sekretaris Dewan">
                @error('signing_official')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-400 mt-1">Nama dan jabatan pejabat yang menandatangani dokumen</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Lembaran Daerah <span class="text-red-500">*</span></label>
                <input type="text" name="regional_gazette_number"
                    value="{{ old('regional_gazette_number', $old?->regional_gazette_number) }}"
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500 transition @error('regional_gazette_number') border-red-400 @enderror"
                    placeholder="cth: Lembaran Daerah Nomor 5 Tahun 2025">
                @error('regional_gazette_number')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-400 mt-1">Untuk Perda/Perbup - nomor dalam Lembaran Daerah atau Tambahan Lembaran Daerah</p>
            </div>
        </div>
    </div>

    {{-- SECTION: Upload PDF --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">
            File PDF Dokumen
        </h2>

        @if($old?->file_path)
        {{-- Info file existing --}}
        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-lg border border-green-100 mb-4">
            <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-900">{{ $old->file_original_name }}</p>
                <p class="text-xs text-gray-500">{{ $old->file_size_human }}</p>
            </div>
            <span class="text-xs text-green-700 bg-green-100 px-2 py-0.5 rounded">Sudah ada</span>
        </div>
        <p class="text-xs text-gray-500 mb-3">Unggah file baru hanya jika ingin mengganti PDF yang ada.</p>
        @endif

        {{-- Upload area --}}
        <div id="upload-area"
             class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-colors"
             onclick="document.getElementById('pdf_file').click()">
            <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            <p class="text-sm text-gray-600 font-medium">Klik untuk pilih file PDF</p>
            <p class="text-xs text-gray-400 mt-1">Maks. 20 MB · Format PDF saja</p>
            <div id="file-info" class="hidden mt-3 text-sm text-blue-700 font-medium"></div>
        </div>

        <input type="file" id="pdf_file" name="pdf_file"
               accept=".pdf"
               class="hidden"
               {{ $old ? '' : 'required' }}>

        @error('pdf_file')
            <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    {{-- SECTION: Publikasi --}}
    <div class="bg-white border border-gray-100 rounded-xl p-6">
        <h2 class="text-sm font-medium text-gray-900 mb-4 pb-3 border-b border-gray-100">Publikasi</h2>
        <div class="flex items-center gap-3">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" id="is_published" name="is_published" value="1"
                {{ old('is_published', $old?->is_published) ? 'checked' : '' }}
                class="w-4 h-4 rounded border-gray-300 text-blue-600">
            <div>
                <label for="is_published" class="text-sm font-medium text-gray-700 cursor-pointer">
                    Publikasikan dokumen ini
                </label>
                <p class="text-xs text-gray-400">Dokumen akan tampil di halaman publik</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('pdf_file').addEventListener('change', function() {
    const info = document.getElementById('file-info');
    if (this.files.length > 0) {
        const file = this.files[0];
        const size = (file.size / (1024 * 1024)).toFixed(2);
        info.textContent = file.name + ' (' + size + ' MB)';
        info.classList.remove('hidden');
        document.getElementById('upload-area').classList.add('border-blue-400', 'bg-blue-50');
    }
});
</script>
@endpush