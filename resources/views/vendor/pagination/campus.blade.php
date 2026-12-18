@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        @if ($paginator->onFirstPage())
            <span class="page-btn is-disabled" aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                <x-icon name="chevron-left" class="ic--sm" />
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-btn" rel="prev" aria-label="{{ __('pagination.previous') }}">
                <x-icon name="chevron-left" class="ic--sm" />
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-ellipsis" aria-disabled="true">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-btn is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-btn" rel="next" aria-label="{{ __('pagination.next') }}">
                <x-icon name="chevron-right" class="ic--sm" />
            </a>
        @else
            <span class="page-btn is-disabled" aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                <x-icon name="chevron-right" class="ic--sm" />
            </span>
        @endif
    </nav>
@endif
