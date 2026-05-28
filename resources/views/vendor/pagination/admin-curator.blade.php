@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = [];

        // Always show first 3 and last 2 pages
        foreach ([1, 2, 3, $last - 1, $last] as $p) {
            if ($p >= 1 && $p <= $last) {
                $pages[$p] = true;
            }
        }

        // Also show around current page
        foreach ([$current - 1, $current, $current + 1] as $p) {
            if ($p >= 1 && $p <= $last) {
                $pages[$p] = true;
            }
        }

        $pages = array_keys($pages);
        sort($pages);

        $items = [];
        $prev = null;
        foreach ($pages as $p) {
            if ($prev !== null && $p - $prev > 1) {
                $items[] = '...';
            }
            $items[] = $p;
            $prev = $p;
        }
    @endphp

    <nav role="navigation" aria-label="Pagination" class="flex items-center gap-1">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#bccac1]/30 text-[#3d4a43]/40" aria-disabled="true">
                <span class="material-symbols-outlined text-lg">chevron_left</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               rel="prev"
               class="motion-safe:active:scale-95 flex h-9 w-9 items-center justify-center rounded-lg border border-[#bccac1]/30 text-[#3d4a43] transition hover:bg-white hover:shadow-sm motion-safe:transition-transform"
            >
                <span class="material-symbols-outlined text-lg">chevron_left</span>
            </a>
        @endif

        {{-- Pages --}}
        @foreach ($items as $it)
            @if ($it === '...')
                <span class="px-2 text-xs font-bold text-[#3d4a43]/60">…</span>
            @elseif ($it === $current)
                <span aria-current="page" class="flex h-9 min-w-9 items-center justify-center rounded-lg bg-[#006c4e] px-3 text-xs font-extrabold text-white">
                    {{ $it }}
                </span>
            @else
                <a href="{{ $paginator->url($it) }}"
                   class="motion-safe:active:scale-95 flex h-9 min-w-9 items-center justify-center rounded-lg border border-[#bccac1]/30 bg-white px-3 text-xs font-bold text-[#3d4a43] transition hover:shadow-sm motion-safe:transition-transform"
                >
                    {{ $it }}
                </a>
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               rel="next"
               class="motion-safe:active:scale-95 flex h-9 w-9 items-center justify-center rounded-lg border border-[#bccac1]/30 text-[#3d4a43] transition hover:bg-white hover:shadow-sm motion-safe:transition-transform"
            >
                <span class="material-symbols-outlined text-lg">chevron_right</span>
            </a>
        @else
            <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#bccac1]/30 text-[#3d4a43]/40" aria-disabled="true">
                <span class="material-symbols-outlined text-lg">chevron_right</span>
            </span>
        @endif
    </nav>
@endif

