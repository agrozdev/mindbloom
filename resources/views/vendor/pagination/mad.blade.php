@if ($paginator->hasPages())
  <nav aria-label="Страници">
    <ul class="mad-pagination" style="list-style: none; padding-left: 0;">
      <li>
        @if ($paginator->onFirstPage())
          <span class="mad-arrows prev" aria-disabled="true" style="visibility: hidden;">&larr; Предишна</span>
        @else
          <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="mad-arrows prev"><span>&larr; Предишна</span></a>
        @endif
      </li>

      @foreach ($elements as $element)
        @if (is_string($element))
          <li><span class="page-numbers">{{ $element }}</span></li>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            <li>
              @if ($page == $paginator->currentPage())
                <a class="page-numbers current" aria-current="page">{{ $page }}</a>
              @else
                <a href="{{ $url }}" class="page-numbers">{{ $page }}</a>
              @endif
            </li>
          @endforeach
        @endif
      @endforeach

      <li style="display: flex; justify-content: flex-end;">
        @if ($paginator->hasMorePages())
          <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="mad-arrows next"><span>Следваща &rarr;</span></a>
        @else
          <span class="mad-arrows next" aria-disabled="true" style="visibility: hidden;">Следваща &rarr;</span>
        @endif
      </li>
    </ul>
  </nav>
@endif
