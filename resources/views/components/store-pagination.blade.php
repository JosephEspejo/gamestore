@props(['paginator', 'label' => 'resultados'])
@php
    $paginator->withQueryString();
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    $pages = array_values(array_unique(array_merge([1], range(max(1, min($current, $last) - 1), min($last, $current + 1)), [$last])));
    sort($pages);
@endphp
<div class="store-pagination">
    <p class="store-pagination-info">Mostrando <strong>{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}</strong> de <strong>{{ $paginator->total() }}</strong> {{ $label }}</p>
    @if($paginator->hasPages())
        <nav class="store-pagination-controls" aria-label="Paginación">
            @if($paginator->onFirstPage())
                <span class="store-page store-arrow is-disabled" aria-disabled="true">‹</span>
            @else
                <a class="store-page store-arrow" href="{{ $paginator->previousPageUrl() }}" aria-label="Página anterior" rel="prev">‹</a>
            @endif
            @foreach($pages as $page)
                @if(!$loop->first && $page > $pages[$loop->index - 1] + 1)
                    <span class="store-page-gap">…</span>
                @endif
                @if($page == $current)
                    <span class="store-page is-current" aria-current="page">{{ $page }}</span>
                @else
                    <a class="store-page" href="{{ $paginator->url($page) }}" aria-label="Página {{ $page }}">{{ $page }}</a>
                @endif
            @endforeach
            @if($paginator->hasMorePages())
                <a class="store-page store-arrow" href="{{ $paginator->nextPageUrl() }}" aria-label="Página siguiente" rel="next">›</a>
            @else
                <span class="store-page store-arrow is-disabled" aria-disabled="true">›</span>
            @endif
        </nav>
    @endif
</div>
