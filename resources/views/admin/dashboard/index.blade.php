@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- HERO HEADER --}}
<div class="admin-hero-header">
    <div class="admin-hero-content">
        <div class="admin-hero-brand">
            <div class="admin-hero-logo">
                <img src="{{ asset('image/logo/Kabupaten Tanah Datar-logobase.net.svg') }}"
                     alt="Logo Kabupaten Tanah Datar"
                     class="admin-hero-logo-img">
            </div>
            <div class="admin-hero-text">
                <h1 class="admin-hero-title">Dashboard JDIH DPRD</h1>
                <p class="admin-hero-subtitle">Pantau dokumen, kelola publikasi, dan lihat statistik JDIH secara real time.</p>
                <div class="admin-hero-tagline">
                    <span class="admin-hero-tag">●</span>
                    <span>Alam Takambang Jadi Guru</span>
                    <span class="admin-hero-tag">●</span>
                </div>
            </div>
        </div>

        <div class="admin-hero-welcome">
            <div class="admin-welcome-card">
                    <div class="admin-welcome-icon">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                    </div>
                    <div class="admin-welcome-text">
                        <h3 class="admin-welcome-title">Hai, {{ auth()->user()->name }}!</h3>
                        <p class="admin-welcome-subtitle">Ringkasan aktivitas JDIH hari ini.</p>
                    </div>
                </div>
        </div>
    </div>

    <div class="admin-hero-actions">
        <a href="{{ route('admin.dokumen.create') }}" class="admin-hero-btn admin-hero-btn-primary">
            <svg viewBox="0 0 24 24" width="18" height="18">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Unggah Dokumen
        </a>

        <a href="{{ route('admin.berita.create') }}" class="admin-hero-btn admin-hero-btn-secondary">
            <svg viewBox="0 0 24 24" width="18" height="18">
                <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            Tulis Berita
        </a>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="admin-stat-grid">
    <div class="admin-stat-card green">
        <div class="admin-stat-header">
            <div class="admin-stat-icon green">
                <svg viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <span class="admin-stat-trend up">{{ \App\Models\Document::where('is_published',true)->count() }} publik</span>
        </div>
        <div class="admin-stat-value">{{ number_format(\App\Models\Document::count()) }}</div>
        <div class="admin-stat-label">Total Dokumen</div>
    </div>
    <div class="admin-stat-card blue">
        <div class="admin-stat-header">
            <div class="admin-stat-icon blue">
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
            </div>
            <span class="admin-stat-trend up">hari ini</span>
        </div>
        <div class="admin-stat-value">{{ number_format(\App\Models\PageView::whereDate('view_date',today())->distinct('ip_address')->count()) }}</div>
        <div class="admin-stat-label">Pengunjung Hari Ini</div>
        <div class="admin-stat-detail">Total: {{ number_format(\App\Models\PageView::distinct('ip_address')->count()) }} pengunjung</div>
    </div>
    <div class="admin-stat-card amber">
        <div class="admin-stat-header">
            <div class="admin-stat-icon amber">
                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </div>
            <span class="admin-stat-trend up">PDF</span>
        </div>
        <div class="admin-stat-value">{{ number_format(\App\Models\Document::sum('download_count')) }}</div>
        <div class="admin-stat-label">Total Unduhan</div>
    </div>
    <div class="admin-stat-card red">
        <div class="admin-stat-header">
            <div class="admin-stat-icon red">
                <svg viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
            </div>
            @if(\App\Models\GuestBook::where('is_approved',false)->count() > 0)
            <span class="admin-stat-trend new">{{ \App\Models\GuestBook::where('is_approved',false)->count() }} baru</span>
            @endif
        </div>
        <div class="admin-stat-value">{{ \App\Models\GuestBook::count() }}</div>
        <div class="admin-stat-label">Buku Tamu</div>
    </div>
</div>

