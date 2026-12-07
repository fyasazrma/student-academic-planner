@php
    $tab = request('tab') === 'timeline' ? 'timeline' : 'calendar';
    $todayJakarta = \Illuminate\Support\Carbon::now('Asia/Jakarta')->startOfDay();
    $todayKey = $todayJakarta->toDateString();
    $todayMonth = $todayJakarta->format('Y-m');
    $periodLast = collect($calendar['days'] ?? [])->last();
    $periodEndKey = $periodLast ? $periodLast->toDateString() : null;
    $focusMonth = (string) ($calendar['focusDate'] ?? '');
    $isHistoricalPeriod = $currentView === 'week'
        ? ($periodEndKey !== null && $periodEndKey < $todayKey)
        : ($focusMonth !== '' && $focusMonth < $todayMonth);

    $selectedDateKey = is_string(request('date')) && preg_match('/^\d{4}-\d{2}-\d{2}$/', request('date'))
        ? request('date')
        : $todayKey;
    $selectedCarbon = \Illuminate\Support\Carbon::parse($selectedDateKey);
    $isSelectedToday = $selectedDateKey === $todayKey;

    // Tugas yang sudah dikumpulkan mahasiswa yang sedang login tidak tampil pada kalendernya.
    $submittedLookup = collect($calendar['events'] ?? [])
        ->filter(fn (array $ev): bool => ($ev['source'] ?? null) === 'tugas' && in_array($ev['status'] ?? null, ['terkumpul', 'dinilai'], true))
        ->pluck('id')
        ->merge(
            collect($calendar['detailEvents'] ?? [])
                ->filter(fn (array $ev): bool => ($ev['source'] ?? null) === 'tugas' && in_array($ev['status_label'] ?? null, ['Dikumpulkan', 'Sudah dinilai'], true))
                ->pluck('id')
        )
        ->filter()
        ->unique()
        ->flip()
        ->all();

    // Selaraskan segmen aktif dengan aturan pemangkasan tugas & jadwal pertemuan pada grid.
    $activeSegments = collect($calendar['weeks'] ?? [])
        ->flatMap(fn (array $week) => $week['segments'] ?? [])
        ->map(function (array $seg) use ($submittedLookup, $isHistoricalPeriod, $todayKey): ?array {
            $eventId = (string) ($seg['event_id'] ?? '');
            if ($eventId !== '' && isset($submittedLookup[$eventId])) {
                return null;
            }
            if ($isHistoricalPeriod) {
                return $seg;
            }
            $start = (string) ($seg['tanggal'] ?? '');
            $end = (string) ($seg['tanggal_akhir'] ?? $start);
            $kind = (string) ($seg['kind'] ?? 'point');

            if ($kind === 'recurring' || str_starts_with($eventId, 'jadwal-')) {
                return $end < $todayKey ? null : $seg;
            }
            if (str_starts_with($eventId, 'tugas-')) {
                if ($end < $todayKey) {
                    return null;
                }
                if ($kind === 'range' && $start < $todayKey) {
                    $seg['tanggal'] = $todayKey;
                }

                return $seg;
            }

            return $seg;
        })
        ->filter()
        ->values();

    $activeEventIds = $activeSegments->pluck('event_id')->unique()->flip()->all();

    $selectedDayIds = $activeSegments
        ->filter(fn (array $seg): bool => ($seg['tanggal'] ?? '') <= $selectedDateKey && ($seg['tanggal_akhir'] ?? $seg['tanggal'] ?? '') >= $selectedDateKey)
        ->pluck('event_id')
        ->unique()
        ->values();

    $detailEvents = $calendar['detailEvents'] ?? [];
    $selectedDayEvents = $selectedDayIds
        ->map(fn (string $id) => $detailEvents[$id] ?? null)
        ->filter()
        ->values();

    $upcomingPreview = collect($calendar['agendaList'] ?? [])
        ->filter(fn (array $ev): bool => isset($activeEventIds[(string) ($ev['id'] ?? '')]))
        ->take(4)
        ->values();

    // Hitung jumlah event aktif per kategori untuk panel ringkasan & pintasan filter.
    $countsByType = collect($calendar['events'] ?? [])
        ->filter(fn (array $ev): bool => isset($activeEventIds[(string) ($ev['id'] ?? '')]))
        ->countBy('jenis');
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
    $stripByType = [
        'tugas' => 'border-l-agenda-tugas',
        'deadline' => 'border-l-agenda-terlambat',
        'ujian' => 'border-l-agenda-ujian',
        'uts' => 'border-l-agenda-uts',
        'uas' => 'border-l-agenda-uas',
        'kuliah' => 'border-l-agenda-kuliah',
        'akademik' => 'border-l-agenda-akademik',
        'pengumuman' => 'border-l-agenda-pengumuman',
        'materi' => 'border-l-agenda-materi',
    ];

    $baseFilterParams = array_filter([
        'view' => $currentView,
        'date' => request('date'),
        'tab' => $tab,
    ], fn ($v): bool => $v !== null && $v !== '');
