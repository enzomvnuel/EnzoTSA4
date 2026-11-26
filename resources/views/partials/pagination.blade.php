@if($items->hasPages())
<nav class="pagination" aria-label="Pagination" style="position:static;box-shadow:none;border:0;background:transparent;padding:0;min-height:0">
 <span>Showing {{ $items->firstItem() }}–{{ $items->lastItem() }} of {{ $items->total() }}</span>
 <div class="page-links">
 @if($items->previousPageUrl())<a class="button secondary small-button" rel="prev" href="{{ $items->previousPageUrl() }}">Previous</a>@endif
 @if($items->nextPageUrl())<a class="button secondary small-button" rel="next" href="{{ $items->nextPageUrl() }}">Next</a>@endif
 </div>
</nav>
@endif
