@extends('layouts.admin')
@section('title', 'Manajemen Agenda')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-medium text-gray-900">Agenda AKD</h1>
        <p class="text-sm text-gray-500 mt-0.5">Total {{ $agendas->total() }} agenda</p>
    </div>
    <a href="{{ route('admin.agenda.create') }}"
       class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
        + Tambah Agenda
    </a>
</div>

<div class="bg-white border border-gray-100 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-xs text-gray-400 bg-gray-50 border-b border-gray-100">
                <th class="text-left px-5 py-3 font-medium">Agenda</th>
                <th class="text-left px-5 py-3 font-medium">Penyelenggara</th>
                <th class="text-left px-5 py-3 font-medium">Waktu</th>
                <th class="text-center px-5 py-3 font-medium">Status</th>
                <th class="text-right px-5 py-3 font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agendas as $agenda)
            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-900">{{ Str::limit($agenda->title, 50) }}</p>
                    @if($agenda->location)
                    <p class="text-xs text-gray-400 mt-0.5">{{ $agenda->location }}</p>
                    @endif
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $agenda->organizer ?? '-' }}</td>
                <td class="px-5 py-3 text-xs text-gray-600">
                    {{ $agenda->start_datetime->format('d/m/Y H:i') }}
                </td>
                <td class="px-5 py-3 text-center">
                    @php
                    $statusColor = [
                        'akan_datang' => 'bg-blue-50 text-blue-700',
                        'berlangsung' => 'bg-green-50 text-green-700',
                        'selesai'     => 'bg-gray-100 text-gray-500',
                    ];
                    $statusLabel = [
                        'akan_datang' => 'Akan Datang',
                        'berlangsung' => 'Berlangsung',
                        'selesai'     => 'Selesai',
                    ];
                    @endphp
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $statusColor[$agenda->status] ?? '' }}">
                        {{ $statusLabel[$agenda->status] ?? $agenda->status }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.agenda.edit', $agenda) }}"
                           class="text-xs text-blue-700 hover:underline">Edit</a>
                        <form action="{{ route('admin.agenda.destroy', $agenda) }}" method="POST"
                              onsubmit="return confirm('Hapus agenda ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:underline">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">Belum ada agenda</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    @if($agendas->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $agendas->links() }}</div>
    @endif
</div>
@endsection