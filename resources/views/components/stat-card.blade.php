@props([
    'label' => '',
    'value' => 0,
    'hint' => '',
    'icon' => 'info',
    'tone' => 'tugas',
    'variant' => 'default',
    'surface' => 'default',
    'pill' => '',
    'pillTone' => null,
])

@php
    $isAnchor = $variant === 'anchor';
    $isLuminousNavy = $isAnchor && $surface === 'luminous';

    $tones = [
        'tugas' => 'bg-tile-lavender text-tile-lavender-text',
        'deadline' => 'bg-tile-peach text-tile-peach-text',
        'ujian' => 'bg-tile-sky text-tile-sky-text',
        'uts' => 'bg-tile-sky text-tile-sky-text',
        'uas' => 'bg-tile-sky text-tile-sky-text',
        'kuliah' => 'bg-tile-lime text-tile-lime-text',
        'lime' => 'bg-tile-lime text-tile-lime-text',
        'hijau' => 'bg-success/15 text-success-text',
        'kuning' => 'bg-tile-sand text-tile-sand-text',
        'akademik' => 'bg-tile-rose text-tile-rose-text',
        'pengumuman' => 'bg-tile-sand text-tile-sand-text',
        'netral' => 'bg-soft text-muted',
    ];

    $tileClass = $tones[$tone] ?? $tones['tugas'];
    $badgeClass = $tones[$pillTone ?? $tone] ?? $tones['netral'];
@endphp

<article {{ $attributes->merge([
    'class' => $isLuminousNavy
        ? 'card-surface-navy flex h-full min-w-0 flex-col justify-between rounded-card p-5 text-white'
        : ($isAnchor
            ? 'flex h-full min-w-0 flex-col justify-between rounded-card bg-sidebar p-5 text-white shadow-card ring-1 ring-white/5 transition-[transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:shadow-card-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0 dark:ring-primary/25'
            : 'flex h-full min-w-0 flex-col justify-between rounded-card bg-card p-5 shadow-card ring-1 ring-border/60 transition-[transform,box-shadow] duration-200 hover:-translate-y-0.5 hover:shadow-card-hover motion-reduce:transition-none motion-reduce:hover:translate-y-0'),
]) }}>
    <div class="relative z-10 flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p @class([
                'text-xs font-medium leading-4',
                'text-white/85' => $isLuminousNavy,
                'text-sidebar-text' => $isAnchor && ! $isLuminousNavy,
                'text-muted' => ! $isAnchor,
            ])>{{ $label }}</p>
        </div>

        <div @class([
            'grid size-9 shrink-0 place-items-center rounded-tile',
            'bg-primary text-primary-text shadow-[inset_0_1px_0_rgb(255_255_255/0.55),0_2px_8px_rgb(0_0_0/0.26)]' => $isLuminousNavy,
            'bg-primary text-primary-text shadow-sm' => $isAnchor && ! $isLuminousNavy,
            $tileClass => ! $isAnchor,
        ])>
            <x-icon :name="$icon" class="size-4" />
        </div>
    </div>

    <div class="relative z-10 mt-4 flex items-end justify-between gap-3">
        <div class="min-w-0">
            <p @class([
                'leading-none tracking-tight tabular-nums',
                'card-surface-navy-num text-[2.125rem] font-extrabold text-white' => $isLuminousNavy,
                'text-3xl font-bold text-white' => $isAnchor && ! $isLuminousNavy,
                'text-2xl font-bold text-text' => ! $isAnchor,
            ])>{{ $value }}</p>
        </div>

        @if (isset($visual) && trim((string) $visual) !== '')
            <div class="shrink-0 pb-0.5">{{ $visual }}</div>
        @endif
    </div>

    @if ($pill !== '' || $hint !== '')
        <div class="relative z-10 mt-4 flex flex-wrap items-center gap-2">
            @if ($pill !== '')
                <span @class([
                    'inline-flex min-h-6 items-center rounded-full px-2.5 py-1 text-xs font-semibold leading-none',
                    'bg-primary text-primary-text shadow-[inset_0_1px_0_rgb(255_255_255/0.45),0_1px_4px_rgb(0_0_0/0.2)]' => $isLuminousNavy,
                    'bg-primary text-primary-text' => $isAnchor && ! $isLuminousNavy,
                    $badgeClass => ! $isAnchor,
                ])>{{ $pill }}</span>
            @endif

            @if ($hint !== '')
                <p @class([
                    'text-xs leading-5',
                    'text-sidebar-text/90' => $isLuminousNavy,
                    'text-sidebar-text/75' => $isAnchor && ! $isLuminousNavy,
                    'text-muted' => ! $isAnchor,
                ])>{{ $hint }}</p>
            @endif
        </div>
    @endif
</article>
