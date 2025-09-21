@if ($paginator->hasPages())
<nav class="flex items-center space-x-2">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
    <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded">Prev</span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1 text-white bg-blue-600 rounded hover:bg-blue-700">Prev</a>
    @endif

    {{-- Page Numbers --}}
    @foreach ($elements as $element)
    @if (is_string($element))
    <span class="px-3 py-1 text-gray-400">{{ $element }}</span>
    @endif

    @if (is_array($element))
    @foreach ($element as $page => $url)
    @if ($page == $paginator->currentPage())
    <span class="px-3 py-1 text-white bg-blue-600 rounded">{{ $page }}</span>
    @else
    <a href="{{ $url }}" class="px-3 py-1 text-gray-700 bg-gray-200 rounded hover:bg-gray-300">{{ $page }}</a>
    @endif
    @endforeach
    @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1 text-white bg-blue-600 rounded hover:bg-blue-700">Next</a>
    @else
    <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded">Next</span>
    @endif
</nav>
@endif