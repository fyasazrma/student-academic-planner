@props([
    'title' => 'Belum ada data',
    'description' => '',
    'icon' => 'info',
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-card border border-dashed border-border/80 text-center '.($compact ? 'bg-soft/70 px-4 py-5' : 'bg-soft/60 px-6 py-10')]) }}>
    <div class="grid {{ $compact ? 'size-10' : 'size-12' }} shrink-0 place-items-center rounded-tile bg-card text-muted shadow-card ring-1 ring-border/60">
        <x-icon :name="$icon" class="{{ $compact ? 'size-4' : 'size-5' }}" />
    </div>
    <p class="{{ $compact ? 'mt-3' : 'mt-4' }} text-sm font-semibold text-text">{{ $title }}</p>
    @if ($description !== '')
        <p class="{{ $compact ? 'mt-1.5 leading-5' : 'mt-1.5 leading-6' }} max-w-sm text-xs text-muted">{{ $description }}</p>
    @endif
    @if (isset($slot) && trim((string) $slot) !== '')
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
