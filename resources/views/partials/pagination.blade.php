@if ($paginator->hasPages())
  <nav role="navigation" aria-label="Pagination" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
      <span class="btn btn-secondary btn-sm" style="opacity:.45;pointer-events:none;" aria-disabled="true">← Prev</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-secondary btn-sm">← Prev</a>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="btn btn-secondary btn-sm" style="opacity:.6;pointer-events:none;">{{ $element }}</span>
      @endif

      @if (is_array($element))
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="btn btn-primary btn-sm" aria-current="page">{{ $page }}</span>
          @else
            <a href="{{ $url }}" class="btn btn-secondary btn-sm">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-secondary btn-sm">Next →</a>
    @else
      <span class="btn btn-secondary btn-sm" style="opacity:.45;pointer-events:none;" aria-disabled="true">Next →</span>
    @endif
  </nav>
@endif
