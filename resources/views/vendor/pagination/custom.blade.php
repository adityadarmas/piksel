@if ($paginator->hasPages())
<nav>
    <div class="pagination">
        {{-- Prev --}}
        @if ($paginator->onFirstPage())
            <span style="opacity:0.35;cursor:default;">‹ Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">‹ Prev</a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="letter-spacing:2px;">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <div class="active"><span>{{ $page }}</span></div>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">Next ›</a>
        @else
            <span style="opacity:0.35;cursor:default;">Next ›</span>
        @endif
    </div>
</nav>
@endif
