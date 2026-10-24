@if ($paginator->hasPages())
    @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $firstVisiblePage = max(1, $currentPage - 1);
        $lastVisiblePage = min($lastPage, $currentPage + 1);
    @endphp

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

            @if ($firstVisiblePage > 1)
                <a class="admin-pagination-page" href="{{ $paginator->url(1) }}" aria-label="Aller à la page 1">1</a>
                @if ($firstVisiblePage > 2)
                    <span class="admin-pagination-ellipsis" aria-hidden="true">…</span>
                @endif
            @endif

            @foreach ($paginator->getUrlRange($firstVisiblePage, $lastVisiblePage) as $page => $url)
                @if ($page === $currentPage)
                    <span class="admin-pagination-page is-current" aria-current="page" aria-label="Page {{ $page }}">{{ $page }}</span>
                @else
                    <a class="admin-pagination-page" href="{{ $url }}" aria-label="Aller à la page {{ $page }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($lastVisiblePage < $lastPage)
                @if ($lastVisiblePage < $lastPage - 1)
                    <span class="admin-pagination-ellipsis" aria-hidden="true">…</span>
                @endif
                <a class="admin-pagination-page" href="{{ $paginator->url($lastPage) }}" aria-label="Aller à la page {{ $lastPage }}">{{ $lastPage }}</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="admin-pagination-control" href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant</a>
            @else
                <span class="admin-pagination-control is-disabled" aria-disabled="true">Suivant</span>
            @endif
        </div>
    </nav>
@endif
