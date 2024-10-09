@if ($paginator->hasPages())
    <ul class="pagination">
        @if ($paginator->onFirstPage())
        <li class="page-item"><a class="page-link page-prev" href="#"></a></li>
        @else
        <li class="page-item"><a class="page-link page-prev" href="{{ $paginator->previousPageUrl() }}"></a></li>
        @endif
        @foreach ($elements as $element)
        @if (is_string($element))
        <li class="page-item disabled">
            {{ $element }}
        </li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                    <li class="page-item"><a class="page-link active" href="{{ $url }}"> {{ $page }}</a></li>
                    @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
                <li class="page-item"><a class="page-link page-next" href="{{ $paginator->nextPageUrl() }}"></a></li>
            @else
            <li class="page-item"><a class="page-link page-next" href="#"></a></li>
            @endif
    </ul>
@endif
