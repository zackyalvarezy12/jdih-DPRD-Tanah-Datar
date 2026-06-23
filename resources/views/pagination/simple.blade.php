@if($paginator->hasPages())
<nav class="flex items-center justify-between">
    @if($paginator->onFirstPage())
    <span class="px-4 py-2 rounded-lg text-sm text-gray-300 border border-gray-100 cursor-not-allowed">
        &laquo; Sebelumnya
    </span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}"
       class="px-4 py-2 rounded-lg text-sm text-gray-600 border border-gray-200 hover:bg-green-50 hover:text-green-900 transition-colors">
        &laquo; Sebelumnya
    </a>
    @endif

    @if($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}"
       class="px-4 py-2 rounded-lg text-sm text-gray-600 border border-gray-200 hover:bg-green-50 hover:text-green-900 transition-colors">
        Berikutnya &raquo;
    </a>
    @else
    <span class="px-4 py-2 rounded-lg text-sm text-gray-300 border border-gray-100 cursor-not-allowed">
        Berikutnya &raquo;
    </span>
    @endif
</nav>
@endif