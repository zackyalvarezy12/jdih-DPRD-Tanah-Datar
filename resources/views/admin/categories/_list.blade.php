@php
$groupLabels = [
    'pusat'    => 'Peraturan Pusat',
    'provinsi' => 'Peraturan Provinsi',
    'daerah'   => 'Peraturan Daerah',
    'dewan'    => 'DPRD',
    'lainnya'  => 'Lainnya',
];
@endphp

@forelse($categories as $group => $items)
<div class="bg-white border border-gray-100 rounded-xl mb-4 overflow-hidden">
    <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
        <h2 class="text-sm font-medium text-gray-700">
            {{ $groupLabels[$group] ?? $group }}
        </h2>
        <span class="text-xs text-gray-400">{{ $items->count() }} kategori</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-xs text-gray-400 border-b border-gray-50">
                    <th class="text-left px-5 py-3 font-medium">Nama Kategori</th>
                    <th class="text-left px-5 py-3 font-medium">Tipe Dokumen</th>
                    <th class="text-left px-5 py-3 font-medium">Warna</th>
                    <th class="text-center px-5 py-3 font-medium">Dokumen</th>
                    <th class="text-center px-5 py-3 font-medium">Status</th>
                    <th class="text-right px-5 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $category)
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            @if($category->color)
                            <span class="w-3 h-3 rounded-full flex-shrink-0"
                                  style="background-color: {{ $category->color }}"></span>
                            @endif
                            <span class="font-medium text-gray-900">{{ $category->name }}</span>
                        </div>
                        @if($category->description)
                        <p class="text-xs text-gray-400 mt-0.5 ml-5">{{ Str::limit($category->description, 60) }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        <span class="text-xs bg-blue-50 text-blue-800 px-2 py-0.5 rounded">
                            {{ $category->document_type_label }}
                        </span>
                    </td>
                    <td class="px-5 py-3">
                        <code class="text-xs text-gray-500">{{ $category->color ?? '-' }}</code>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="font-medium text-gray-900">{{ $category->documents_count }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        @if($category->is_active)
                            <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full font-medium">Aktif</span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full font-medium">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.kategori.edit', $category) }}"
                                class="text-xs text-blue-700 hover:underline">
                                Edit
                            </a>
                            @if($category->documents_count == 0)
                            <form action="{{ route('admin.kategori.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@empty
<div class="rounded-xl border border-dashed border-gray-200 bg-white p-8 text-center">
    <p class="text-sm font-medium text-gray-700">Belum ada kategori.</p>
    <p class="mt-1 text-xs text-gray-400">Tambahkan kategori pertama melalui tombol di atas.</p>
</div>
@endforelse
