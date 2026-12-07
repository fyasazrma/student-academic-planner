@props([
    'notifications' => collect(),
    'deadlines' => [],
    'nextSchedules' => [],
    'unreadCount' => 0,
])

@php
    $toneByType = [
        'tugas' => 'bg-agenda-tugas',
        'deadline' => 'bg-agenda-terlambat',
        'ujian' => 'bg-agenda-ujian',
        'uts' => 'bg-agenda-uts',
        'uas' => 'bg-agenda-uas',
        'kuliah' => 'bg-agenda-kuliah',
        'akademik' => 'bg-agenda-akademik',
        'pengumuman' => 'bg-agenda-pengumuman',
    ];
@endphp

<aside id="panel-notifikasi" class="space-y-4 ui-rise">
    <x-mini-calendar :deadlines="$deadlines" :next-schedules="$nextSchedules" />

    <section class="rounded-card bg-card p-5 shadow-card ring-1 ring-border/60">
        <div class="flex items-start justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="grid size-9 shrink-0 place-items-center rounded-tile bg-tile-lavender text-tile-lavender-text">
                    <x-icon name="bell" class="size-4" />
                </div>
                <div>
                    <h3 class="text-sm font-bold text-text">Notifikasi terbaru</h3>
                    <p class="mt-0.5 text-xs text-muted">Pembaruan akademik Anda</p>
                </div>
            </div>
            @if ($unreadCount > 0)
                <x-status-badge :label="$unreadCount.' baru'" tone="deadline" />
            @endif
        </div>

        <div class="mt-4 space-y-2.5">
            @forelse ($notifications as $notification)
                @php
                    $link = $notification->tautanInternal();
                @endphp
                <article class="rounded-control border border-border/60 bg-soft/70 p-3 transition hover:bg-soft">
                    <div class="flex items-start gap-2.5">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->sudahDibaca() ? 'bg-border' : 'bg-primary' }}" aria-hidden="true"></span>
                        <div class="min-w-0 flex-1">
                            @if ($link !== null)
                                <a href="{{ $link }}" class="text-xs font-semibold leading-5 text-text transition hover:text-link hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $notification->judul }}</a>
                            @else
                                <p class="text-xs font-semibold leading-5 text-text">{{ $notification->judul }}</p>
                            @endif
                            <p class="mt-1 line-clamp-2 text-xs leading-5 text-muted">{{ $notification->pesan }}</p>
                            <div class="mt-2 flex items-center justify-between gap-2 text-xs text-muted">
                                <span class="capitalize">{{ $notification->tipe }}</span>
                                <span class="tabular-nums">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <x-empty-state title="Belum ada notifikasi" description="Notifikasi akademik akan muncul di sini." icon="bell" :compact="true" />
            @endforelse
        </div>

        <a
            href="{{ route('mahasiswa.notifikasi') }}"
            class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-link underline-offset-2 transition hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Lihat semua notifikasi
            <x-icon name="chevron-right" class="size-3.5" />
        </a>
    </section>

    <section id="tugas-terdekat" class="rounded-card bg-card p-5 shadow-card ring-1 ring-border/60">
        <div class="flex items-center gap-3">
            <div class="grid size-9 shrink-0 place-items-center rounded-tile bg-tile-peach text-tile-peach-text">
                <x-icon name="clipboard" class="size-4" />
            </div>
            <div>
                <h3 class="text-sm font-bold text-text">Deadline terdekat</h3>
                <p class="mt-0.5 text-xs text-muted">Tugas yang perlu Anda perhatikan</p>
            </div>
        </div>

        <div class="mt-4 space-y-2.5">
            @forelse ($deadlines as $task)
                <article class="rounded-control border border-border/60 bg-soft/70 p-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-text">{{ $task['judul'] }}</p>
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $task['mata_kuliah'] }}</p>
                        </div>
                        <x-status-badge
                            :label="$task['status_label']"
                            :tone="$task['terlambat'] ? 'deadline' : ($task['mendekati_deadline'] ? 'peringatan' : 'tugas')"
                        />
                    </div>
                    <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-muted">
                        <x-icon name="clock" class="h-3.5 w-3.5" />
                        <span class="tabular-nums text-text">{{ $task['deadline_label'] }}</span>
                    </p>
                </article>
            @empty
                <x-empty-state title="Tidak ada deadline aktif" description="Tugas dengan deadline mendatang akan ditampilkan di sini." icon="check" :compact="true" />
            @endforelse
        </div>

        <a
            href="{{ route('mahasiswa.tugas') }}"
            class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-link underline-offset-2 transition hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        >
            Lihat semua tugas
            <x-icon name="chevron-right" class="size-3.5" />
        </a>
    </section>

    <section class="rounded-card bg-card p-5 shadow-card ring-1 ring-border/60">
        <div class="flex items-center gap-3">
            <div class="grid size-9 shrink-0 place-items-center rounded-tile bg-tile-sky text-tile-sky-text">
                <x-icon name="calendar" class="size-4" />
            </div>
            <div>
                <h3 class="text-sm font-bold text-text">Jadwal berikutnya</h3>
                <p class="mt-0.5 text-xs text-muted">Agenda terdekat dari kalender Anda</p>
            </div>
        </div>

        <div class="mt-4 space-y-2.5">
            @forelse ($nextSchedules as $schedule)
                <article class="flex gap-3 rounded-control border border-border/60 bg-soft/70 p-3">
                    <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $toneByType[$schedule['jenis']] ?? 'bg-muted' }}" aria-hidden="true"></span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate text-xs font-semibold text-text">{{ $schedule['judul'] }}</p>
                            <x-status-badge :label="$schedule['label']" :tone="$schedule['jenis']" />
                        </div>
                        <p class="mt-1 text-xs font-medium text-muted">
                            <span class="text-text">{{ $schedule['tanggal_label'] }}</span>
                            <span class="mx-1" aria-hidden="true">·</span>
                            <span class="tabular-nums">{{ $schedule['waktu_label'] ?? 'Waktu belum tersedia' }}</span>
                        </p>
                        @if ($schedule['lokasi'])
                            <p class="mt-1 inline-flex items-center gap-1 text-xs text-muted">
                                <x-icon name="map-pin" class="h-3 w-3" />
                                {{ $schedule['lokasi'] }}
                            </p>
                        @endif
                    </div>
                </article>
            @empty
                <x-empty-state title="Belum ada jadwal" description="Jadwal kuliah dan ujian akan muncul di sini." icon="calendar" :compact="true" />
            @endforelse
        </div>
    </section>
</aside>
