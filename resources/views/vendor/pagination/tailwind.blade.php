@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex items-center justify-between gap-3">
        <div class="flex flex-1 items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-9 cursor-not-allowed items-center gap-1 rounded-full border border-border bg-soft px-4 text-xs font-semibold text-muted opacity-60" aria-disabled="true">
                    <x-icon name="chevron-left" class="size-3.5" />
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-9 items-center gap-1 rounded-full border border-border bg-card px-4 text-xs font-semibold text-text shadow-card transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <x-icon name="chevron-left" class="size-3.5" />
                    Sebelumnya
                </a>
            @endif

            <span class="text-xs font-medium tabular-nums text-muted">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-9 items-center gap-1 rounded-full border border-border bg-card px-4 text-xs font-semibold text-text shadow-card transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    Berikutnya
                    <x-icon name="chevron-right" class="size-3.5" />
                </a>
            @else
                <span class="inline-flex h-9 cursor-not-allowed items-center gap-1 rounded-full border border-border bg-soft px-4 text-xs font-semibold text-muted opacity-60" aria-disabled="true">
                    Berikutnya
                    <x-icon name="chevron-right" class="size-3.5" />
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:flex-wrap sm:items-center sm:justify-between sm:gap-3">
            <p class="text-xs text-muted">
                Menampilkan
                @if ($paginator->firstItem())
                    <span class="font-semibold tabular-nums text-text">{{ $paginator->firstItem() }}</span>
                    –
                    <span class="font-semibold tabular-nums text-text">{{ $paginator->lastItem() }}</span>
                @else
                    <span class="font-semibold tabular-nums text-text">{{ $paginator->count() }}</span>
                @endif
                dari
                <span class="font-semibold tabular-nums text-text">{{ $paginator->total() }}</span>
                data
            </p>

            <div class="inline-flex items-center gap-1">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya" class="grid size-9 cursor-not-allowed place-items-center rounded-full border border-border bg-soft text-muted opacity-60">
                        <x-icon name="chevron-left" class="size-4" />
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="grid size-9 place-items-center rounded-full border border-border bg-card text-text shadow-card transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <x-icon name="chevron-left" class="size-4" />
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="grid size-9 place-items-center text-xs font-semibold text-muted">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="grid size-9 place-items-center rounded-full bg-primary text-xs font-bold tabular-nums text-primary-text shadow-card">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="grid size-9 place-items-center rounded-full border border-border bg-card text-xs font-semibold tabular-nums text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="grid size-9 place-items-center rounded-full border border-border bg-card text-text shadow-card transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <x-icon name="chevron-right" class="size-4" />
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya" class="grid size-9 cursor-not-allowed place-items-center rounded-full border border-border bg-soft text-muted opacity-60">
                        <x-icon name="chevron-right" class="size-4" />
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
