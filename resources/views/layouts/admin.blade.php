<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — JDIH DPRD Kab. Tanah Datar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/editor.js'])
    <link rel="stylesheet" href="{{ asset('css/jdih-admin.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('styles')
</head>
<body class="admin-body">

<div class="admin-shell">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar" id="adminSidebar">

        <div class="admin-brand">
            <div class="admin-brand-icon">
                <img src="{{ asset('image/logo/Kabupaten Tanah Datar-logobase.net.svg') }}" 
                     alt="Logo Kabupaten Tanah Datar" 
                     class="w-6 h-6 object-contain">
            </div>
            <div>
                <div class="admin-brand-name">JDIH DPRD</div>
                <div class="admin-brand-sub">Kab. Tanah Datar</div>
            </div>
        </div>

        <nav class="admin-nav">

            @php
            $counts = $adminBadgeCounts ?? [
                'pending_guests' => 0,
                'unread_contacts' => 0,
                'unread_notifications' => 0,
            ];

            $nav = [
                'Utama' => [
                    ['label'=>'Dashboard',  'route'=>'admin.dashboard',        'icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['label'=>'Statistik',  'route'=>'admin.statistics',       'icon'=>'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'badge'=>'Live','badge_color'=>'green'],
                ],
                'Dokumen' => [
                    ['label'=>'Semua Dokumen','route'=>'admin.dokumen.index',    'icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['label'=>'Kategori',     'route'=>'admin.kategori.index',   'icon'=>'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
                ],
                'Konten' => [
                    ['label'=>'Berita',       'route'=>'admin.berita.index',     'icon'=>'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
                    ['label'=>'Infografis',   'route'=>'admin.infografis.index', 'icon'=>'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['label'=>'Galeri',       'route'=>'admin.galeri.index',     'icon'=>'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z'],
                    ['label'=>'Agenda AKD',   'route'=>'admin.agenda.index',     'icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ],
                'Halaman' => [
                    ['label'=>'Halaman Tentang','route'=>'admin.halaman-tentang.index','icon'=>'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ],
                'Pengunjung' => [
                    ['label'=>'Buku Tamu',    'route'=>'admin.e-tamu.index',     'icon'=>'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                     'badge' => $counts['pending_guests'] ?: null,
                     'badge_color' => 'red'],
                    ['label'=>'Pesan Kontak', 'route'=>'admin.contact-messages.index','icon'=>'M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z M8 12h8 M12 8v8',
                     'badge' => $counts['unread_contacts'] ?: null,
                     'badge_color' => 'blue'],
                ],
                'Notifikasi' => [
                    ['label'=>'Alerts Agenda', 'route'=>'admin.alerts.index',     'icon'=>'M15 17h5l-5 5v-5zM4.868 12.683A17.925 17.925 0 0112 21c7.962 0 12-1.21 12-2.683m-12 2.683a17.925 17.925 0 01-7.132-8.317M12 21c4.411 0 8-4.03 8-9s-3.589-9-8-9-8 4.03-8 9a9.06 9.06 0 001.832 5.683L4 21l4.868-8.317z',
                     'badge' => $counts['unread_notifications'] ?: null,
                     'badge_color' => 'blue'],
                ],
            ];
            @endphp

            @foreach($nav as $section => $items)
            <div class="admin-nav-section">
                <span class="admin-nav-label">{{ $section }}</span>
                @foreach($items as $item)
                @php $active = request()->routeIs($item['route'].'*'); @endphp
                <a href="{{ route($item['route']) }}"
                   class="admin-nav-item {{ $active ? 'active' : '' }}">
                    <div class="admin-nav-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                    </div>
                    {{ $item['label'] }}
                    @if(!empty($item['badge']))
                    <span class="admin-nav-badge {{ $item['badge_color'] ?? 'red' }}">
                        {{ $item['badge'] }}
                    </span>
                    @endif
                </a>
                @endforeach
            </div>
            @endforeach
        </nav>

        <div class="admin-user">
            <div class="admin-user-row">
                <div class="admin-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <div style="flex:1;min-width:0">
                    <div class="admin-user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="admin-user-role">{{ auth()->user()->email ?? '' }}</div>
                </div>
            </div>
            <div class="admin-user-actions">
                <a href="{{ route('profile.edit') }}" class="admin-profile-btn">Pengaturan Profil</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-logout-btn">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <div id="adminSidebarOverlay" class="admin-sidebar-overlay" onclick="toggleAdminSidebar()" aria-hidden="true"></div>

    {{-- MAIN --}}
    <div class="admin-main">

        {{-- TOPBAR --}}
        <header class="admin-topbar">
            {{-- Mobile hamburger --}}
            <button type="button" onclick="toggleAdminSidebar()" id="adminHamburger" aria-label="Buka menu admin">
                <svg width="20" height="20" fill="none" stroke="var(--admin-text)" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="admin-topbar-title">
                @yield('title', 'Dashboard')
                @hasSection('breadcrumb')
                <span>/ @yield('breadcrumb')</span>
                @endif
            </div>

           {{-- Search --}}
<div class="admin-search">
    <div class="admin-search-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
    </div>
    <input type="text" id="adminSearch" placeholder="Cari dokumen, berita..."
           autocomplete="off"
           oninput="handleSearch(this.value)">
    <button type="button" class="admin-search-btn" onclick="handleSearch(document.getElementById('adminSearch').value)">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        Cari
    </button>

    {{-- Dropdown hasil search --}}
    <div id="searchDropdown"
         style="display:none;position:absolute;top:calc(100% + 8px);right:0;width:400px;max-width:90vw;
                background:#fff;border:1px solid var(--admin-border);border-radius:10px;
                box-shadow:0 8px 24px rgba(0,0,0,0.12);z-index:999;
                box-sizing:border-box;max-height:400px;overflow-y:auto">

        <div id="searchResults" style="padding:6px"></div>

        <div id="searchEmpty" style="display:none;padding:24px;text-align:center">
            <svg width="32" height="32" fill="none" stroke="#9E9E9E" viewBox="0 0 24 24" style="margin:0 auto 8px;display:block">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <p style="font-size:13px;color:#9E9E9E" id="searchEmptyText">Tidak ada hasil</p>
        </div>

        <div id="searchLoading" style="display:none;padding:16px;text-align:center;font-size:13px;color:#9E9E9E">
            Mencari...
        </div>
    </div>
</div>

        {{-- Notifikasi --}}
        <div style="position:relative;z-index:1000" id="notifWrap">
            <button class="admin-topbar-btn" id="notifBtn" onclick="toggleNotif()"
                    title="Notifikasi">
                <svg viewBox="0 0 24 24" stroke-width="2">
                    <path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0"/>
                </svg>
                <span class="admin-notif-dot" id="notifDot"
                    style="{{ ($adminBadgeCounts['pending_guests'] ?? 0) > 0 ? '' : 'display:none' }}">
                </span>
            </button>

            {{-- Dropdown Notifikasi --}}
            <div id="notifDropdown"
                style="display:none;position:absolute;top:calc(100% + 8px);right:0;width:320px;max-width:90vw;
                        background:#fff;border:1px solid var(--admin-border);border-radius:10px;
                        box-shadow:0 8px 24px rgba(0,0,0,0.12);z-index:1001;overflow:hidden">

                <div style="padding:12px 16px;border-bottom:1px solid var(--admin-border);
                            display:flex;align-items:center;justify-content:space-between">
                    <span style="font-size:13px;font-weight:600;color:var(--admin-text)">Notifikasi</span>
                    <span id="notifCount" style="font-size:11px;background:#FFEBEE;color:#C62828;
                        padding:2px 8px;border-radius:10px;font-weight:500"></span>
                </div>

                <div id="notifList" style="max-height:320px;overflow-y:auto">
                    <div style="padding:24px;text-align:center;font-size:13px;color:#9E9E9E">
                        Memuat...
                    </div>
                </div>

                <div style="padding:10px 16px;border-top:1px solid var(--admin-border);text-align:center">
                    <a href="{{ route('admin.alerts.index') }}"
                    style="font-size:12px;color:var(--admin-primary);text-decoration:none;font-weight:500">
                        Lihat semua notifikasi →
                    </a>
                </div>
            </div>
        </div>

            <div class="admin-date-badge">
                {{ now()->translatedFormat('d M Y') }}
            </div>

            <a href="{{ url('/') }}" target="_blank" class="admin-topbar-btn" title="Lihat Website">
                <svg viewBox="0 0 24 24" stroke-width="2">
                    <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/>
                    <polyline points="15 3 21 3 21 9"/>
                    <line x1="10" y1="14" x2="21" y2="3"/>
                </svg>
            </a>
        </header>

        {{-- CONTENT --}}
        <main class="admin-content">

            @if(session('success'))
            <div class="admin-alert admin-alert-success">
                <svg viewBox="0 0 24 24" stroke-width="2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="admin-alert admin-alert-error">
                <svg viewBox="0 0 24 24" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<div id="adminCrudModal"
     class="fixed inset-0 z-[1300] hidden items-center justify-center bg-slate-950/50 px-4 py-6"
     aria-hidden="true">
    <div class="absolute inset-0" data-admin-crud-close></div>
    <div class="relative flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-xl bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <div>
                <h2 id="adminCrudModalTitle" class="text-base font-semibold text-gray-900">Form Admin</h2>
                <p class="text-xs text-gray-500">Simpan data tanpa berpindah halaman.</p>
            </div>
            <button type="button"
                    id="adminCrudModalClose"
                    class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700"
                    aria-label="Tutup modal">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div id="adminCrudModalAlert" class="hidden mx-5 mt-4 rounded-lg border px-4 py-3 text-sm"></div>
        <div id="adminCrudModalBody" class="overflow-y-auto px-5 py-5"></div>
    </div>
</div>

@stack('scripts')
<script>
// ═════════════════════════════════════════════════════════════
// ADMIN INITIALIZATION - Simple and safe
// ═════════════════════════════════════════════════════════════

document.addEventListener('DOMContentLoaded', function() {
    // Ensure sidebar starts closed
    const sidebar = document.getElementById('adminSidebar');
    if (sidebar) {
        sidebar.classList.remove('open');
    }
});

// Toggle admin sidebar
function toggleAdminSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    if (sidebar) {
        sidebar.classList.toggle('open');
    }
}

// Handle search input with debounce
function handleSearch(query) {
    const dropdown = document.getElementById('searchDropdown');
    const results = document.getElementById('searchResults');
    const empty = document.getElementById('searchEmpty');
    const loading = document.getElementById('searchLoading');
    const emptyText = document.getElementById('searchEmptyText');
    
    // Clear previous timeout
    if (searchTimeout) clearTimeout(searchTimeout);
    
    // Hide dropdown if query is empty
    if (query.length < 2) {
        dropdown.style.display = 'none';
        return;
    }
    
    // Show dropdown and loading
    dropdown.style.display = 'block';
    results.style.display = 'none';
    empty.style.display = 'none';
    loading.style.display = 'block';
    
    // Debounce search request (300ms)
    searchTimeout = setTimeout(() => {
        fetchSearchResults(query);
    }, 300);
}

// Fetch search results from server
async function fetchSearchResults(query) {
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const response = await fetch(`/admin/search?q=${encodeURIComponent(query)}`, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            credentials: 'include'
        });
        const data = await response.json();
        
        displaySearchResults(data);
    } catch (error) {
        console.error('Search error:', error);
        showSearchError('Terjadi kesalahan saat mencari: ' + error.message);
    }
}

// Display search results in dropdown
function displaySearchResults(data) {
    const dropdown = document.getElementById('searchDropdown');
    const results = document.getElementById('searchResults');
    const empty = document.getElementById('searchEmpty');
    const loading = document.getElementById('searchLoading');
    const emptyText = document.getElementById('searchEmptyText');
    
    loading.style.display = 'none';
    
    if (!data.results || data.results.length === 0) {
        results.style.display = 'none';
        empty.style.display = 'block';
        emptyText.textContent = `Tidak ada hasil untuk "${data.query}"`;
        return;
    }
    
    // Build results HTML
    let html = '';
    data.results.forEach(item => {
        html += `
            <a href="${item.url}" class="search-result-item" style="
                display:flex;align-items:center;gap:12px;padding:10px 12px;
                text-decoration:none;border-radius:8px;margin:4px;
                transition:background 0.2s">
                <div style="
                    width:36px;height:36px;border-radius:8px;
                    background:${item.color}15;color:${item.color};
                    display:flex;align-items:center;justify-content:center;
                    flex-shrink:0">
                    ${getSearchIcon(item.type)}
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:500;color:var(--admin-text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                        ${escapeHtml(item.title)}
                    </div>
                    <div style="font-size:11px;color:#9E9E9E;margin-top:2px">
                        <span style="background:${item.color}20;color:${item.color};padding:2px 6px;border-radius:4px;font-size:10px">
                            ${item.type}
                        </span>
                        ${item.sub ? `<span style="margin-left:6px">${escapeHtml(item.sub)}</span>` : ''}
                    </div>
                </div>
            </a>
        `;
    });
    
    results.innerHTML = html;
    results.style.display = 'block';
    empty.style.display = 'none';
}

// Show search error message
function showSearchError(message) {
    const dropdown = document.getElementById('searchDropdown');
    const results = document.getElementById('searchResults');
    const empty = document.getElementById('searchEmpty');
    const loading = document.getElementById('searchLoading');
    const emptyText = document.getElementById('searchEmptyText');
    
    loading.style.display = 'none';
    results.style.display = 'none';
    empty.style.display = 'block';
    emptyText.textContent = message;
    dropdown.style.display = 'block';
}

// Get icon for search result type
function getSearchIcon(type) {
    const icons = {
        'Dokumen': '<svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
        'Berita': '<svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>',
        'Kategori': '<svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>',
        'Buku Tamu': '<svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
    };
    return icons[type] || '<svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>';
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Toggle notification dropdown
function toggleNotif() {
    const dropdown = document.getElementById('notifDropdown');
    const isVisible = dropdown.style.display === 'block';
    
    if (!isVisible) {
        loadNotifications();
    }
    
    dropdown.style.display = isVisible ? 'none' : 'block';
}

// Load notifications from server
async function loadNotifications() {
    const list = document.getElementById('notifList');
    const count = document.getElementById('notifCount');
    
    list.innerHTML = '<div style="padding:24px;text-align:center;font-size:13px;color:#9E9E9E">Memuat...</div>';
    
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const response = await fetch('/admin/notifications', {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            credentials: 'include'
        });
        
        if (!response.ok) {
            throw new Error('Network response was not ok: ' + response.status);
        }
        
        const data = await response.json();
        displayNotifications(data);
    } catch (error) {
        console.error('Notification error:', error);
        list.innerHTML = '<div style="padding:24px;text-align:center;font-size:13px;color:#C62828">Gagal memuat notifikasi: ' + error.message + '</div>';
    }
}

// Display notifications in dropdown
function displayNotifications(data) {
    const list = document.getElementById('notifList');
    const count = document.getElementById('notifCount');
    
    // Update count badge
    count.textContent = data.total_unread > 0 ? data.total_unread : '';
    count.style.display = data.total_unread > 0 ? 'inline' : 'none';
    
    // Update dot indicator
    const dot = document.getElementById('notifDot');
    if (dot) dot.style.display = data.total_unread > 0 ? 'block' : 'none';
    
    if (!data.notifications || data.notifications.length === 0) {
        list.innerHTML = '<div style="padding:24px;text-align:center;font-size:13px;color:#9E9E9E">Tidak ada notifikasi</div>';
        return;
    }
    
    let html = '';
    data.notifications.forEach(item => {
        html += `
            <a href="${item.url}" style="
                display:block;padding:12px 16px;border-bottom:1px solid var(--admin-border);
                text-decoration:none;transition:background 0.2s" class="notif-item">
                <div style="display:flex;gap:12px;align-items:flex-start">
                    <div style="
                        width:32px;height:32px;border-radius:8px;flex-shrink:0;
                        background:${item.color}15;color:${item.color};
                        display:flex;align-items:center;justify-content:center">
                        ${getNotifIcon(item.type)}
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="font-size:13px;font-weight:500;color:var(--admin-text)">
                            ${escapeHtml(item.title)}
                        </div>
                        <div style="font-size:12px;color:#616161;margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            ${escapeHtml(item.message)}
                        </div>
                        <div style="font-size:11px;color:#9E9E9E;margin-top:4px">
                            ${item.time}
                        </div>
                    </div>
                    ${!item.read ? '<div style="width:8px;height:8px;border-radius:50%;background:#C62828;flex-shrink:0;margin-top:4px"></div>' : ''}
                </div>
            </a>
        `;
    });
    
    list.innerHTML = html;
}

// Get icon for notification type
function getNotifIcon(type) {
    const icons = {
        'guest': '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
        'document': '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
        'statistic': '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>',
        'alert': '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>',
        'contact': '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
    };
    return icons[type] || '<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>';
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    // Search dropdown
    const searchWrap = document.querySelector('.admin-search');
    const searchDropdown = document.getElementById('searchDropdown');
    if (searchWrap && !searchWrap.contains(e.target)) {
        searchDropdown.style.display = 'none';
    }
    
    // Notification dropdown
    const notifWrap = document.getElementById('notifWrap');
    const notifDropdown = document.getElementById('notifDropdown');
    const notifBtn = document.getElementById('notifBtn');
    if (notifWrap && !notifWrap.contains(e.target)) {
        notifDropdown.style.display = 'none';
    }
});

// Auto hide alert
setTimeout(() => {
    document.querySelectorAll('.admin-alert').forEach(el => {
        el.style.transition = 'opacity 0.4s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 400);
    });
}, 4000);

// Close sidebar with Escape key for mobile
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const sidebar = document.getElementById('adminSidebar');
        if (sidebar && sidebar.classList.contains('open')) {
            toggleAdminSidebar();
        }
    }
});

