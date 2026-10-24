@if ($paginator->hasPages())
    <nav class="admin-pagination" aria-label="Pagination">
        <p class="admin-pagination-summary">
            Affichage de {{ $paginator->firstItem() }} à {{ $paginator->lastItem() }} sur {{ $paginator->total() }} résultats
        </p>

        <div class="admin-pagination-links">
            @if ($paginator->onFirstPage())
                <span class="admin-pagination-control is-disabled" aria-disabled="true">Précédent</span>
            @else
                <a class="admin-pagination-control" href="{{ $paginator->previousPageUrl() }}" rel="prev">Précédent</a>
            @endif

            @foreach ($paginator->onEachSide(1)->elements() as $element)
                @if (is_string($element))
                    <span class="admin-pagination-ellipsis" aria-hidden="true">{{ $element }}</span>
                @elseif (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span class="admin-pagination-page is-current" aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span>
                        @else
                            <a class="admin-pagination-page" href="{{ $url }}" aria-label="Aller à la page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="admin-pagination-control" href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant</a>
            @else
                <span class="admin-pagination-control is-disabled" aria-disabled="true">Suivant</span>
            @endif
        </div>
    </nav>
@endif