@endphp

<x-app-layout title="Kalender Akademik" :user="$user" :unread-count="$unreadCount">
    <x-page-header
        title="Kalender Akademik"
        eyebrow="Akademik mahasiswa"
        description="Lihat seluruh jadwal kuliah, tugas, ujian, dan agenda institusi dari kelas yang Anda ikuti."
    >
        <x-slot:actions>
            <span class="inline-flex items-center gap-2 rounded-full border border-border/80 bg-card px-3.5 py-2 text-xs font-semibold text-text shadow-card dark:border-white/12">
                <x-icon name="calendar" class="size-4 text-agenda-tugas" />
                {{ $tahunAkademikAktif?->label() ?? 'Tahun akademik belum ditetapkan' }}
            </span>
        </x-slot:actions>
    </x-page-header>

    <div class="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_280px]">
        {{-- Area Kalender Utama (penuh & lapang) --}}
        <div class="min-w-0">
            <x-mahasiswa.calendar-panel
                :calendar="$calendar"
                :timeline="$timeline"
                :current-view="$currentView"
                :active-filters="$activeFilters"
                :filter-options="$filterOptions"
                :today="$today"
                route-name="mahasiswa.kalender"
                :compact="false"
            />
        </div>

        {{-- Rail Samping Khusus Halaman Kalender Akademik --}}
        <aside class="min-w-0 space-y-5" aria-label="Ringkasan tanggal dan kategori kalender">
            {{-- 1. Agenda pada tanggal terpilih --}}
            <section class="rounded-card bg-card p-5 shadow-card ring-1 ring-border/70 dark:ring-white/10">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-link">
                            {{ $isSelectedToday ? 'Hari ini' : 'Tanggal terpilih' }}
                        </p>
                        <h3 class="mt-0.5 text-sm font-bold capitalize text-text">
                            {{ $selectedCarbon->translatedFormat('l, d M Y') }}
                        </h3>
                    </div>
                    <span class="shrink-0 rounded-full bg-soft px-2.5 py-1 text-[11px] font-bold tabular-nums text-muted">
                        {{ $selectedDayEvents->count() }} agenda
                    </span>
                </div>

                @if ($selectedDayEvents->isNotEmpty())
                    <div class="mt-4 space-y-2">
                        @foreach ($selectedDayEvents as $item)
                            <button
                                type="button"
                                data-agenda-trigger="{{ $item['id'] }}"
                                class="flex w-full items-start gap-2.5 rounded-control border border-border/70 border-l-[3px] {{ $stripByType[$item['jenis']] ?? 'border-l-border' }} bg-soft/65 p-3 text-left transition hover:border-border hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-white/10"
                            >
                                <span class="min-w-0 flex-1">
                                    <span class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-muted">
                                        <span class="font-semibold text-text/80">{{ $item['label'] }}</span>
                                        @if (! empty($item['waktu_label']) && $item['waktu_label'] !== '-')
                                            <span aria-hidden="true">·</span>
                                            <span class="tabular-nums">{{ $item['waktu_label'] }}</span>
                                        @endif
                                    </span>
                                    <span class="mt-0.5 block truncate text-xs font-bold text-text">{{ $item['judul'] }}</span>
                                    @if (! empty($item['mata_kuliah']) && $item['mata_kuliah'] !== $item['judul'])
                                        <span class="mt-0.5 block truncate text-[11px] text-muted">{{ $item['mata_kuliah'] }}</span>
                                    @endif
                                </span>
                                <x-icon name="chevron-right" class="mt-0.5 size-3.5 shrink-0 text-muted" />
                            </button>
                        @endforeach
                    </div>
                @else
                    <p class="mt-3 rounded-control bg-soft/65 px-3 py-3 text-xs leading-5 text-muted">
                        Tidak ada agenda pada tanggal ini. Pilih tanggal lain di kalender untuk melihat detail kegiatan.
                    </p>

                    @if ($upcomingPreview->isNotEmpty())
                        <div class="mt-4 border-t border-border/70 pt-3.5 dark:border-white/10">
                            <p class="text-xs font-semibold text-muted">Agenda periode ini</p>
                            <div class="mt-2.5 space-y-2">
                                @foreach ($upcomingPreview as $item)
                                    <button
                                        type="button"
                                        data-agenda-trigger="{{ $item['id'] }}"
                                        class="flex w-full items-center gap-2.5 rounded-control bg-soft/55 px-2.5 py-2 text-left transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                    >
                                        <span class="size-2 shrink-0 rounded-full {{ $toneByType[$item['jenis']] ?? 'bg-muted' }}" aria-hidden="true"></span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-xs font-semibold text-text">{{ $item['judul'] }}</span>
                                            <span class="block truncate text-[11px] tabular-nums text-muted">{{ $item['tanggal_label'] }}</span>
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif
            </section>

            {{-- 2. Kategori & Filter Cepat ala Rail Referensi --}}
            <section class="rounded-card bg-card p-5 shadow-card ring-1 ring-border/70 dark:ring-white/10">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-text">Jenis agenda</h3>
                    @if ($activeFilters !== [])
                        <a
                            href="{{ route('mahasiswa.kalender', $baseFilterParams) }}"
                            class="text-xs font-semibold text-link underline-offset-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >Reset</a>
                    @endif
                </div>
                <p class="mt-1 text-xs text-muted">Klik kategori untuk memfokuskan tampilan kalender.</p>

                <ul class="mt-3.5 space-y-1">
                    @foreach ($filterOptions as $key => $option)
                        @php
                            $isCategoryActive = in_array($key, $activeFilters, true);
                            $categoryCount = (int) ($countsByType[$key] ?? 0);
                            $categoryHref = $isCategoryActive && count($activeFilters) === 1
                                ? route('mahasiswa.kalender', $baseFilterParams)
                                : route('mahasiswa.kalender', $baseFilterParams + ['jenis' => [$key]]);
                        @endphp
                        <li>
                            <a
                                href="{{ $categoryHref }}"
                                @class([
                                    'flex items-center justify-between gap-2 rounded-control px-2.5 py-2 text-xs transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                                    'bg-link/12 font-semibold text-link dark:bg-primary/15 dark:text-primary' => $isCategoryActive,
                                    'font-medium text-text hover:bg-soft' => ! $isCategoryActive,
                                ])
                            >
                                <span class="flex min-w-0 items-center gap-2">
                                    @if (($option['shape'] ?? 'titik') === 'rentang')
                                        <span class="h-1.5 w-3 shrink-0 rounded-full {{ $toneByType[$key] ?? 'bg-muted' }}" aria-hidden="true"></span>
                                    @elseif (($option['shape'] ?? 'titik') === 'berulang')
                                        <x-icon name="repeat" class="size-3.5 shrink-0 {{ $textByType[$key] ?? 'text-muted' }}" />
                                    @else
                                        <span class="size-2.5 shrink-0 rounded-full {{ $toneByType[$key] ?? 'bg-muted' }}" aria-hidden="true"></span>
                                    @endif
                                    <span class="truncate">{{ $option['label'] }}</span>
                                </span>
                                <span @class([
                                    'shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold tabular-nums',
                                    'bg-primary text-primary-text' => $isCategoryActive,
                                    'bg-soft text-muted' => ! $isCategoryActive,
                                ])>{{ $categoryCount }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        </aside>
    </div>
</x-app-layout>
