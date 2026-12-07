@props([
    'calendar' => [],
    'timeline' => [],
    'currentView' => 'month',
    'activeFilters' => [],
    'filterOptions' => [],
    'today' => null,
    'routeName' => 'dosen.dashboard',
])

@php
    $tab = request('tab') === 'timeline' ? 'timeline' : 'calendar';
    $queryBase = array_filter(request()->except(['view', 'tab']) + [
        'date' => request('date'),
        'jenis' => request('jenis'),
    ], fn ($value): bool => $value !== null && $value !== '');
    $tabLink = fn (string $target): string => route($routeName, $queryBase + ['tab' => $target]);
    $today = $today ?? today();
    $markerTones = [
        'deadline' => ['bg' => 'bg-agenda-terlambat', 'text' => 'text-agenda-terlambat'],
        'uts' => ['bg' => 'bg-agenda-uts', 'text' => 'text-agenda-uts'],
        'uas' => ['bg' => 'bg-agenda-uas', 'text' => 'text-agenda-uas'],
        'ujian' => ['bg' => 'bg-agenda-ujian', 'text' => 'text-agenda-ujian'],
    ];
@endphp

<section id="kalender-akademik" class="min-w-0">
    <div class="mb-3.5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold text-text">Kalender akademik</h2>
            <p class="mt-0.5 text-xs text-muted">Agenda institusi, jadwal, tugas, dan ujian pada kelas yang Anda ampu.</p>
        </div>
        <div class="inline-flex w-fit shrink-0 rounded-full border border-border/80 bg-soft p-0.5 dark:border-white/12" role="tablist" aria-label="Mode tampilan agenda">
            <a
                href="{{ $tabLink('calendar') }}"
                role="tab"
                @class([
                    'inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                    'bg-sidebar text-white shadow-card dark:bg-primary dark:text-primary-text' => $tab === 'calendar',
                    'text-muted hover:text-text' => $tab !== 'calendar',
                ])
                @if ($tab === 'calendar') aria-selected="true" @endif
            >
                <x-icon name="calendar" class="size-3.5" /> Kalender
            </a>
            <a
                href="{{ $tabLink('timeline') }}"
                role="tab"
                @class([
                    'inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                    'bg-sidebar text-white shadow-card dark:bg-primary dark:text-primary-text' => $tab === 'timeline',
                    'text-muted hover:text-text' => $tab !== 'timeline',
                ])
                @if ($tab === 'timeline') aria-selected="true" @endif
            >
                <x-icon name="timeline" class="size-3.5" /> Timeline
            </a>
        </div>
    </div>

    @if ($tab === 'calendar')
        <div class="min-h-[460px] rounded-card bg-card p-4 shadow-card ring-1 ring-border/70 dark:ring-white/10 sm:p-5">
            <x-calendar-toolbar
                :calendar="$calendar"
                :current-view="$currentView"
                :active-filters="$activeFilters"
                :filter-options="$filterOptions"
                :route-name="$routeName"
            />

            <div class="mt-4">
                <x-calendar-grid :calendar="$calendar" :today="$today" :compact="true" :route-name="$routeName" />
            </div>

            <div class="mt-4 sm:hidden">
                <div class="mb-2.5 flex items-center justify-between">
                    <p class="text-xs font-semibold text-muted">Agenda periode ini</p>
                    <span class="rounded-full bg-soft px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-muted">{{ count($calendar['agendaList'] ?? []) }} agenda</span>
                </div>
                <x-calendar-list
                    :events="$calendar['agendaList']"
                    empty-description="Tidak ada agenda pada periode ini untuk kelas yang Anda ampu."
                />
            </div>
        </div>
    @else
        <div class="min-h-[520px] rounded-card bg-card p-4 shadow-card ring-1 ring-border/60 sm:p-5">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm font-bold text-text">Rentang pengerjaan tugas</h3>
                    <p class="mt-1 text-xs text-muted">{{ $timeline['start_label'] }} – {{ $timeline['end_label'] }}</p>
                </div>
                <p class="text-xs text-muted"><span class="font-bold text-link">●</span> Publikasi <span class="ml-2 font-bold text-agenda-terlambat">◆</span> Deadline</p>
            </div>

            @if ($timeline['bars'] === [] && $timeline['markers'] === [])
                <x-empty-state
                    class="mt-5"
                    title="Belum ada tugas atau ujian"
                    description="Timeline akan menampilkan rentang pengerjaan tugas dan titik ujian setelah data tersedia pada kelas Anda."
                    icon="timeline"
                />
            @else
                <div class="mt-6 hidden sm:block">
                    <div class="relative mb-6 h-5 border-b border-border">
                        @foreach ($timeline['ticks'] as $tick)
                            <span class="absolute -translate-x-1/2 text-[10px] font-medium text-muted" style="left: {{ $tick['posisi'] }}%;">{{ $tick['label'] }}</span>
                        @endforeach
                    </div>

                    <div class="space-y-3">
                        @foreach ($timeline['bars'] as $bar)
                            <x-timeline-item :bar="$bar" />
                        @endforeach
                    </div>

                    @if ($timeline['markers'] !== [])
                        <div class="mt-6 rounded-control bg-soft p-4">
                            <p class="text-xs font-bold text-text">Penanda penting</p>
                            <div class="relative mt-5 h-8 border-b border-border">
                                @foreach ($timeline['ticks'] as $tick)
                                    <span class="absolute -translate-x-1/2 text-[10px] text-muted" style="left: {{ $tick['posisi'] }}%;">{{ $tick['label'] }}</span>
                                @endforeach
                                @foreach ($timeline['markers'] as $marker)
                                    <span
                                        class="absolute -top-1 h-4 w-4 -translate-x-1/2 rotate-45 rounded-sm shadow {{ $markerTones[$marker['jenis']]['bg'] ?? $markerTones['ujian']['bg'] }}"
                                        style="left: {{ $marker['posisi'] }}%;"
                                        title="{{ $marker['label'] }}: {{ $marker['judul'] }} — {{ $marker['tanggal_label'] }}"
                                        role="button"
                                        tabindex="0"
                                        data-agenda-trigger="{{ $marker['event_id'] }}"
                                        aria-label="Lihat detail {{ $marker['label'] }} {{ $marker['judul'] }}"
                                    ></span>
                                    <span class="absolute top-5 -translate-x-1/2 whitespace-nowrap text-[11px] font-semibold text-muted" style="left: {{ $marker['posisi'] }}%;">{{ $marker['tanggal_label'] }}</span>
                                @endforeach
                            </div>
                            <div class="mt-3 space-y-1.5">
                                @foreach ($timeline['markers'] as $marker)
                                    <p class="text-xs text-text"><span class="font-bold {{ $markerTones[$marker['jenis']]['text'] ?? $markerTones['ujian']['text'] }}">◆ {{ $marker['label'] }}</span> — {{ $marker['judul'] }} · {{ $marker['mata_kuliah'] }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mt-5 space-y-2.5 sm:hidden">
                    @foreach ($timeline['bars'] as $bar)
                        <article
                            class="cursor-pointer rounded-control border border-border/70 bg-soft/75 p-3.5 transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-white/10"
                            role="button"
                            tabindex="0"
                            data-agenda-trigger="{{ $bar['event_id'] }}"
                            aria-label="Lihat detail tugas {{ $bar['judul'] }}"
                        >
                            <p class="text-sm font-bold text-text">{{ $bar['judul'] }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $bar['mata_kuliah'] }}</p>
                            <div class="mt-2.5 grid grid-cols-2 gap-2 text-xs">
                                <div class="rounded-tile bg-card p-2">
                                    <p class="text-[11px] font-medium text-muted">Dipublikasikan</p>
                                    <p class="mt-0.5 font-semibold tabular-nums text-text">{{ $bar['dipublikasikan_label'] }}</p>
                                </div>
                                <div class="rounded-tile bg-card p-2">
                                    <p class="text-[11px] font-medium text-muted">Deadline</p>
                                    <p class="mt-0.5 font-semibold tabular-nums text-text">{{ $bar['deadline_label'] }}</p>
                                </div>
                            </div>
                            <p class="mt-2 text-xs font-semibold text-link">Status: {{ $bar['status_label'] }}</p>
                        </article>
                    @endforeach
                    @foreach ($timeline['markers'] as $marker)
                        <article
                            class="cursor-pointer rounded-control border border-border/70 bg-soft/75 p-3.5 transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-white/10"
                            role="button"
                            tabindex="0"
                            data-agenda-trigger="{{ $marker['event_id'] }}"
                            aria-label="Lihat detail {{ $marker['label'] }} {{ $marker['judul'] }}"
                        >
                            <p class="text-xs font-bold {{ $markerTones[$marker['jenis']]['text'] ?? $markerTones['ujian']['text'] }}">{{ $marker['label'] }} · <span class="tabular-nums">{{ $marker['tanggal_label'] }}</span></p>
                            <p class="mt-1 text-sm font-semibold text-text">{{ $marker['judul'] }}</p>
                            <p class="mt-0.5 text-xs text-muted">{{ $marker['mata_kuliah'] }}</p>
                        </article>
                    @endforeach
                </div>
            @endif

            <p class="mt-5 flex items-start gap-2 rounded-control bg-soft p-3 text-xs leading-5 text-muted">
                <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-agenda-uts" />
                <span>Schema saat ini menyimpan ujian sebagai <strong class="font-semibold text-text">jenis = ujian</strong>. UTS dan UAS dibedakan dari penanda <strong class="font-semibold text-text">jenis ujian</strong> pada agenda, bukan dari judul. Agenda ujian lama tanpa penanda tetap tampil sebagai “Ujian”.</span>
            </p>
        </div>
    @endif
</section>

<x-calendar-detail-dialog :detail-events="$calendar['detailEvents']" />
