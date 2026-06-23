@extends('layouts.admin')
@section('title', 'Statistik')

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-medium text-gray-900">Statistik & Analitik</h1>
    <p class="text-sm text-gray-500 mt-0.5">Data pengunjung dan aktivitas website</p>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <p class="text-xs text-gray-500 mb-1">Pengunjung Hari Ini</p>
        <p class="text-2xl font-semibold text-gray-900">{{ number_format($summary['today']) }}</p>
        <p class="text-xs text-green-600 mt-1">IP unik</p>
    </div>
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <p class="text-xs text-gray-500 mb-1">Bulan Ini</p>
        <p class="text-2xl font-semibold text-gray-900">{{ number_format($summary['this_month']) }}</p>
        <p class="text-xs text-blue-600 mt-1">{{ now()->format('F Y') }}</p>
    </div>
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <p class="text-xs text-gray-500 mb-1">Total Pengunjung</p>
        <p class="text-2xl font-semibold text-gray-900">{{ number_format($summary['total']) }}</p>
        <p class="text-xs text-gray-400 mt-1">Sejak awal</p>
    </div>
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <p class="text-xs text-gray-500 mb-1">Total Dokumen</p>
        <p class="text-2xl font-semibold text-gray-900">{{ number_format($summary['total_docs']) }}</p>
        <p class="text-xs text-gray-400 mt-1">Dipublikasi</p>
    </div>
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <p class="text-xs text-gray-500 mb-1">Total Unduhan</p>
        <p class="text-2xl font-semibold text-gray-900">{{ number_format($summary['total_unduh']) }}</p>
        <p class="text-xs text-amber-600 mt-1">Semua dokumen</p>
    </div>
    <div class="bg-white border border-gray-100 rounded-xl p-4">
        <p class="text-xs text-gray-500 mb-1">Buku Tamu Pending</p>
        <p class="text-2xl font-semibold text-gray-900">{{ $summary['pending_tamu'] }}</p>
        <p class="text-xs text-red-500 mt-1">Menunggu persetujuan</p>
    </div>
</div>

{{-- Chart Pengunjung --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="lg:col-span-2 bg-white border border-gray-100 rounded-xl p-5">
        <h2 class="text-sm font-medium text-gray-900 mb-4">Pengunjung 30 Hari Terakhir</h2>
        <canvas id="visitorChart" height="80"></canvas>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-5">
        <h2 class="text-sm font-medium text-gray-900 mb-4">Perangkat Pengunjung</h2>
        <canvas id="deviceChart" height="160"></canvas>
        <div class="mt-4 space-y-2">
            @php
            $deviceLabels = ['desktop' => 'Desktop', 'mobile' => 'Mobile', 'tablet' => 'Tablet'];
            $deviceColors = ['desktop' => '#1B4F8A', 'mobile' => '#3B6D11', 'tablet' => '#854F0B'];
            $total = $devices->sum();
            @endphp
            @foreach($deviceLabels as $key => $label)
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-sm flex-shrink-0"
                      style="background:{{ $deviceColors[$key] }}"></span>
                <span class="flex-1 text-xs text-gray-600">{{ $label }}</span>
                <span class="text-xs font-medium text-gray-900">
                    {{ $total > 0 ? round(($devices[$key] ?? 0) / $total * 100) : 0 }}%
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Top Dokumen --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white border border-gray-100 rounded-xl p-5">
        <h2 class="text-sm font-medium text-gray-900 mb-4">Dokumen Terbanyak Diunduh</h2>
        <div class="space-y-3">
            @foreach($topDownloads as $i => $doc)
            <div class="flex items-center gap-3">
                <span class="w-6 h-6 rounded-full bg-blue-50 text-blue-800 text-xs font-medium flex items-center justify-center flex-shrink-0">
                    {{ $i + 1 }}
                </span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-gray-900 truncate">{{ $doc->title }}</p>
                    <p class="text-xs text-gray-400">{{ $doc->category->name ?? '-' }}</p>
                </div>
                <span class="text-xs font-medium text-gray-700 flex-shrink-0">
                    {{ number_format($doc->download_count) }}x
                </span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white border border-gray-100 rounded-xl p-5">
        <h2 class="text-sm font-medium text-gray-900 mb-4">Dokumen Terbanyak Dilihat</h2>
        <div class="space-y-3">
            @foreach($topViews as $i => $doc)
            <div class="flex items-center gap-3">
                <span class="w-6 h-6 rounded-full bg-green-50 text-green-800 text-xs font-medium flex items-center justify-center flex-shrink-0">
                    {{ $i + 1 }}
                </span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-gray-900 truncate">{{ $doc->title }}</p>
                    <p class="text-xs text-gray-400">{{ $doc->category->name ?? '-' }}</p>
                </div>
                <span class="text-xs font-medium text-gray-700 flex-shrink-0">
                    {{ number_format($doc->view_count) }}x
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('visitorChart'), {
    type: 'line',
    data: {
        labels: @json($labels),
        datasets: [{
            data: @json($visitors),
            borderColor: '#1B4F8A',
            backgroundColor: 'rgba(27,79,138,0.08)',
            borderWidth: 2,
            tension: 0.4,
            fill: true,
            pointRadius: 2,
            pointHoverRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f3f4f6' }, ticks: { font: { size: 10 } } },
            x: { grid: { display: false }, ticks: { font: { size: 10 }, maxTicksLimit: 10 } }
        }
    }
});

new Chart(document.getElementById('deviceChart'), {
    type: 'doughnut',
    data: {
        labels: ['Desktop', 'Mobile', 'Tablet'],
        datasets: [{
            data: [
                {{ $devices['desktop'] ?? 0 }},
                {{ $devices['mobile'] ?? 0 }},
                {{ $devices['tablet'] ?? 0 }},
            ],
            backgroundColor: ['#1B4F8A', '#3B6D11', '#854F0B'],
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush