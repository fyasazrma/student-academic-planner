@props([
    'calendar' => [],
    'currentView' => 'month',
    'activeFilters' => [],
    'filterOptions' => [],
    'routeName' => 'mahasiswa.dashboard',
])

@php
    $tab = request('tab') === 'timeline' ? 'timeline' : 'calendar';
    $custom = request()->except(['view', 'date', 'tab', 'jenis']);
    $base = $custom + [
        'date' => request('date'),
        'tab' => $tab,
        'jenis' => request('jenis'),
    ];

    $link = function (array $overrides) use ($base, $routeName): string {
        $params = array_filter(array_merge($base, $overrides), fn ($value): bool => $value !== null && $value !== '' && $value !== []);

        return route($routeName, $params);
    };

    $resetLink = fn (): string => route($routeName, array_filter($custom + [
        'date' => request('date'),
        'tab' => $tab,
        'view' => $currentView,
    ], fn ($value): bool => $value !== null && $value !== ''));

    $toneByType = [
        'tugas' => 'bg-agenda-tugas',
        'deadline' => 'bg-agenda-terlambat',
        'ujian' => 'bg-agenda-ujian',
        'uts' => 'bg-agenda-uts',
        'uas' => 'bg-agenda-uas',
        'kuliah' => 'bg-agenda-kuliah',
        'akademik' => 'bg-agenda-akademik',
        'pengumuman' => 'bg-agenda-pengumuman',
        'materi' => 'bg-agenda-materi',
    ];
    $textByType = [
        'tugas' => 'text-agenda-tugas',
        'deadline' => 'text-agenda-terlambat',
        'ujian' => 'text-agenda-ujian',
        'uts' => 'text-agenda-uts',
        'uas' => 'text-agenda-uas',
        'kuliah' => 'text-agenda-kuliah',
        'akademik' => 'text-agenda-akademik',
        'pengumuman' => 'text-agenda-pengumuman',
        'materi' => 'text-agenda-materi',
    ];

    $periodLabel = (string) ($calendar['label'] ?? '');
    $periodMain = $periodLabel;
    $periodYear = null;
    if ($currentView === 'month' && preg_match('/^(.+?)\s+(\d{4})$/u', $periodLabel, $matches)) {
        $periodMain = $matches[1];
        $periodYear = $matches[2];
    }

    $activeCount = count($activeFilters);
    $filterPanelId = 'cal-filter-'.md5($routeName);
@endphp

<div class="space-y-3" data-calendar-toolbar>
    <div class="flex flex-col gap-2.5 lg:grid lg:grid-cols-[auto_minmax(0,1fr)_auto] lg:items-center lg:gap-4">
        {{-- Kiri: Segmented control Bulan / Minggu --}}
        <div class="flex items-center justify-between gap-2 lg:justify-start">
            <div class="inline-flex rounded-full border border-border/80 bg-soft p-0.5 dark:border-white/12" role="tablist" aria-label="Tampilan kalender">
                <a
                    href="{{ $link(['view' => 'month']) }}"
                    role="tab"
                    aria-selected="{{ $currentView === 'month' ? 'true' : 'false' }}"
                    @class([
                        'rounded-full px-3.5 py-1.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                        'bg-sidebar text-white shadow-card dark:bg-primary dark:text-primary-text' => $currentView === 'month',
                        'text-muted hover:text-text' => $currentView !== 'month',
                    ])
                >Bulan</a>
                <a
                    href="{{ $link(['view' => 'week']) }}"
                    role="tab"
                    aria-selected="{{ $currentView === 'week' ? 'true' : 'false' }}"
                    @class([
                        'rounded-full px-3.5 py-1.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                        'bg-sidebar text-white shadow-card dark:bg-primary dark:text-primary-text' => $currentView === 'week',
                        'text-muted hover:text-text' => $currentView !== 'week',
                    ])
                >Minggu</a>
            </div>

            {{-- Filter toggle (mobile/tablet inline dengan Bulan/Minggu) --}}
            <button
                type="button"
                data-calendar-filter-toggle="{{ $filterPanelId }}"
                aria-expanded="{{ $activeCount > 0 ? 'true' : 'false' }}"
                aria-controls="{{ $filterPanelId }}"
                @class([
                    'inline-flex h-8.5 items-center gap-1.5 rounded-full border px-3 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary lg:hidden',
                    'border-link/50 bg-link/10 text-link dark:border-primary/50 dark:bg-primary/15 dark:text-primary' => $activeCount > 0,
                    'border-border bg-card text-text hover:bg-soft dark:border-white/12' => $activeCount === 0,
                ])
            >
                <x-icon name="filter" class="size-3.5" />
                <span>Filter</span>
                @if ($activeCount > 0)
                    <span class="grid size-4.5 place-items-center rounded-full bg-primary text-[10px] font-bold tabular-nums text-primary-text">{{ $activeCount }}</span>
                @endif
            </button>
        </div>

        {{-- Tengah: Judul Periode --}}
        <div class="flex items-center justify-between gap-2 lg:justify-center">
            <h3 class="text-base font-bold capitalize tracking-tight text-text sm:text-lg">
                <span>{{ $periodMain }}</span>
                @if ($periodYear !== null)
                    <span class="ml-1 font-medium tabular-nums text-muted">{{ $periodYear }}</span>
                @endif
            </h3>

            {{-- Navigasi periode (mobile) --}}
            <div class="inline-flex items-center overflow-hidden rounded-full border border-border bg-card shadow-card dark:border-white/12 lg:hidden">
                <a
                    href="{{ $link(['view' => $currentView, 'date' => $calendar['previous']]) }}"
                    class="grid size-8.5 place-items-center text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary"
                    aria-label="Periode sebelumnya"
                >
                    <x-icon name="chevron-left" class="size-4" />
                </a>
                <a
                    href="{{ $link(['view' => $currentView, 'date' => today()->toDateString()]) }}"
                    class="inline-flex h-8.5 items-center border-x border-border/80 px-3 text-xs font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:border-white/12"
                >Hari Ini</a>
                <a
                    href="{{ $link(['view' => $currentView, 'date' => $calendar['next']]) }}"
                    class="grid size-8.5 place-items-center text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary"
                    aria-label="Periode berikutnya"
                >
                    <x-icon name="chevron-right" class="size-4" />
                </a>
            </div>
        </div>

        {{-- Kanan (desktop): Stepper < | Hari Ini | > + Filter --}}
        <div class="hidden items-center justify-end gap-2 lg:flex">
            <div class="inline-flex items-center overflow-hidden rounded-full border border-border bg-card shadow-card dark:border-white/12">
                <a
                    href="{{ $link(['view' => $currentView, 'date' => $calendar['previous']]) }}"
                    class="grid size-8.5 place-items-center text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary"
                    aria-label="Periode sebelumnya"
                >
                    <x-icon name="chevron-left" class="size-4" />
                </a>
                <a
                    href="{{ $link(['view' => $currentView, 'date' => today()->toDateString()]) }}"
                    class="inline-flex h-8.5 items-center border-x border-border/80 px-3.5 text-xs font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:border-white/12"
                >Hari Ini</a>
                <a
                    href="{{ $link(['view' => $currentView, 'date' => $calendar['next']]) }}"
                    class="grid size-8.5 place-items-center text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary"
                    aria-label="Periode berikutnya"
                >
                    <x-icon name="chevron-right" class="size-4" />
                </a>
            </div>

            <button
                type="button"
                data-calendar-filter-toggle="{{ $filterPanelId }}"
                aria-expanded="{{ $activeCount > 0 ? 'true' : 'false' }}"
                aria-controls="{{ $filterPanelId }}"
                @class([
                    'inline-flex h-8.5 items-center gap-1.5 rounded-full border px-3.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                    'border-link/50 bg-link/10 text-link dark:border-primary/50 dark:bg-primary/15 dark:text-primary' => $activeCount > 0,
                    'border-border bg-card text-text hover:bg-soft dark:border-white/12' => $activeCount === 0,
                ])
            >
                <x-icon name="filter" class="size-3.5" />
                <span>Filter</span>
                @if ($activeCount > 0)
                    <span class="grid size-4.5 place-items-center rounded-full bg-primary text-[10px] font-bold tabular-nums text-primary-text">{{ $activeCount }}</span>
                @endif
            </button>
        </div>
    </div>

    {{-- Panel Filter & Kategori Terpadu (collapsible, terbuka otomatis saat ada filter aktif) --}}
    <div
        id="{{ $filterPanelId }}"
        data-calendar-filter-panel
        @class([
            'rounded-control border border-border/80 bg-soft/65 p-3 dark:border-white/12 dark:bg-soft/80',
            'hidden' => $activeCount === 0,
        ])
    >
        <form method="GET" action="{{ route($routeName) }}" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="view" value="{{ $currentView }}">
            <input type="hidden" name="date" value="{{ request('date') }}">
            <input type="hidden" name="tab" value="{{ $tab }}">
            @foreach ($custom as $customKey => $customValue)
                @if (! is_array($customValue))
                    <input type="hidden" name="{{ $customKey }}" value="{{ $customValue }}">
                @endif
            @endforeach

            <span class="mr-0.5 inline-flex items-center gap-1.5 text-xs font-semibold text-muted">
                Kategori
            </span>

            @foreach ($filterOptions as $key => $option)
                <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-border/80 bg-card px-2.5 py-1 text-xs font-medium text-text transition hover:border-link/50 hover:bg-soft has-checked:border-link/60 has-checked:bg-link/10 has-checked:font-semibold dark:border-white/12 dark:has-checked:border-primary/60 dark:has-checked:bg-primary/15">
                    <input
                        type="checkbox"
                        name="jenis[]"
                        value="{{ $key }}"
                        @if (in_array($key, $activeFilters, true)) checked @endif
                        class="size-3.5 rounded border-border text-link focus:ring-primary"
                    >
                    @if (($option['shape'] ?? 'titik') === 'rentang')
                        <span class="h-1.5 w-3 rounded-full {{ $toneByType[$key] ?? 'bg-muted' }}" aria-hidden="true"></span>
                    @elseif (($option['shape'] ?? 'titik') === 'berulang')
                        <x-icon name="repeat" class="size-3 {{ $textByType[$key] ?? 'text-muted' }}" />
                    @else
                        <span class="size-2 rounded-full {{ $toneByType[$key] ?? 'bg-muted' }}" aria-hidden="true"></span>
                    @endif
                    <span>{{ $option['label'] }}</span>
                </label>
            @endforeach

            <div class="ml-auto flex items-center gap-2">
                @if ($activeCount > 0)
                    <a href="{{ $resetLink() }}" class="px-1.5 text-xs font-semibold text-link underline-offset-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Reset</a>
                @endif
                <button type="submit" class="inline-flex h-8 items-center rounded-full bg-sidebar px-3.5 text-xs font-semibold text-white transition hover:bg-sidebar-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-primary dark:text-primary-text dark:hover:bg-primary-hover">Terapkan</button>
            </div>
        </form>
    </div>
</div>
