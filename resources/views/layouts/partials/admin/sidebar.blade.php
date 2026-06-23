<aside class="w-56 bg-white border-r border-gray-100 flex flex-col flex-shrink-0 h-full" 
       x-data="{ open: true }">

    {{-- Brand --}}
    <div class="px-4 py-4 border-b border-gray-100">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-blue-900 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm4 18H6V4h7v5h5v11z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-900 leading-tight">JDIH DPRD</p>
                <p class="text-xs text-gray-400">Kab. Tanah Datar</p>
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-2 py-3 overflow-y-auto">

        @php
        $navGroups = [
            'Utama' => [
                ['label' => 'Dashboard',  'route' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['label' => 'Statistik',  'route' => 'admin.statistics', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ],
            'Dokumen' => [
                ['label' => 'Semua Dokumen', 'route' => 'admin.dokumen.index',   'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['label' => 'Kategori',      'route' => 'admin.kategori.index',  'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z'],
            ],
            'Konten' => [
                ['label' => 'Berita',      'route' => 'admin.berita.index',     'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
                ['label' => 'Infografis',  'route' => 'admin.infografis.index', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['label' => 'Galeri',      'route' => 'admin.galeri.index',     'icon' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z'],
                ['label' => 'Agenda AKD',  'route' => 'admin.agenda.index',     'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ],
            'Halaman' => [
                ['label' => 'Halaman Tentang', 'route' => 'admin.halaman-tentang.index', 'icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ],
            'Pengunjung' => [
                ['label' => 'Buku Tamu', 'route' => 'admin.e-tamu.index', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'badge' => \App\Models\GuestBook::where('is_approved', false)->count()],
            ],
        ];
        @endphp

        @foreach($navGroups as $group => $items)
        <div class="mb-3">
            <p class="text-xs font-medium text-gray-400 uppercase tracking-wider px-2 mb-1">
                {{ $group }}
            </p>
            @foreach($items as $item)
            @php $active = request()->routeIs($item['route'] . '*'); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-2.5 px-2 py-2 rounded-lg text-xs transition-colors mb-0.5
                      {{ $active ? 'bg-blue-50 text-blue-900 font-medium' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-800' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="flex-1">{{ $item['label'] }}</span>
                @if(!empty($item['badge']) && $item['badge'] > 0)
                <span class="bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full leading-none">
                    {{ $item['badge'] }}
                </span>
                @endif
            </a>
            @endforeach
        </div>
        @endforeach
    </nav>

    {{-- User --}}
    <div class="px-2 py-3 border-t border-gray-100">
        <div class="flex items-center gap-2 px-2 py-2 rounded-lg hover:bg-gray-50">
            <div class="w-7 h-7 rounded-full bg-blue-900 text-white text-xs font-medium flex items-center justify-center flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-gray-900 truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email ?? '' }}</p>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="mt-1">
            @csrf
            <button type="submit"
                class="w-full text-left px-2 py-1.5 text-xs text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                Keluar
            </button>
        </form>
    </div>
</aside>