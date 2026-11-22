@props([
    'eyebrow' => '',
    'title' => '',
    'accent' => '',
    'description' => '',
    'align' => 'center',
    'inverted' => false,
    'index' => '',
])

<div data-reveal-group @class([
    'max-w-3xl',
    'mx-auto text-center' => $align === 'center',
])>
    @if ($eyebrow !== '' || $index !== '')
        <div data-reveal @class([
            'flex items-center gap-3',
            'justify-center' => $align === 'center',
        ])>
            @if ($index !== '')
                <span @class([
                    'grid size-8 shrink-0 place-items-center rounded-full text-[11px] font-bold',
                    'border border-white/20 bg-white/10 text-white' => $inverted,
                    'border border-border bg-card text-muted' => ! $inverted,
                ])>{{ $index }}</span>
            @endif

            @if ($eyebrow !== '')
                <span @class([
                    'inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-[0.14em]',
                    'bg-primary text-primary-text' => $inverted,
                    'bg-tile-lime text-primary-text' => ! $inverted,
                ])>{{ $eyebrow }}</span>
            @endif

            <span @class([
                'h-px w-8 shrink-0 bg-current opacity-20',
                'text-white' => $inverted,
                'text-text' => ! $inverted,
            ]) aria-hidden="true"></span>
        </div>
    @endif

    <h2 data-reveal @class([
        'landing-display mt-5 text-balance text-3xl font-bold leading-tight tracking-tight sm:text-4xl',
        'text-white' => $inverted,
        'text-text' => ! $inverted,
    ])>
        {{ $title }}@if ($accent !== '') <span class="relative inline-block">{{ $accent }}<span class="absolute inset-x-1 -bottom-1 h-1 rounded-full bg-primary/80" aria-hidden="true"></span></span>@endif
    </h2>

    @if ($description !== '')
        <p data-reveal @class([
            'mt-4 text-base leading-7',
            'text-white/75' => $inverted,
            'text-muted' => ! $inverted,
        ])>{{ $description }}</p>
    @endif
</div>
