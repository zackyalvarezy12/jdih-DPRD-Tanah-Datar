@extends('layouts.admin')

@section('title', 'Notifikasi Agenda')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Notifikasi Agenda</h1>
            <button id="mark-all-read" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition duration-200">
                Tandai Semua Dibaca
            </button>
        </div>

        <div class="space-y-4">
            @forelse($notifications as $notification)
                <div class="border rounded-lg p-4 {{ $notification->is_read ? 'bg-gray-50' : 'bg-blue-50 border-blue-200' }}">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if($notification->type === 'agenda_starting')
                                        bg-green-100 text-green-800
                                    @elseif($notification->type === 'agenda_failed')
                                        bg-red-100 text-red-800
                                    @else
                                        bg-gray-100 text-gray-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $notification->type)) }}
                                </span>
                                <span class="text-sm text-gray-500">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <h3 class="font-semibold text-gray-900 mb-1">{{ $notification->title }}</h3>
                            <p class="text-gray-700">{{ $notification->message }}</p>
                            @if($notification->data && isset($notification->data['agenda_id']))
                                <div class="mt-2">
                                    <a href="{{ route('admin.agenda.edit', $notification->data['agenda_id']) }}"
                                       class="text-blue-600 hover:text-blue-800 text-sm underline">
                                        Lihat Agenda
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="flex items-center space-x-2">
                            @if(!$notification->is_read)
                                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            @endif
                            @if(!$notification->is_read)
                                <button onclick="markAsRead({{ $notification->id }})"
                                        class="text-blue-600 hover:text-blue-800 text-sm underline">
                                    Tandai Dibaca
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8">
                    <div class="text-gray-400 mb-2">
                        <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.868 12.683A17.925 17.925 0 0112 21c7.962 0 12-1.21 12-2.683m-12 2.683a17.925 17.925 0 01-7.132-8.317M12 21c4.411 0 8-4.03 8-9s-3.589-9-8-9-8 4.03-8 9a9.06 9.06 0 001.832 5.683L4 21l4.868-8.317z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500">Belum ada notifikasi</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/admin/alerts/${notificationId}/read`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

document.getElementById('mark-all-read').addEventListener('click', function() {
    fetch('/admin/alerts/mark-all-read', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
});
</script>
@endsection