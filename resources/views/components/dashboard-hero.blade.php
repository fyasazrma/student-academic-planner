@props([
    'role' => 'mahasiswa',
    'greeting' => '',
    'subtitle' => '',
    'badges' => [],
    'ctaLabel' => '',
    'ctaHref' => '',
    'ctaIcon' => 'chevron-right',
])

@php
    $heroAssets = [
        'mahasiswa' => [
            'image' => 'images/dashboard/hero-mahasiswa.webp',
            'alt' => 'Ilustrasi mahasiswa belajar membaca buku dan menggunakan laptop di area perpustakaan kampus',
            'eyebrow' => 'Ruang belajar mahasiswa',
        ],
        'dosen' => [
            'image' => 'images/dashboard/hero-dosen.webp',
            'alt' => 'Ilustrasi dosen membimbing mahasiswa di ruang kuliah kampus',
            'eyebrow' => 'Ruang pengelolaan kelas',
        ],
        'admin' => [
            'image' => 'images/dashboard/hero-admin.webp',
            'alt' => 'Ilustrasi koordinator administrasi akademik di lingkungan gedung kampus',
            'eyebrow' => 'Pusat administrasi akademik',
        ],
    ];

    $asset = $heroAssets[$role] ?? $heroAssets['mahasiswa'];
@endphp

<section
    aria-label="Ringkasan sambutan dashboard"
    class="relative overflow-hidden rounded-card bg-sidebar text-white shadow-card dark:ring-1 dark:ring-white/10"
>
    <img
        src="{{ asset($asset['image']) }}"
        alt="{{ $asset['alt'] }}"
        width="3712"
        height="1152"
        loading="eager"
        decoding="async"
        fetchpriority="high"
        class="pointer-events-none absolute inset-0 h-full w-full object-cover object-[72%_center] transition-[filter] duration-200 motion-reduce:transition-none sm:object-right dark:brightness-75 dark:contrast-105"
    >

    <div
        class="pointer-events-none absolute inset-0 bg-linear-to-r from-sidebar via-sidebar/92 to-sidebar/68 sm:via-sidebar/78 sm:to-sidebar/15"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-linear-to-t from-sidebar/80 to-transparent sm:hidden"
        aria-hidden="true"
    ></div>

    <div class="relative z-10 flex min-h-[136px] flex-col justify-between gap-4 p-5 sm:min-h-[172px] sm:flex-row sm:items-end sm:gap-6 sm:p-6">
        <div class="min-w-0 max-w-2xl">
            <p class="inline-flex items-center gap-2 text-xs font-semibold text-primary/90">
                <span class="size-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                {{ $asset['eyebrow'] }}
            </p>

            <h1 class="mt-1.5 max-w-xl text-xl font-bold leading-tight tracking-tight text-white sm:text-2xl lg:text-[1.75rem]">
                {{ $greeting }}
            </h1>

            @if ($subtitle !== '')
                <p class="mt-1.5 max-w-xl text-xs leading-5 text-sidebar-text sm:text-sm">
                    {{ $subtitle }}
                </p>
            @endif

            @if ($badges !== [])
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    @foreach ($badges as $badge)
                        @if (! empty($badge['label']))
                            <span class="inline-flex min-h-8 items-center gap-1.5 rounded-full border border-white/15 bg-sidebar/75 px-3 py-1 text-xs font-medium text-white">
                                @if (! empty($badge['icon']))
                                    <x-icon :name="$badge['icon']" class="size-3.5 shrink-0 text-primary" />
                                @endif
                                <span class="truncate">{{ $badge['label'] }}</span>
                            </span>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>

        @if ($ctaLabel !== '' && $ctaHref !== '')
            <a
                href="{{ $ctaHref }}"
                class="inline-flex h-10 items-center gap-2 self-start rounded-full bg-primary px-5 text-xs font-bold text-primary-text shadow-card transition hover:-translate-y-0.5 hover:bg-primary-hover hover:shadow-card-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-sidebar motion-reduce:transition-none motion-reduce:hover:translate-y-0 sm:shrink-0 sm:self-auto"
            >
                <span>{{ $ctaLabel }}</span>
                <x-icon :name="$ctaIcon" class="size-4" />
            </a>
        @endif
    </div>
</section>
