@if ($paginator->hasPages())
    <div class="adm-pagination-wrap">
        <p class="adm-pagination-meta">
            Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>

        <nav class="adm-pagination" aria-label="Pagination">
            @if ($paginator->onFirstPage())
                <span class="adm-page is-disabled" aria-hidden="true">← Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="adm-page">← Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="adm-page-more" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="adm-page is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="adm-page" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="adm-page">Next →</a>
            @else
                <span class="adm-page is-disabled" aria-hidden="true">Next →</span>
            @endif
        </nav>
    </div>
@endif
