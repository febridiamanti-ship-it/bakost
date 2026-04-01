@if ($paginator->hasPages())
<nav class="d-flex align-items-center justify-content-between mt-4">
    <small class="text-muted" style="font-size:.8rem;">
        Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        dari <strong>{{ $paginator->total() }}</strong> kost
    </small>
    <ul class="pagination mb-0" style="gap:4px;">
        {{-- Prev --}}
        @if ($paginator->onFirstPage())
        <li><span class="btn-action" style="background:#f0f4f8;color:#a0a8be;cursor:not-allowed;"><i class="bi bi-chevron-left" style="font-size:.75rem;"></i></span></li>
        @else
        <li><a href="{{ $paginator->previousPageUrl() }}" class="btn-action btn-action-view"><i class="bi bi-chevron-left" style="font-size:.75rem;"></i></a></li>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
            <li><span style="padding:0 8px;color:var(--text-muted);align-self:center;">…</span></li>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                <li>
                    @if ($page == $paginator->currentPage())
                    <span class="btn-action" style="background:linear-gradient(135deg,var(--primary),var(--primary-light));color:#fff;font-weight:700;font-size:.8rem;">{{ $page }}</span>
                    @else
                    <a href="{{ $url }}" class="btn-action" style="background:#f0f4f8;color:var(--text-muted);font-size:.8rem;text-decoration:none;">{{ $page }}</a>
                    @endif
                </li>
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" class="btn-action btn-action-view"><i class="bi bi-chevron-right" style="font-size:.75rem;"></i></a></li>
        @else
        <li><span class="btn-action" style="background:#f0f4f8;color:#a0a8be;cursor:not-allowed;"><i class="bi bi-chevron-right" style="font-size:.75rem;"></i></span></li>
        @endif
    </ul>
</nav>
@endif
