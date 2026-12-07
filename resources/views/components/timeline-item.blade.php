@props([
    'bar' => [],
])

@php
    $barTone = match ($bar['status'] ?? null) {
        'terlambat' => 'bg-agenda-terlambat',
        'dinilai', 'terkumpul' => 'bg-success',
        'mendekati_deadline' => 'bg-agenda-pengumuman',
        default => 'bg-agenda-tugas',
    };
@endphp

<button
    type="button"
    class="w-full rounded-control border border-border/70 bg-soft/45 p-4 text-left transition hover:border-border hover:bg-soft/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
    data-agenda-trigger="{{ $bar['event_id'] }}"
    aria-label="Lihat detail tugas {{ $bar['judul'] }}"
>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm font-bold text-text">{{ $bar['judul'] }}</p>
                <x-status-badge
                    :label="$bar['status_label']"
                    :tone="$bar['status'] === 'terlambat' ? 'deadline' : ($bar['status'] === 'dinilai' || $bar['status'] === 'terkumpul' ? 'selesai' : ($bar['status'] === 'mendekati_deadline' ? 'peringatan' : 'tugas'))"
                />
            </div>
            <p class="mt-1 text-xs text-muted">{{ $bar['mata_kuliah'] }}</p>
        </div>
        <p class="inline-flex w-fit shrink-0 items-center rounded-full border border-border/60 bg-card px-2.5 py-1 text-xs font-medium tabular-nums text-muted">{{ $bar['dipublikasikan_label'] }} → {{ $bar['deadline_label'] }}</p>
    </div>

    <div class="relative mt-4 h-7">
        <div class="absolute inset-x-0 top-1.5 h-4 rounded-full bg-border/60"></div>
        <div class="absolute top-1.5 h-4 rounded-full {{ $barTone }}" style="left: {{ $bar['bar_left'] }}%; width: {{ $bar['bar_width'] }}%;"></div>
        <div class="absolute top-1.5 size-4 -translate-x-1/2 rounded-full border-2 border-agenda-tugas bg-card shadow-card" style="left: {{ $bar['bar_left'] }}%;" title="Dipublikasikan: {{ $bar['dipublikasikan_label'] }}"></div>
        <div class="absolute top-1.5 size-4 -translate-x-1/2 rotate-45 rounded-[3px] border-2 border-card bg-agenda-terlambat shadow-card" style="left: {{ $bar['deadline_marker'] }}%;" title="Deadline: {{ $bar['deadline_label'] }}"></div>
    </div>

    <div class="mt-1.5 flex justify-between text-xs font-medium text-muted">
        <span>● Publikasi</span>
        <span>◆ Deadline</span>
    </div>
</button>