// Global admin create/edit modal.
(() => {
    const modal = document.getElementById('adminCrudModal');
    const modalTitle = document.getElementById('adminCrudModalTitle');
    const modalBody = document.getElementById('adminCrudModalBody');
    const modalAlert = document.getElementById('adminCrudModalAlert');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (!modal || !modalBody) {
        return;
    }

    function isCrudModalUrl(url) {
        return url.origin === window.location.origin
            && /^\/admin\/.+\/create$/.test(url.pathname)
            || (url.origin === window.location.origin && /^\/admin\/.+\/[^\/]+\/edit$/.test(url.pathname));
    }

    function showModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
    }

    function destroyEditors() {
        const form = modalBody.querySelector('form');
        if (!form || !form.__adminEditors) {
            return;
        }

        form.__adminEditors.forEach((editor) => {
            if (editor && typeof editor.destroy === 'function') {
                editor.destroy().catch(() => {});
            }
        });
        form.__adminEditors = [];
    }

    function closeModal() {
        destroyEditors();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        modalBody.innerHTML = '';
        hideModalAlert();
    }

    function showModalAlert(message, type = 'error') {
        modalAlert.className = 'mx-5 mt-4 rounded-lg border px-4 py-3 text-sm ' + (
            type === 'success'
                ? 'border-green-100 bg-green-50 text-green-700'
                : 'border-red-100 bg-red-50 text-red-700'
        );
        modalAlert.textContent = message;
        modalAlert.classList.remove('hidden');
    }

    function hideModalAlert() {
        modalAlert.classList.add('hidden');
        modalAlert.textContent = '';
    }

    function showPageToast(message, type = 'success') {
        const existing = document.getElementById('adminAjaxToast');
        if (existing) {
            existing.remove();
        }

        const toast = document.createElement('div');
        toast.id = 'adminAjaxToast';
        toast.className = 'admin-alert ' + (type === 'success' ? 'admin-alert-success' : 'admin-alert-error');
        toast.style.marginBottom = '16px';
        toast.innerHTML = `<span>${escapeHtml(message)}</span>`;

        const content = document.querySelector('.admin-content');
        content?.prepend(toast);

        window.setTimeout(() => {
            toast.style.transition = 'opacity 0.4s';
            toast.style.opacity = '0';
            window.setTimeout(() => toast.remove(), 400);
        }, 3000);
    }

    async function refreshAdminContent() {
        const response = await fetch(window.location.href, {
            headers: {
                'Accept': 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'include',
        });

        if (!response.ok) {
            return false;
        }

        const parser = new DOMParser();
        const doc = parser.parseFromString(await response.text(), 'text/html');
        const nextContent = doc.querySelector('.admin-content');
        const currentContent = document.querySelector('.admin-content');

        if (!nextContent || !currentContent) {
            return false;
        }

        currentContent.innerHTML = nextContent.innerHTML;
        document.dispatchEvent(new CustomEvent('admin:content-refreshed'));

        return true;
    }

    function extractFormPage(html, sourceUrl) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const form = doc.querySelector('main.admin-content form');
        const title = doc.querySelector('main.admin-content h1')?.textContent?.trim()
            || doc.querySelector('title')?.textContent?.split('—')[0]?.trim()
            || 'Form Admin';

        if (!form) {
            return null;
        }

        form.dataset.adminAjaxForm = 'true';
        form.querySelectorAll('a[href]').forEach((link) => {
            const href = link.getAttribute('href') || '';
            if (href.includes('/admin/')) {
                link.dataset.adminModalCancel = 'true';
            }
        });

        return {
            title,
            formHtml: form.outerHTML,
            finalUrl: sourceUrl,
        };
    }

    async function openCrudModal(url) {
        showModal();
        hideModalAlert();
        modalTitle.textContent = 'Memuat form...';
        modalBody.innerHTML = '<div class="py-10 text-center text-sm text-gray-500">Memuat form...</div>';

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'include',
            });

            if (!response.ok) {
                throw new Error('Form gagal dimuat.');
            }

            const page = extractFormPage(await response.text(), response.url);
            if (!page) {
                window.location.href = url;
                return;
            }

            renderModalForm(page);
        } catch (error) {
            showModalAlert(error.message || 'Form gagal dimuat.');
        }
    }

    function renderModalForm(page) {
        destroyEditors();
        modalTitle.textContent = page.title;
        modalBody.innerHTML = page.formHtml;
        const form = modalBody.querySelector('form');

        if (!form) {
            return;
        }

        form.dataset.currentUrl = page.finalUrl;
        form.addEventListener('submit', submitModalForm);
        initializeModalBehaviors(form);
    }

    async function initializeModalBehaviors(form) {
        const pdfFile = form.querySelector('#pdf_file');
        const fileInfo = form.querySelector('#file-info');
        const uploadArea = form.querySelector('#upload-area');
        if (pdfFile && fileInfo && uploadArea) {
            uploadArea.addEventListener('click', () => pdfFile.click());
            pdfFile.addEventListener('change', function() {
                if (this.files.length > 0) {
                    const file = this.files[0];
                    const size = (file.size / (1024 * 1024)).toFixed(2);
                    fileInfo.textContent = `${file.name} (${size} MB)`;
                    fileInfo.classList.remove('hidden');
                    uploadArea.classList.add('border-blue-400', 'bg-blue-50');
                }
            });
        }

        const galleryType = form.querySelector('#gallery-type');
        const galleryImages = form.querySelector('#gallery-images-field');
        const galleryVideos = form.querySelector('#gallery-videos-field');
        if (galleryType && galleryImages && galleryVideos) {
            galleryType.addEventListener('change', function() {
                galleryImages.classList.toggle('hidden', this.value === 'video');
                galleryVideos.classList.toggle('hidden', this.value !== 'video');
            });
        }

        const editors = [];
        const editorTargets = form.querySelectorAll('textarea#content-editor, textarea#description-editor');
        if (editorTargets.length && window.loadClassicEditor) {
            try {
                const ClassicEditor = await window.loadClassicEditor();
                for (const target of editorTargets) {
                    if (target.dataset.editorReady) {
                        continue;
                    }

                    const editor = await ClassicEditor.create(target, {
                        toolbar: [
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'bulletedList', 'numberedList', '|',
                            'alignment:left', 'alignment:center', 'alignment:right', '|',
                            'indent', 'outdent', '|',
                            'link', '|',
                            'undo', 'redo'
                        ],
                        language: 'id',
                    });
                    target.dataset.editorReady = 'true';
                    editors.push(editor);
                }
            } catch (error) {
                console.error('CKEditor initialization failed:', error);
            }
        }

        form.__adminEditors = editors;
    }

    async function submitModalForm(event) {
        event.preventDefault();
        const form = event.currentTarget;

        if (!form.reportValidity()) {
            return;
        }

        hideModalAlert();

        if (form.__adminEditors) {
            form.__adminEditors.forEach((editor) => {
                if (editor && typeof editor.updateSourceElement === 'function') {
                    editor.updateSourceElement();
                }
            });
        }

        const submitButton = form.querySelector('[type="submit"]');
        const originalText = submitButton?.textContent;
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Menyimpan...';
        }

        try {
            const response = await fetch(form.action, {
                method: form.method || 'POST',
                headers: {
                    'Accept': 'text/html',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'include',
                body: new FormData(form),
            });

            const html = await response.text();
            const page = extractFormPage(html, response.url);
            const currentUrl = new URL(form.dataset.currentUrl || window.location.href, window.location.origin);
            const finalUrl = new URL(response.url, window.location.origin);

            if (!response.ok) {
                throw new Error('Data gagal disimpan.');
            }

            if (page && finalUrl.pathname === currentUrl.pathname) {
                renderModalForm(page);
                showModalAlert('Periksa kembali data yang ditandai.', 'error');
                return;
            }

            closeModal();

            if (await refreshAdminContent()) {
                showPageToast('Data berhasil disimpan.');
                return;
            }

            window.location.reload();
        } catch (error) {
            showModalAlert(error.message || 'Data gagal disimpan.');
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            }
        }
    }

    document.addEventListener('click', (event) => {
        const cancelLink = event.target.closest('[data-admin-modal-cancel]');
        if (cancelLink && modal.contains(cancelLink)) {
            event.preventDefault();
            closeModal();
            return;
        }

        const link = event.target.closest('a[href]');
        if (!link || link.target === '_blank' || event.defaultPrevented) {
            return;
        }

        const url = new URL(link.href, window.location.origin);
        if (!isCrudModalUrl(url)) {
            return;
        }

        event.preventDefault();
        openCrudModal(url.href);
    });

    document.getElementById('adminCrudModalClose')?.addEventListener('click', closeModal);
    modal.querySelector('[data-admin-crud-close]')?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
})();
</script>
</body>
</html>
