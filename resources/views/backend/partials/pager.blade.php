<div class="clients-pager">
  <span>
    @if ($rows->total() > 0)
      Showing {{ $rows->firstItem() }}–{{ $rows->lastItem() }} of {{ $rows->total() }} {{ $noun }}
    @else
      Showing 0 {{ $emptyNoun }}
    @endif
  </span>
  <div class="pager-actions">
    @if ($rows->onFirstPage())
      <button type="button" disabled>Previous</button>
    @else
      <a href="{{ $rows->previousPageUrl() }}">Previous</a>
    @endif
    @if ($rows->hasMorePages())
      <a href="{{ $rows->nextPageUrl() }}">Next</a>
    @else
      <button type="button" disabled>Next</button>
    @endif
  </div>
</div>
