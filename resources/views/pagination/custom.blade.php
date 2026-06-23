@if($paginator->hasPages())
<nav class="flex items-center justify-between" aria-label="Pagination">

    {{-- Info --}}
    <p class="text-sm text-gray-500 hidden sm:block">
        Halaman <span class="font-medium text-gray-900">{{ $paginator->currentPage() }}</span>
        dari <span class="font-medium text-gray-900">{{ $paginator->lastPage() }}</span>
        &nbsp;·&nbsp;
        Total <span class="font-medium text-gray-900">{{ number_format($paginator->total()) }}</span> data
    </p>

    {{-- Tombol --}}
    <div class="flex items-center gap-1">

        {{-- Prev --}}
        @if($paginator->onFirstPage())
        <span class="px-3 py-2 rounded-lg text-sm text-gray-300 border border-gray-100 cursor-not-allowed">
            &laquo;
        </span>
        @else
        <a href="{{ $paginator->previousPageUrl() }}"
           class="px-3 py-2 rounded-lg text-sm text-gray-600 border border-gray-200 hover:bg-green-50 hover:text-green-900 hover:border-green-300 transition-colors">
            &laquo;
        </a>
        @endif

        {{-- Nomor halaman --}}
        @foreach($elements as $element)
            @if(is_string($element))
            <span class="px-3 py-2 rounded-lg text-sm text-gray-400">{{ $element }}</span>
            @endif

            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $paginator->currentPage())
                    <span class="px-3 py-2 rounded-lg text-sm font-medium bg-green-900 text-white">
                        {{ $page }}
                    </span>
                    @else
                    <a href="{{ $url }}"
                       class="px-3 py-2 rounded-lg text-sm text-gray-600 border border-gray-200 hover:bg-green-50 hover:text-green-900 hover:border-green-300 transition-colors">
                        {{ $page }}
                    </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           class="px-3 py-2 rounded-lg text-sm text-gray-600 border border-gray-200 hover:bg-green-50 hover:text-green-900 hover:border-green-300 transition-colors">
            &raquo;
        </a>
        @else
        <span class="px-3 py-2 rounded-lg text-sm text-gray-300 border border-gray-100 cursor-not-allowed">
            &raquo;
        </span>
        @endif
    </div>
</nav>
@endif