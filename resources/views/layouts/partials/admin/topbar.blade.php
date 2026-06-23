<header class="h-14 bg-white border-b border-gray-100 flex items-center justify-between px-6 flex-shrink-0">
    <div>
        <h1 class="text-sm font-medium text-gray-900">@yield('title', 'Dashboard')</h1>
    </div>
    <div class="flex items-center gap-3">
        <span class="text-xs text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</span>
        <a href="{{ url('/') }}" target="_blank"
           class="text-xs text-blue-700 hover:underline flex items-center gap-1">
            Lihat Website
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
        </a>
    </div>
</header>