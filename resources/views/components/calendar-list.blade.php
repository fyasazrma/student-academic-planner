@props([
    'events' => [],
    'emptyTitle' => 'Tidak ada agenda',
    'emptyDescription' => 'Tidak ada agenda pada periode ini untuk akun Anda.',
])

@php
    $toneByJenis = [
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
    $stripByJenis = [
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
@endphp

@if (count($events) === 0)
    <x-empty-state :title="$emptyTitle" :description="$emptyDescription" icon="calendar" />
@else
    <div class="space-y-2.5">
        @foreach ($events as $event)
            <button
                type="button"
                data-agenda-trigger="{{ $event['id'] }}"
                class="flex min-h-14 w-full items-center gap-3 rounded-control border border-border/70 border-l-[3px] {{ $stripByJenis[$event['jenis']] ?? 'border-l-border' }} bg-soft/65 p-3.5 text-left transition hover:border-border hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:border-white/10"
            >
                <span class="grid size-6 shrink-0 place-items-center {{ $toneByJenis[$event['jenis']] ?? 'bg-muted' }} rounded-full">
                    @if (($event['kind'] ?? 'point') === 'recurring')
                        <x-icon name="repeat" class="size-3 text-white" />
                    @elseif (($event['kind'] ?? 'point') === 'range')
                        <span class="h-0.5 w-2.5 rounded-full bg-white"></span>
                    @else
                        <span class="size-1.5 rounded-full bg-white"></span>
                    @endif
                </span>
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs font-medium text-muted">
                        <span class="font-semibold text-text/80">{{ $event['label'] }}</span>
                        <span aria-hidden="true">·</span>
                        <span class="tabular-nums">{{ $event['tanggal_label'] }}</span>
                        @if (! empty($event['waktu_label']) && $event['waktu_label'] !== '-')
                            <span aria-hidden="true">·</span>
                            <span class="tabular-nums">{{ $event['waktu_label'] }}</span>
                        @endif
                    </span>
                    <span class="mt-0.5 block truncate text-sm font-semibold text-text">{{ $event['judul'] }}</span>
                    @if (! empty($event['mata_kuliah']) && $event['mata_kuliah'] !== $event['judul'])
                        <span class="mt-0.5 block truncate text-xs text-muted">{{ $event['mata_kuliah'] }}</span>
                    @endif
                </span>
                <x-icon name="chevron-right" class="size-4 shrink-0 text-muted" />
            </button>
        @endforeach
    </div>
@endif