{{-- ROW 2 --}}
<div style="display:grid;grid-template-columns:1fr 320px;gap:16px;margin-bottom:16px">

    {{-- Dokumen Terbaru --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Dokumen Terbaru</span>
            <a href="{{ route('admin.dokumen.index') }}" style="font-size:12px;color:#1B5E20;text-decoration:none">Lihat semua →</a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestDocuments as $doc)
                    <tr>
                        <td class="admin-td-primary">
                            <a href="{{ route('admin.dokumen.show', ['dokumen' => $doc]) }}"
                               style="color:inherit;text-decoration:none;hover:color:var(--admin-primary)">
                                {{ Str::limit($doc->title, 45) }}
                            </a>
                        </td>
                        <td>
                            <span class="admin-badge admin-badge-primary" style="background:{{ $doc->category->color ?? '#E8F5E9' }}20;color:{{ $doc->category->color ?? '#1B5E20' }}">
                                {{ $doc->category->name ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $doc->year ?? '-' }}</td>
                        <td>
                            @if($doc->is_published)
                                <span class="admin-badge admin-badge-success">Publik</span>
                            @else
                                <span class="admin-badge admin-badge-default">Draft</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="admin-empty" style="padding:32px;text-align:center;color:var(--admin-text-muted);font-size:13px">Belum ada dokumen</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kategori --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Sebaran Kategori</span>
            <a href="{{ route('admin.kategori.index') }}" style="font-size:12px;color:#1B5E20;text-decoration:none">Kelola</a>
        </div>
        <div class="admin-card-body" style="padding:12px">
            @php $cats = \App\Models\Category::withCount('documents')->orderByDesc('documents_count')->limit(8)->get(); @endphp
            <div style="display:flex;flex-direction:column;gap:8px">
                @foreach($cats as $cat)
                <div style="display:flex;align-items:center;gap:8px">
                    <span class="admin-color-dot" style="background-color:{{ $cat->color ?? '#1B5E20' }}"></span>
                    <span style="flex:1;font-size:12px;color:var(--admin-text-mid)">{{ Str::limit($cat->name, 24) }}</span>
                    <span style="font-size:12px;font-weight:500;color:var(--admin-text)">{{ $cat->documents_count }}</span>
                </div>
                <div class="admin-progress">
                    @php $max = $cats->max('documents_count') ?: 1; @endphp
                    <div class="admin-progress-bar" style="width:{{ round($cat->documents_count/$max*100) }}%;background:{{ $cat->color ?? '#1B5E20' }}"></div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="admin-card admin-actions-card">
    <div class="admin-card-header">
        <span class="admin-card-title">Aksi Cepat</span>
        <span class="admin-card-subtitle">Langsung mulai tugas utama JDIH</span>
    </div>
    <div class="admin-card-body">
        @php
        $shortcuts = [
            ['label'=>'Tambah Berita',   'route'=>'admin.berita.create',     'color'=>'#E3F2FD','icon_color'=>'#1565C0','icon'=>'M12 4v16m8-8H4'],
            ['label'=>'Tambah Agenda',   'route'=>'admin.agenda.create',     'color'=>'#FFF8E1','icon_color'=>'#F57F17','icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['label'=>'Upload Infografis','route'=>'admin.infografis.create','color'=>'#F3E5F5','icon_color'=>'#6A1B9A','icon'=>'M12 4v16m8-8H4'],
            ['label'=>'Kelola Buku Tamu','route'=>'admin.e-tamu.index',     'color'=>'#FFEBEE','icon_color'=>'#C62828','icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13'],
        ];
        @endphp
        <div class="admin-shortcut-grid">
            @foreach($shortcuts as $s)
            <a href="{{ route($s['route']) }}" class="admin-shortcut-box">
                <div class="admin-shortcut-icon" style="background: {{ $s['color'] }}; color: {{ $s['icon_color'] }};">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $s['icon'] }}"/>
                    </svg>
                </div>
                <span class="admin-shortcut-label" style="color: {{ $s['icon_color'] }};">{{ $s['label'] }}</span>
            </a>
            @endforeach
        </div>
    </div>
</div>

@endsection