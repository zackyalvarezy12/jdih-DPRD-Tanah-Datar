@extends('layouts.public')
@section('title', 'Grafik Statistik — JDIH DPRD Kabupaten Tanah Datar')

@section('content')
{{-- Header --}}
<div class="bg-slate-50 border-b border-slate-200 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3 mb-2">
            <svg class="w-8 h-8 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <h1 class="text-2xl md:text-3xl font-semibold text-slate-900">Grafik Statistik Produk Hukum</h1>
        </div>
        <p class="text-slate-600 text-sm md:text-base">Data visual perkembangan produk legislasi DPRD Kabupaten Tanah Datar</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($totalDokumen) }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Dokumen</p>
        </div>
        
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($totalUnduhan) }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Unduhan</p>
        </div>
        
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $perKategori->count() }}</p>
            <p class="text-sm text-gray-500 mt-1">Kategori Aktif</p>
        </div>
        
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-3">
                <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $perTahun->count() }}</p>
            <p class="text-sm text-gray-500 mt-1">Tahun Tercakup</p>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        {{-- Chart: Dokumen per Tahun --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Dokumen Hukum per Tahun</h2>
                    <p class="text-sm text-gray-500 mt-1">Tren tahunan produk hukum</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
            </div>
            <div class="relative">
                <canvas id="chartTahun" height="280"></canvas>
            </div>
        </div>

        {{-- Chart: Sebaran per Kategori --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">Sebaran per Kategori</h2>
                    <p class="text-sm text-gray-500 mt-1">Proporsi berdasarkan jenis</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                    </svg>
                </div>
            </div>
            <div class="relative flex items-center justify-center">
                <canvas id="chartKategori" height="280"></canvas>
            </div>
        </div>
    </div>

    {{-- Table: Rincian per Kategori --}}
    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Rincian per Kategori</h2>
                <p class="text-sm text-gray-500 mt-1">Detail jumlah dokumen per kategori</p>
            </div>
            <div class="text-sm text-gray-500">
                {{ $perKategori->sum('documents_count') }} total
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="text-left px-6 py-4 font-medium text-gray-600">Kategori</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-600">Kelompok</th>
                        <th class="text-center px-6 py-4 font-medium text-gray-600">Jumlah</th>
                        <th class="text-left px-6 py-4 font-medium text-gray-600">Proporsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perKategori as $index => $cat)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="w-3 h-3 rounded-full flex-shrink-0"
                                      style="background-color: {{ $cat->color ?? '#6B7280' }}"></span>
                                <span class="font-medium text-gray-900">{{ $cat->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                {{ $cat->group_label ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold text-gray-900">{{ number_format($cat->documents_count) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="flex-1 bg-gray-100 rounded-full h-2 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500"
                                         style="width: {{ $totalDokumen > 0 ? round($cat->documents_count / $totalDokumen * 100) : 0 }}%;
                                                background-color: {{ $cat->color ?? '#6B7280' }}">
                                    </div>
                                </div>
                                <span class="text-sm font-medium text-gray-600 w-12 text-right">
                                    {{ $totalDokumen > 0 ? round($cat->documents_count / $totalDokumen * 100) : 0 }}%
                                </span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chart Tahun - Bar Chart dengan gradient
    const ctxTahun = document.getElementById('chartTahun').getContext('2d');
    const gradientTahun = ctxTahun.createLinearGradient(0, 0, 0, 280);
    gradientTahun.addColorStop(0, '#16A34A');
    gradientTahun.addColorStop(1, '#15803D');
    
    new Chart(ctxTahun, {
        type: 'bar',
        data: {
            labels: @json($perTahun->pluck('year')),
            datasets: [{
                label: 'Jumlah Dokumen',
                data: @json($perTahun->pluck('total')),
                backgroundColor: gradientTahun,
                borderRadius: 8,
                borderSkipped: false,
                barThickness: 24,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1F2937',
                    titleFont: { size: 13, weight: '600' },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#F3F4F6', drawBorder: false },
                    ticks: {
                        font: { size: 11 },
                        color: '#6B7280',
                        stepSize: 1,
                        callback: function(value) {
                            return value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { size: 11 },
                        color: '#6B7280'
                    }
                }
            }
        }
    });

    // Chart Kategori - Doughnut Chart
    const ctxKategori = document.getElementById('chartKategori').getContext('2d');
    new Chart(ctxKategori, {
        type: 'doughnut',
        data: {
            labels: @json($perKategori->take(8)->pluck('name')),
            datasets: [{
                data: @json($perKategori->take(8)->pluck('documents_count')),
                backgroundColor: @json($perKategori->take(8)->pluck('color')->map(fn($c) => $c ?? '#6B7280')),
                borderWidth: 3,
                borderColor: '#FFFFFF',
                hoverBorderWidth: 0,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { size: 11 },
                        color: '#374151',
                        padding: 16,
                        usePointStyle: true,
                        pointStyle: 'circle',
                    }
                },
                tooltip: {
                    backgroundColor: '#1F2937',
                    titleFont: { size: 13, weight: '600' },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((context.raw / total) * 100);
                            return context.label + ': ' + context.raw.toLocaleString('id-ID') + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush