@props([
    'calendar' => [],
    'today' => null,
    'compact' => false,
    'routeName' => null,
    'trimPast' => false,
    'hiddenEventIds' => [],
])

@php
    $todayJakarta = \Illuminate\Support\Carbon::now('Asia/Jakarta')->startOfDay();
    $today = $today ?? $todayJakarta;
    $todayKey = $todayJakarta->toDateString();
    $todayMonth = $todayJakarta->format('Y-m');
    $todayCol = ((int) $todayJakarta->dayOfWeek + 6) % 7 + 1;

    $currentRoute = $routeName ?? request()->route()?->getName() ?? 'mahasiswa.dashboard';
    $baseParams = request()->except(['date']);
    $dayLink = fn (string $dateKey): string => route($currentRoute, array_filter($baseParams + [
        'date' => $dateKey,
    ], fn ($value): bool => $value !== null && $value !== '' && $value !== []));

    $selectedDate = is_string(request('date')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', request('date'))
        ? request('date')
        : null;
    $isWeekView = ($calendar['view'] ?? 'month') === 'week';

    $weekdays = [
        ['full' => 'Senin', 'short' => 'Sen'],
        ['full' => 'Selasa', 'short' => 'Sel'],
        ['full' => 'Rabu', 'short' => 'Rab'],
        ['full' => 'Kamis', 'short' => 'Kam'],
        ['full' => 'Jumat', 'short' => 'Jum'],
        ['full' => 'Sabtu', 'short' => 'Sab'],
        ['full' => 'Minggu', 'short' => 'Min'],
    ];

    // Batang solid cerah per kategori (Light & Dark) dengan seluruh teks berwarna putih.
    $barStyleByJenis = [
        'tugas' => 'bg-agenda-tugas text-white',
        'deadline' => 'bg-agenda-terlambat text-white',
        'ujian' => 'bg-agenda-ujian text-white',
        'uts' => 'bg-agenda-uts text-white',
        'uas' => 'bg-agenda-uas text-white',
        'kuliah' => 'bg-agenda-kuliah text-white',
        'akademik' => 'bg-agenda-akademik text-white',
        'pengumuman' => 'bg-agenda-pengumuman text-white',
        'materi' => 'bg-agenda-materi text-white',
    ];
    $barBase = 'cal-event-bar text-white focus:outline-none';

    $laneStep = $compact ? 26 : 30;
    $barHeight = $compact ? 'h-[22px]' : 'h-[25px]';
    $baseRowMinHeight = $compact ? 114 : 140;

    $shortTime = function (?string $label): ?string {
        if (! is_string($label) || $label === '' || $label === '-') {
            return null;
        }
        if (preg_match('/\b(\d{2}:\d{2})\b/', $label, $m)) {
            return $m[1];
        }

        return null;
    };

    // Tentukan apakah periode yang sedang dibuka adalah periode historis atau aktif/mendatang (Asia/Jakarta).
    $periodLast = collect($calendar['days'] ?? [])->last();
    $periodEndKey = $periodLast ? $periodLast->toDateString() : null;
    $focusMonth = (string) ($calendar['focusDate'] ?? '');
    $isHistoricalPeriod = $isWeekView
        ? ($periodEndKey !== null && $periodEndKey < $todayKey)
        : ($focusMonth !== '' && $focusMonth < $todayMonth);

    // Pemangkasan tanggal terlewati aktif pada bulan/minggu berjalan dan mendatang; bulan historis tetap utuh.
    $trimActive = $trimPast && ! $isHistoricalPeriod;
    $hiddenIdLookup = array_fill_keys(array_values(array_filter($hiddenEventIds, 'is_string')), true);
    $maxLanes = 4; // selaras dengan CalendarViewBuilder::MAX_LANES

    $weekData = function (array $week) use ($trimActive, $todayKey, $todayCol, $maxLanes, $hiddenIdLookup): array {
        $segments = collect($week['segments'] ?? []);
        $needsRecalc = $trimActive || $hiddenIdLookup !== [];

        if (! $needsRecalc) {
            return [
                'segments' => $segments,
                'visible' => collect($week['visible'] ?? []),
                'lanes' => max(1, (int) ($week['lanes'] ?? 1)),
                'hidden' => (int) ($week['hidden'] ?? 0),
            ];
        }

        $adjusted = $segments->map(function (array $seg) use ($trimActive, $todayKey, $todayCol, $hiddenIdLookup): ?array {
            $eventId = (string) ($seg['event_id'] ?? '');

            // 1. Tugas yang sudah dikumpulkan mahasiswa yang login selalu disembunyikan dari kalendernya.
            if ($eventId !== '' && isset($hiddenIdLookup[$eventId])) {
                return null;
            }

            if (! $trimActive) {
                return $seg;
            }

            $end = (string) ($seg['tanggal_akhir'] ?? $seg['tanggal'] ?? '');
            $start = (string) ($seg['tanggal'] ?? '');
            $kind = (string) ($seg['kind'] ?? 'point');

            // 2. Jadwal mata kuliah berulang: pertemuan yang tanggalnya sudah lewat tidak tampil pada periode aktif.
            if ($kind === 'recurring' || str_starts_with($eventId, 'jadwal-')) {
                return $end < $todayKey ? null : $seg;
            }

            // 3. Tugas belum dikumpulkan: lewat deadline disembunyikan; rentang aktif dipangkas mulai hari ini.
            if (str_starts_with($eventId, 'tugas-')) {
                if ($end < $todayKey) {
                    return null;
                }
                if ($kind === 'range' && $start < $todayKey) {
                    $seg['tanggal'] = $todayKey;
                    $seg['start_col'] = $todayCol;
                    $seg['continues_left'] = false;
                    $seg['trimmed'] = true;
                }

                return $seg;
            }

            return $seg;
        })->filter()->values();

        if ($adjusted->isEmpty()) {
            return [
                'segments' => collect(),
                'visible' => collect(),
                'lanes' => 1,
                'hidden' => 0,
            ];
        }

        $sorted = $adjusted
            ->sortBy(fn (array $s): string => sprintf('%02d-%02d-%02d', (int) $s['row'], (int) $s['start_col'], (int) $s['end_col']))
            ->values();

        $occupied = [];
        $packed = collect();
        foreach ($sorted as $seg) {
            $row = 0;
            while (true) {
                $free = true;
                for ($c = (int) $seg['start_col']; $c <= (int) $seg['end_col']; $c++) {
                    if (! empty($occupied[$row][$c])) {
                        $free = false;
                        break;
                    }
                }
                if ($free) {
                    break;
                }
                $row++;
            }
            for ($c = (int) $seg['start_col']; $c <= (int) $seg['end_col']; $c++) {
                $occupied[$row][$c] = true;
            }
            $seg['row'] = $row;
            $packed->push($seg);
        }

        $lanes = max(1, min($maxLanes, (int) $packed->max('row') + 1));
        $visible = $packed->filter(fn (array $s): bool => $s['row'] < $lanes)->values();

        return [
            'segments' => $packed,
            'visible' => $visible,
            'lanes' => $lanes,
            'hidden' => $packed->count() - $visible->count(),
        ];
    };
@endphp

@if ($isWeekView && count($calendar['weeks'] ?? []) === 1)
    @php
        $week = $calendar['weeks'][0];
        $weekInfo = $weekData($week);
        $allSegments = $weekInfo['segments'];
        $rangeSegments = $allSegments
            ->filter(fn (array $seg): bool => ($seg['kind'] ?? 'point') === 'range')
            ->values();
        $rangeRowCount = $rangeSegments->isEmpty()
            ? 0
            : ((int) $rangeSegments->max('row') + 1);
        $singleDaySegments = $allSegments
            ->filter(fn (array $seg): bool => ($seg['kind'] ?? 'point') !== 'range')
            ->values();
    @endphp

    {{-- Mode Minggu khusus: overflow-visible agar efek hover/scale tidak terpotong --}}
    <div class="hidden overflow-visible rounded-control border border-border bg-card dark:border-white/12 sm:block">
        <div class="grid grid-cols-7 overflow-hidden rounded-t-[calc(var(--radius-control)-1px)] border-b border-border bg-soft/75 dark:border-white/12 dark:bg-soft/60">
            @foreach ($week['days'] as $dayIndex => $day)
                @php
                    $dateKey = $day->toDateString();
                    $isToday = $dateKey === $today->toDateString();
                    $isSelected = $selectedDate !== null && $dateKey === $selectedDate;
                    $weekday = $weekdays[$dayIndex] ?? ['full' => $day->translatedFormat('l'), 'short' => $day->translatedFormat('D')];
                @endphp
                <a
                    href="{{ $dayLink($dateKey) }}"
                    @class([
                        'flex flex-col items-center gap-1 border-r border-border px-2 py-3 text-center transition last:border-r-0 hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-primary dark:border-white/12',
                        'bg-primary/14 dark:bg-primary/15' => $isToday,
                        'bg-link/8 dark:bg-primary/10' => $isSelected && ! $isToday,
                    ])
                    aria-label="Pilih tanggal {{ $day->translatedFormat('l, d F Y') }}"
                >
                    <span class="text-[11px] font-semibold text-muted">
                        <span class="hidden lg:inline">{{ $weekday['full'] }}</span>
                        <span class="lg:hidden">{{ $weekday['short'] }}</span>
                    </span>
                    <span @class([
                        'flex size-8 items-center justify-center rounded-full text-sm tabular-nums',
                        'bg-primary font-bold text-primary-text shadow-card' => $isToday,
                        'bg-link/15 font-bold text-link ring-1 ring-link/50 dark:bg-primary/20 dark:text-primary dark:ring-primary/50' => $isSelected && ! $isToday,
                        'font-bold text-text' => ! $isToday && ! $isSelected,
                    ])>{{ (int) $day->format('j') }}</span>
                </a>
            @endforeach
        </div>

        @if ($rangeSegments->isNotEmpty())
            <div class="cal-week-row border-b border-border bg-soft/35 px-0.5 py-2 dark:border-white/12">
                <div class="mb-1.5 flex items-center justify-between px-2">
                    <span class="text-[11px] font-semibold text-muted">Rentang tugas & agenda lintas hari</span>
                    <span class="text-[11px] text-muted">● Publikasi · ◆ Deadline</span>
                </div>
                <div
                    class="grid grid-cols-7 gap-y-1"
                    style="grid-template-rows: repeat({{ $rangeRowCount }}, 26px);"
                >
                    @foreach ($rangeSegments as $segment)
                        @php
                            $span = max(1, (int) $segment['end_col'] - (int) $segment['start_col'] + 1);
                            $timeBadge = $shortTime($segment['waktu_label'] ?? null);
                        @endphp
                        <button
                            type="button"
                            data-agenda-trigger="{{ $segment['event_id'] }}"
                            class="mx-0.5 flex h-[24px] min-w-0 items-center gap-1.5 rounded-md px-2.5 text-left text-[11px] font-bold leading-none {{ $barBase }} {{ $span >= 2 ? 'cal-event-bar-span' : '' }} {{ $barStyleByJenis[$segment['jenis']] ?? 'bg-soft text-text' }}"
                            style="grid-column: {{ (int) $segment['start_col'] }} / span {{ $span }}; grid-row: {{ (int) $segment['row'] + 1 }};"
                            title="{{ $segment['label'] }}: {{ $segment['judul'] }} — {{ $segment['tanggal_label'] }}"
                        >
                            <span class="truncate text-white">{{ $segment['judul'] }}</span>
                            @if ($timeBadge !== null && $span >= 2)
                                <span class="ml-auto shrink-0 tabular-nums text-[10px] font-semibold text-white/95">{{ $timeBadge }}</span>
                            @endif
                            @if ($span > 1)
                                <span class="inline-flex shrink-0 items-center gap-1 {{ $timeBadge !== null ? 'ml-1' : 'ml-auto' }}">
                                    @if (! $segment['continues_left'] && empty($segment['trimmed']))
                                        <span class="size-2 rounded-full border-[1.5px] border-current bg-card" title="Tanggal dipublikasikan" aria-label="Tanggal dipublikasikan"></span>
                                    @endif
                                    @if (! $segment['continues_right'])
                                        <span class="size-2 rotate-45 rounded-[2px] bg-current" title="Deadline" aria-label="Deadline"></span>
                                    @endif
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="cal-week-row grid grid-cols-7 {{ $compact ? 'min-h-[280px]' : 'min-h-[380px]' }}">
            @foreach ($week['days'] as $dayIndex => $day)
                @php
                    $col = $dayIndex + 1;
                    $dateKey = $day->toDateString();
                    $isToday = $dateKey === $today->toDateString();
                    $isSelected = $selectedDate !== null && $dateKey === $selectedDate;
                    $dayItems = $singleDaySegments
                        ->filter(fn (array $seg): bool => (int) $seg['start_col'] <= $col && (int) $seg['end_col'] >= $col)
                        ->values();
                @endphp
                <div @class([
                    'flex flex-col gap-2 border-r border-border p-2 last:border-r-0 dark:border-white/12',
                    'rounded-bl-[calc(var(--radius-control)-1px)]' => $dayIndex === 0,
                    'rounded-br-[calc(var(--radius-control)-1px)]' => $dayIndex === 6,
                    'bg-primary/8 dark:bg-primary/10' => $isToday,
                    'bg-link/6 dark:bg-primary/8' => $isSelected && ! $isToday,
                    'bg-card' => ! $isToday && ! $isSelected,
                ])>
                    @forelse ($dayItems as $segment)
                        @php
                            $timeBadge = $segment['waktu_label'] ?? null;
                        @endphp
                        <button
                            type="button"
                            data-agenda-trigger="{{ $segment['event_id'] }}"
                            class="w-full rounded-lg p-2 text-left {{ $barBase }} {{ $barStyleByJenis[$segment['jenis']] ?? 'bg-soft text-text' }}"
                            title="{{ $segment['label'] }}: {{ $segment['judul'] }}{{ $timeBadge ? ' ('.$timeBadge.')' : '' }}"
                        >
                            <div class="flex items-center gap-1.5 text-white">
                                @if (($segment['kind'] ?? 'point') === 'recurring')
                                    <x-icon name="repeat" class="size-3 shrink-0 text-white" />
                                @endif
                                <span class="truncate text-[10px] font-semibold text-white/95">{{ $segment['label'] }}</span>
                            </div>
                            <p class="mt-1 line-clamp-2 text-xs font-bold leading-snug text-white">{{ $segment['judul'] }}</p>
                            @if (! empty($timeBadge))
                                <p class="mt-1 text-[11px] font-semibold tabular-nums text-white/95">{{ $timeBadge }}</p>
                            @endif
                            @if (! $compact && ! empty($segment['mata_kuliah']) && $segment['mata_kuliah'] !== $segment['judul'])
                                <p class="mt-0.5 truncate text-[10px] text-white/90">{{ $segment['mata_kuliah'] }}</p>
                            @endif
                        </button>
                    @empty
                        <div class="flex flex-1 items-center justify-center py-6">
                            <span class="text-[11px] text-muted/45">—</span>
                        </div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
@else
    {{-- Mode Bulan: overflow-visible agar hover batang di tepi sel/baris minggu tidak terpotong --}}
    @php
        $weeks = $calendar['weeks'] ?? [];
        $lastWeekIndex = count($weeks) - 1;
    @endphp
    <div class="hidden overflow-visible rounded-control border border-border bg-card dark:border-white/12 sm:block">
        <div class="grid grid-cols-7 overflow-hidden rounded-t-[calc(var(--radius-control)-1px)] border-b border-border bg-soft/75 dark:border-white/12 dark:bg-soft/60">
            @foreach ($weekdays as $weekday)
                <div class="px-2 py-2.5 text-center text-xs font-semibold text-muted">
                    <span class="hidden lg:inline">{{ $weekday['full'] }}</span>
                    <span class="lg:hidden">{{ $weekday['short'] }}</span>
                </div>
            @endforeach
        </div>

        @foreach ($weeks as $weekIndex => $week)
            @php
                $isLastWeek = $weekIndex === $lastWeekIndex;
                $weekInfo = $weekData($week);
                $laneCount = $weekInfo['lanes'];
                $weekSegments = $weekInfo['segments'];
                $weekVisible = $weekInfo['visible'];
                $dayMeta = [];
                $weekHasAnyOverflow = false;

                foreach ($week['days'] as $dayIndex => $day) {
                    $col = $dayIndex + 1;
                    $covering = $weekSegments->filter(
                        fn (array $seg): bool => (int) $seg['start_col'] <= $col && (int) $seg['end_col'] >= $col
                    );
                    $hiddenCount = $covering->filter(
                        fn (array $seg): bool => (int) $seg['row'] >= $laneCount
                    )->count();

                    if ($hiddenCount > 0) {
                        $weekHasAnyOverflow = true;
                    }

                    $dayMeta[$col] = [
                        'allIds' => $covering->pluck('event_id')->unique()->values()->all(),
                        'hiddenCount' => $hiddenCount,
                    ];
                }

                $rowMinHeight = max(
                    $baseRowMinHeight,
                    42 + ($laneCount * $laneStep) + ($weekHasAnyOverflow ? 32 : 12)
                );
            @endphp
            <div class="cal-week-row border-b border-border last:border-b-0 dark:border-white/12">
                <div class="grid grid-cols-7">
                    @foreach ($week['days'] as $dayIndex => $day)
                        @php
                            $col = $dayIndex + 1;
                            $dateKey = $day->toDateString();
                            $isToday = $dateKey === $today->toDateString();
                            $isSelected = $selectedDate !== null && $dateKey === $selectedDate;
                            $outside = $day->format('Y-m') !== ($calendar['focusDate'] ?? '');
                            $meta = $dayMeta[$col] ?? ['allIds' => [], 'hiddenCount' => 0];
                        @endphp
                        <div
                            style="min-height: {{ $rowMinHeight }}px;"
                            @class([
                                'flex flex-col justify-between border-r border-border p-1.5 transition-colors last:border-r-0 dark:border-white/12 sm:p-2',
                                'rounded-bl-[calc(var(--radius-control)-1px)]' => $isLastWeek && $dayIndex === 0,
                                'rounded-br-[calc(var(--radius-control)-1px)]' => $isLastWeek && $dayIndex === 6,
                                'bg-primary/10 dark:bg-primary/12' => $isToday,
                                'bg-link/8 ring-2 ring-inset ring-link/45 dark:bg-primary/10 dark:ring-primary/50' => $isSelected && ! $isToday,
                                'cal-outside-cell' => $outside && ! $isToday && ! $isSelected,
                                'bg-card hover:bg-soft/45' => ! $outside && ! $isToday && ! $isSelected,
                            ])
                        >
                            <div class="flex items-center justify-end">
                                <a
                                    href="{{ $dayLink($dateKey) }}"
                                    @class([
                                        'flex size-7 items-center justify-center rounded-full text-xs tabular-nums transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                                        'bg-primary font-bold text-primary-text shadow-card hover:bg-primary-hover' => $isToday,
                                        'bg-link/15 font-bold text-link hover:bg-link/25 dark:bg-primary/20 dark:text-primary' => $isSelected && ! $isToday,
                                        'font-medium text-muted/60 hover:bg-soft hover:text-text' => $outside && ! $isToday && ! $isSelected,
                                        'font-semibold text-text hover:bg-soft' => ! $outside && ! $isToday && ! $isSelected,
                                    ])
                                    aria-label="Pilih tanggal {{ $day->translatedFormat('l, d F Y') }}{{ count($meta['allIds']) > 0 ? ' ('.count($meta['allIds']).' agenda)' : '' }}"
                                    title="Pilih {{ $day->translatedFormat('d F Y') }}"
                                >{{ (int) $day->format('j') }}</a>
                            </div>

                            @if ($meta['hiddenCount'] > 0)
                                <div class="mt-auto flex justify-start pt-1">
                                    <button
                                        type="button"
                                        data-agenda-day-trigger="{{ $dateKey }}"
                                        data-agenda-day-label="{{ $day->translatedFormat('l, d F Y') }}"
                                        data-agenda-day-ids="{{ implode(',', $meta['allIds']) }}"
                                        class="inline-flex h-5.5 items-center rounded-full bg-sidebar px-2 text-[11px] font-bold tabular-nums text-white shadow-card transition hover:bg-sidebar-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-primary dark:text-primary-text dark:hover:bg-primary-hover"
                                        aria-label="Lihat {{ $meta['hiddenCount'] }} agenda lainnya pada {{ $day->translatedFormat('d F Y') }}"
                                    >+{{ $meta['hiddenCount'] }}</button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($weekVisible->isNotEmpty())
                    <div
                        class="pointer-events-none absolute inset-x-0 top-10 grid grid-cols-7 px-0.5"
                        style="grid-template-rows: repeat({{ $laneCount }}, {{ $laneStep }}px);"
                    >
                        @foreach ($weekVisible as $segment)
                            @php
                                $span = max(1, (int) $segment['end_col'] - (int) $segment['start_col'] + 1);
                                $timeBadge = $shortTime($segment['waktu_label'] ?? null);
                            @endphp
                            <button
                                type="button"
                                data-agenda-trigger="{{ $segment['event_id'] }}"
                                class="pointer-events-auto mx-0.5 flex {{ $barHeight }} min-w-0 items-center gap-1.5 rounded-md px-2.5 text-left text-[11px] font-bold leading-none {{ $barBase }} {{ $span >= 2 ? 'cal-event-bar-span' : '' }} {{ $barStyleByJenis[$segment['jenis']] ?? 'bg-soft text-text' }}"
                                style="grid-column: {{ (int) $segment['start_col'] }} / span {{ $span }}; grid-row: {{ (int) $segment['row'] + 1 }};"
                                title="{{ $segment['label'] }}: {{ $segment['judul'] }} — {{ $segment['tanggal_label'] }}{{ ! empty($segment['waktu_label']) ? ' ('.$segment['waktu_label'].')' : '' }}"
                            >
                                @if (($segment['kind'] ?? 'point') === 'recurring')
                                    <x-icon name="repeat" class="size-3 shrink-0 text-white" />
                                @endif

                                <span class="truncate text-white">{{ $segment['judul'] }}</span>

                                @if ($timeBadge !== null && ($span >= 2 || ! $compact))
                                    <span @class([
                                        'ml-auto shrink-0 tabular-nums text-[10px] font-semibold text-white/95',
                                        'hidden xl:inline' => $span === 1 && ! $compact,
                                    ])>{{ $timeBadge }}</span>
                                @endif

                                @if (($segment['kind'] ?? 'point') === 'range' && $span > 1)
                                    <span class="inline-flex shrink-0 items-center gap-1 {{ $timeBadge !== null ? 'ml-1' : 'ml-auto' }}">
                                        @if (! $segment['continues_left'] && empty($segment['trimmed']))
                                            <span class="size-2 rounded-full border-[1.5px] border-current bg-card" title="Tanggal dipublikasikan" aria-label="Tanggal dipublikasikan"></span>
                                        @endif
                                        @if (! $segment['continues_right'])
                                            <span class="size-2 rotate-45 rounded-[2px] bg-current" title="Deadline" aria-label="Deadline"></span>
                                        @endif
                                    </span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
