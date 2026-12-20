<div class="row">
    <p>{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }} of {{ $items->total() }}</p>
    <div class="actions">
        @if($items->previousPageUrl())<a class="btn" href="{{ $items->previousPageUrl() }}">Previous</a>@endif
        @if($items->nextPageUrl())<a class="btn" href="{{ $items->nextPageUrl() }}">Next</a>@endif
    </div>
</div>
