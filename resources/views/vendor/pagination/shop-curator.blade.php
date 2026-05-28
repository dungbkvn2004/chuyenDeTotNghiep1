@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Phân trang" class="mt-20 flex flex-wrap items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-full text-[#3f4943] opacity-35" aria-disabled="true">
                <span class="material-symbols-outlined text-xl">chevron_left</span>
            </span>
        @else
            <a
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
                class="motion-safe:active:scale-95 flex h-10 w-10 items-center justify-center rounded-full text-[#3f4943] transition-colors hover:bg-[#a7f3d0] hover:text-[#1b6b4f] motion-safe:transition-transform"
            >
                <span class="material-symbols-outlined text-xl">chevron_left</span>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-[#3f4943]">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            aria-current="page"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-[#1b6b4f] font-bold text-white"
                        >{{ $page }}</span>
                    @else
                        <a
                            href="{{ $url }}"
                            class="motion-safe:active:scale-95 flex h-10 w-10 items-center justify-center rounded-full text-[#3f4943] transition-colors hover:bg-[#a7f3d0] hover:text-[#1b6b4f] motion-safe:transition-transform"
                        >{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a
                href="{{ $paginator->nextPageUrl() }}"
                rel="next"
                class="motion-safe:active:scale-95 flex h-10 w-10 items-center justify-center rounded-full text-[#3f4943] transition-colors hover:bg-[#a7f3d0] hover:text-[#1b6b4f] motion-safe:transition-transform"
            >
                <span class="material-symbols-outlined text-xl">chevron_right</span>
            </a>
        @else
            <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-full text-[#3f4943] opacity-35" aria-disabled="true">
                <span class="material-symbols-outlined text-xl">chevron_right</span>
            </span>
        @endif
    </nav>
@endif
