@props(['paginator'])
@if($paginator->hasPages())
    <nav class="flex items-center justify-between gap-3" aria-label="Pagination">
        <span class="text-sm text-muted">Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
        <div class="flex gap-2">{{ $paginator->onEachSide(1)->links() }}</div>
    </nav>
@endif
