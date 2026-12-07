<x-app-layout title="Dashboard Mahasiswa" :user="$user" :unread-count="$unreadCount">
    @php
        $jam = (int) now()->format('H');
        $sapaan = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $persenProgres = max(0, min(100, (float) ($progresOtomatis['persentase'] ?? 0)));
        $lingkaranProgres = 2 * pi() * 16;
        $offsetProgres = $lingkaranProgres * (1 - $persenProgres / 100);

        $heroBadges = array_values(array_filter([
            [
                'icon' => 'calendar',
                'label' => $tahunAkademikAktif?->label() ?? 'Tahun akademik belum ditetapkan',
            ],
            $user->nim
                ? ['icon' => 'user', 'label' => 'NIM '.$user->nim]
                : null,
        ]));
    @endphp

    <div class="space-y-5 ui-stagger">
        <x-dashboard-hero
            role="mahasiswa"
            :greeting="$sapaan.', '.($user->name ?? 'Mahasiswa').' 👋'"
            :subtitle="'Ringkasan aktivitas akademik Anda · '.$today->translatedFormat('l, d F Y')"
            :badges="$heroBadges"
            cta-label="Target belajar"
            :cta-href="route('mahasiswa.target.index')"
            cta-icon="target"
        />

        <section aria-label="Ringkasan akademik" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card
                variant="anchor"
                surface="luminous"
                label="Tugas belum dikumpulkan"
                :value="$stats['belum_dikumpulkan']"
                :pill="$stats['belum_dikumpulkan'] === 0 ? 'Semua terkumpul' : 'Perlu tindak lanjut'"
                :hint="$stats['terlambat'] > 0 ? $stats['terlambat'].' tugas terlambat' : ($stats['belum_dikumpulkan'] === 0 ? 'Tidak ada tunggakan' : 'Segera selesaikan')"
                icon="clipboard"
            />
            <x-stat-card
                label="Mendekati deadline"
                :value="$stats['mendekati_deadline']"
                pill="7 hari ke depan"
                pill-tone="deadline"
                hint="Batas pengumpulan terdekat"
                icon="clock"
                tone="deadline"
            />
            <x-stat-card
                label="Ujian mendatang"
                :value="$stats['ujian_mendatang']"
                pill="Terjadwal"
                pill-tone="ujian"
                hint="Agenda ujian dipublikasikan"
                icon="exam"
                tone="ujian"
            />
            <x-stat-card
                :label="'Progres materi ('.$stats['progres_selesai'].'/'.$stats['progres_total'].')'"
                :value="number_format((float) $stats['progres_persen'], 2, ',', '.').'%'"
                pill="Kelas aktif"
                pill-tone="kuliah"
                hint="Materi selesai"
                icon="book"
                tone="kuliah"
            >
                <x-slot:visual>
                    <x-chart.donut
                        :value="$persenProgres"
                        label="Progres materi"
                        :size="36"
                        :stroke="4"
                    />
                </x-slot:visual>
            </x-stat-card>
        </section>

        <x-mahasiswa.calendar-panel
            :calendar="$calendar"
            :timeline="$timeline"
            :current-view="$currentView"
            :active-filters="$activeFilters"
            :filter-options="$filterOptions"
            :today="$today"
            route-name="mahasiswa.dashboard"
        />

        <section aria-label="Ringkasan belajar" class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <article class="rounded-card bg-card p-5 shadow-card ring-1 ring-border/60">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-tile bg-tile-lime text-tile-lime-text">
                            <x-icon name="target" class="size-5" />
                        </div>
                        <div>
                            <p class="text-sm font-bold text-text">Target belajar</p>
                            <p class="mt-1 text-xs text-muted">
                                <span class="font-semibold text-text">{{ $targetRingkasan['aktif'] }}</span> aktif
                                <span class="mx-1 text-border" aria-hidden="true">•</span>
                                <span class="font-semibold text-text">{{ $targetRingkasan['selesai'] }}</span> selesai
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('mahasiswa.target.index') }}" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-soft px-3 text-xs font-semibold text-text transition hover:bg-border focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        Kelola <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                @if ($targetRingkasan['terlambat'] > 0)
                    <div class="mt-4 inline-flex items-center gap-2 rounded-full bg-agenda-terlambat/10 px-3 py-1.5 text-xs font-semibold text-agenda-terlambat">
                        <span class="size-1.5 rounded-full bg-agenda-terlambat" aria-hidden="true"></span>
                        {{ $targetRingkasan['terlambat'] }} target terlambat
                    </div>
                @endif

                @if (count($targetRingkasan['terdekat']) > 0)
                    <ul class="mt-4 space-y-2">
                        @foreach ($targetRingkasan['terdekat'] as $target)
                            <li>
                                <a href="{{ route('mahasiswa.target.show', $target['id']) }}" class="group flex items-center justify-between gap-3 rounded-control border border-transparent px-2 py-2 text-xs transition hover:border-border hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                    <span class="flex min-w-0 items-center gap-2">
                                        <span class="size-1.5 shrink-0 rounded-full bg-link/60" aria-hidden="true"></span>
                                        <span class="min-w-0 truncate font-semibold text-text group-hover:text-link">{{ $target['judul'] }}</span>
                                    </span>
                                    <span class="shrink-0 rounded-full bg-soft px-2.5 py-1 text-xs font-medium tabular-nums text-muted group-hover:bg-card">{{ $target['deadline_label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="mt-4 rounded-control bg-soft px-4 py-4">
                        <p class="text-xs leading-5 text-muted">Belum ada target dengan deadline dalam 7 hari ke depan.</p>
                    </div>
                @endif
            </article>

            <article class="rounded-card bg-card p-5 shadow-card ring-1 ring-border/60">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="grid size-10 shrink-0 place-items-center rounded-tile bg-tile-lavender text-tile-lavender-text">
                            <x-icon name="chart" class="size-5" />
                        </div>
                        <div>
                            <p class="text-sm font-bold text-text">Progres materi</p>
                            <p class="mt-1 text-xs text-muted">
                                <span class="font-semibold text-text">{{ $progresOtomatis['selesai'] }}/{{ $progresOtomatis['total'] }}</span> materi selesai
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('mahasiswa.progres-materi.index') }}" class="inline-flex h-8 items-center gap-1.5 rounded-full bg-soft px-3 text-xs font-semibold text-text transition hover:bg-border focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        Detail <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="mt-4 flex items-center gap-4 rounded-control bg-soft px-4 py-3">
                    <x-chart.donut
                        :value="$persenProgres"
                        label="Progres materi otomatis"
                        :size="52"
                        :stroke="5"
                    />
                    <div class="min-w-0">
                        <p class="text-lg font-bold tabular-nums text-text">{{ number_format($progresOtomatis['persentase'], 0) }}%</p>
                        <p class="text-xs leading-5 text-muted">Dari seluruh materi kelas aktif yang Anda ikuti.</p>
                    </div>
                </div>

                @if (count($progresOtomatis['belum_selesai']) > 0)
                    <div class="mt-4">
                        <p class="mb-2 text-xs font-semibold text-muted">Perlu diselesaikan</p>
                        <ul class="space-y-2">
                            @foreach ($progresOtomatis['belum_selesai'] as $materi)
                                <li>
                                    <a href="{{ route('mahasiswa.materi.show', [$materi['kelas_id'], $materi['id']]) }}" class="flex items-center gap-2 rounded-control border border-border/60 bg-surface px-3 py-2.5 text-xs font-medium text-text transition hover:border-link/20 hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                        <x-icon name="file" class="h-4 w-4 shrink-0 text-link" />
                                        <span class="min-w-0 truncate">{{ $materi['judul'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div class="mt-4 rounded-control bg-soft px-4 py-4">
                        <p class="text-xs leading-5 text-muted">Belum ada materi yang perlu diselesaikan.</p>
                    </div>
                @endif
            </article>
        </section>
    </div>

    <x-slot:rightPanel>
        <x-notification-panel
            :notifications="$notifications"
            :deadlines="$deadlines"
            :next-schedules="$nextSchedules"
            :unread-count="$unreadCount"
        />
    </x-slot:rightPanel>
</x-app-layout>
