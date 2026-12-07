@props([
    'label' => '',
    'tone' => 'netral',
])

@php
    $tones = [
        'netral' => 'bg-soft text-muted',
        'tugas' => 'bg-tile-lavender text-tile-lavender-text',
        'deadline' => 'bg-tile-peach text-tile-peach-text',
        'ujian' => 'bg-tile-sky text-tile-sky-text',
        'uts' => 'bg-tile-sky text-tile-sky-text',
        'uas' => 'bg-tile-sky text-tile-sky-text',
        'kuliah' => 'bg-tile-lime text-tile-lime-text',
        'akademik' => 'bg-tile-rose text-tile-rose-text',
        'pengumuman' => 'bg-tile-sand text-tile-sand-text',
        'selesai' => 'bg-tile-lime text-tile-lime-text',
        'peringatan' => 'bg-tile-sand text-tile-sand-text',
        'hadir' => 'bg-tile-lime text-tile-lime-text',
        'izin' => 'bg-tile-sand text-tile-sand-text',
        'sakit' => 'bg-tile-sand text-tile-sand-text',
        'alfa' => 'bg-tile-rose text-tile-rose-text',
        'dibuka' => 'bg-tile-lavender text-tile-lavender-text',
        'ditutup' => 'bg-soft text-muted',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex h-7 items-center rounded-full px-3 text-xs font-semibold '.($tones[$tone] ?? $tones['netral'])]) }}>
    {{ $label }}
</span>
