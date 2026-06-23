@extends('layouts.admin')
@section('title', 'Buku Tamu')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-medium text-gray-900">Buku Tamu (E-Tamu)</h1>
        <p class="text-sm text-gray-500 mt-0.5">Total {{ $guestBooks->total() }} entri</p>
    </div>
</div>

<div class="bg-white border border-gray-100 rounded-xl mb-4 p-4">
    <form method="GET" class="flex gap-3">
        <select name="status"
            class="px-4 py-2 rounded-lg border border-gray-200 text-sm outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Status</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
            <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>Menunggu</option>
        </select>
        <button type="submit"
            class="bg-blue-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-blue-800 transition-colors">
            Filter
        </button>
    </form>
</div>

<div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-xs text-gray-400 bg-gray-50 border-b border-gray-100">
                <th class="text-left px-5 py-3 font-medium">Nama</th>
                <th class="text-left px-5 py-3 font-medium">Instansi</th>
                <th class="text-left px-5 py-3 font-medium">Tujuan</th>
                <th class="text-left px-5 py-3 font-medium">Tanggal</th>
                <th class="text-center px-5 py-3 font-medium">Status</th>
                <th class="text-right px-5 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guestBooks as $guest)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-900">{{ $guest->name }}</p>
                    <p class="text-xs text-gray-400">{{ $guest->email ?? '-' }}</p>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $guest->institution ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-600">{{ Str::limit($guest->purpose, 40) }}</td>
                <td class="px-5 py-3 text-xs text-gray-500">{{ $guest->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-5 py-3 text-center">
                    @if($guest->is_approved)
                        <span class="text-xs bg-green-50 text-green-700 px-2 py-0.5 rounded-full">Disetujui</span>
                    @else
                        <span class="text-xs bg-amber-50 text-amber-700 px-2 py-0.5 rounded-full">Menunggu</span>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.e-tamu.show', $guest) }}" class="text-xs text-blue-600 hover:underline">Lihat</a>
                        <form action="{{ route('admin.e-tamu.approve', $guest) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit"
                                class="text-xs {{ $guest->is_approved ? 'text-amber-600' : 'text-green-600' }} hover:underline">
                                {{ $guest->is_approved ? 'Tolak' : 'Setujui' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.e-tamu.destroy', $guest) }}" method="POST"
                              onsubmit="return confirm('Hapus data ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                    Belum ada data buku tamu
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($guestBooks->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $guestBooks->links() }}</div>
    @endif
</div>
@endsection