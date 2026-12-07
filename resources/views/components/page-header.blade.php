@props([
    'title' => '',
    'eyebrow' => '',
    'description' => '',
])

@php
    // Label kecil hanya dipakai bila membawa konteks data nyata, misalnya kode kelas atau pertemuan.
    $showEyebrow = is_string($eyebrow)
        && $eyebrow !== ''
        && (str_contains($eyebrow, '—') || preg_match('/\d/', $eyebrow) === 1);
@endphp

<div {{ $attributes->merge(['class' => 'rounded-card bg-card px-5 py-5 shadow-card sm:px-6']) }}>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between sm:gap-6">
        <div class="min-w-0">
            @if ($showEyebrow)
                <p class="inline-flex items-center rounded-full bg-soft px-2.5 py-1 text-[11px] font-semibold tracking-wide text-link">{{ $eyebrow }}</p>
            @endif
            <h1 @class([
                'text-2xl font-bold tracking-tight text-text lg:text-[2rem]',
                'mt-3' => $showEyebrow,
            ])>{{ $title }}</h1>
            @if ($description !== '')
                <p class="mt-2 max-w-2xl text-sm leading-6 text-muted">{{ $description }}</p>
            @endif
        </div>
        @if (isset($actions))
            <div class="flex flex-wrap items-center gap-2 sm:shrink-0">{{ $actions }}</div>
        @endif
    </div>
</div>
