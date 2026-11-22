<!DOCTYPE html>
<html lang="id" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Student Academic Planner — Perencanaan Akademik</title>
        <meta name="description" content="Satu tempat untuk mengelola tugas, jadwal akademik, materi pembelajaran, ujian, dan progres kuliah.">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Interaksi landing memakai radio native: bekerja tanpa JavaScript. */
            .landing-panel { display: none; }
            #landing-view-calendar:checked ~ .landing-panels #landing-panel-calendar,
            #landing-view-timeline:checked ~ .landing-panels #landing-panel-timeline,
            #landing-role-mahasiswa:checked ~ .landing-role-panels #landing-panel-mahasiswa,
            #landing-role-dosen:checked ~ .landing-role-panels #landing-panel-dosen,
            #landing-role-admin:checked ~ .landing-role-panels #landing-panel-admin { display: block; }

            #landing-view-calendar:checked ~ .landing-cal-tabs label[for="landing-view-calendar"],
            #landing-view-timeline:checked ~ .landing-cal-tabs label[for="landing-view-timeline"],
            #landing-role-mahasiswa:checked ~ .landing-role-tabs label[for="landing-role-mahasiswa"],
            #landing-role-dosen:checked ~ .landing-role-tabs label[for="landing-role-dosen"],
            #landing-role-admin:checked ~ .landing-role-tabs label[for="landing-role-admin"] {
                background-color: #daf17c;
                color: #1a2200;
            }

            #landing-view-calendar:focus-visible ~ .landing-cal-tabs label[for="landing-view-calendar"],
            #landing-view-timeline:focus-visible ~ .landing-cal-tabs label[for="landing-view-timeline"] {
                outline: 2px solid #daf17c;
                outline-offset: 3px;
            }

            #landing-role-mahasiswa:focus-visible ~ .landing-role-tabs label[for="landing-role-mahasiswa"],
            #landing-role-dosen:focus-visible ~ .landing-role-tabs label[for="landing-role-dosen"],
            #landing-role-admin:focus-visible ~ .landing-role-tabs label[for="landing-role-admin"] {
                outline: 2px solid #201f31;
                outline-offset: 3px;
            }

            .landing-disclosure summary { list-style: none; cursor: pointer; }
            .landing-disclosure summary::-webkit-details-marker { display: none; }
            .landing-disclosure summary:focus-visible { outline: 2px solid #201f31; outline-offset: 2px; }
            .landing-disclosure .landing-plus { display: block; }
            .landing-disclosure .landing-minus { display: none; }
            .landing-disclosure[open] .landing-plus { display: none; }
            .landing-disclosure[open] .landing-minus { display: block; }
        </style>
    </head>
    <body data-landing class="min-h-full bg-surface font-sans text-text antialiased">
        <div data-progress class="pointer-events-none fixed inset-x-0 top-0 z-30 h-0.5 origin-left scale-x-0 bg-primary" aria-hidden="true"></div>

        @php
            $navLink = 'rounded-full px-3 py-2 text-sm font-semibold text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-primary';
            $primaryButton = 'inline-flex h-11 items-center justify-center gap-2 rounded-full bg-primary px-6 text-sm font-bold text-primary-text transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2';
            $secondaryButton = 'inline-flex h-11 items-center justify-center gap-2 rounded-full border border-border bg-card px-6 text-sm font-bold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2';
            $footerLink = 'rounded-full py-1 text-sm text-muted transition hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-primary';
            $eyebrowBase = 'inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold uppercase tracking-[0.14em]';
        @endphp

        {{-- SECTION 1 — NAVBAR --}}
        <header class="relative z-20 border-b border-border bg-card">
            <div class="mx-auto flex w-full max-w-[1400px] items-center justify-between gap-5 px-5 py-4 sm:px-8 lg:px-12">
                <a href="#beranda" data-landing-hover="link" class="flex min-w-0 items-center gap-3 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <span class="grid size-10 shrink-0 place-items-center rounded-tile bg-primary text-primary-text shadow-card">
                        <x-icon name="book" class="size-5" />
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold tracking-tight text-text sm:text-base">Student Academic Planner</span>
                        <span class="hidden text-[10px] font-bold uppercase tracking-[0.2em] text-muted sm:block">Ruang kerja akademik</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                    <a href="#fitur" data-landing-hover="link" class="{{ $navLink }}">Fitur</a>
                    <a href="#kalender" data-landing-hover="link" class="{{ $navLink }}">Kalender</a>
                    <a href="#untuk-siapa" data-landing-hover="link" class="{{ $navLink }}">Untuk Siapa</a>
                    <a href="#faq" data-landing-hover="link" class="{{ $navLink }}">FAQ</a>
                </nav>

                <div class="flex shrink-0 items-center gap-2">
                    <a href="{{ route('login') }}" data-landing-hover="button" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-full bg-primary px-5 text-sm font-bold text-primary-text transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-card">
                        Masuk <x-icon name="chevron-right" class="size-4" />
                    </a>
                    <details class="landing-disclosure lg:hidden">
                        <summary data-landing-hover="button" class="grid size-10 place-items-center rounded-full bg-soft text-text" aria-label="Buka menu navigasi">
                            <x-icon name="menu" class="size-5" />
                        </summary>
                        <nav aria-label="Navigasi mobile" class="absolute right-5 top-16 w-56 rounded-card bg-card p-3 shadow-card sm:right-8">
                            <a href="#fitur" data-landing-hover="link" class="block rounded-full px-4 py-2.5 text-sm font-semibold text-text hover:bg-soft">Fitur</a>
                            <a href="#kalender" data-landing-hover="link" class="block rounded-full px-4 py-2.5 text-sm font-semibold text-text hover:bg-soft">Kalender</a>
                            <a href="#untuk-siapa" data-landing-hover="link" class="block rounded-full px-4 py-2.5 text-sm font-semibold text-text hover:bg-soft">Untuk Siapa</a>
                            <a href="#faq" data-landing-hover="link" class="block rounded-full px-4 py-2.5 text-sm font-semibold text-text hover:bg-soft">FAQ</a>
                        </nav>
                    </details>
                </div>
            </div>
            <div class="h-1 w-full bg-primary" aria-hidden="true"></div>
        </header>

        <main>
            {{-- SECTION 2 — HERO --}}
            <section id="beranda" class="scroll-mt-24 w-full overflow-hidden bg-surface">
                <div class="mx-auto w-full max-w-[1400px] px-5 pb-20 pt-14 sm:px-8 sm:pb-28 sm:pt-20 lg:px-12 lg:pb-32">
                    <div class="grid items-center gap-14 lg:grid-cols-[0.95fr_1.05fr] lg:gap-12">
                        <div data-reveal-group class="relative z-10">
                            <span data-reveal class="{{ $eyebrowBase }} bg-tile-lime text-primary-text">
                                <x-icon name="calendar" class="size-4" /> Perencanaan akademik
                            </span>

                            <div data-reveal class="mt-7 flex items-center gap-3">
                                <span class="h-px w-12 shrink-0 bg-primary" aria-hidden="true"></span>
                                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-muted">Satu ruang untuk kuliah</span>
                            </div>

                            <h1 data-reveal class="landing-display mt-5 text-4xl font-bold leading-[1.12] tracking-tight text-text sm:text-5xl xl:text-6xl">Atur Aktivitas Kuliah. <span class="landing-highlight">Kendalikan Progres Akademik.</span></h1>

                            <p data-reveal class="mt-6 max-w-xl text-base leading-7 text-muted sm:text-lg">Satu tempat untuk mengelola tugas, jadwal akademik, materi pembelajaran, ujian, dan progres kuliah agar aktivitas perkuliahan lebih terorganisir.</p>

                            <div data-reveal class="mt-9 flex flex-wrap items-center gap-3">
                                <a href="{{ route('login') }}" data-landing-hover="button" class="{{ $primaryButton }}">Masuk ke Aplikasi <x-icon name="chevron-right" class="size-4" /></a>
                                <a href="#fitur" data-landing-hover="button" class="{{ $secondaryButton }}">Jelajahi Fitur</a>
                            </div>

                            <div data-reveal class="mt-10 grid max-w-lg grid-cols-3 gap-3 border-t border-border pt-6">
                                <div class="flex items-center gap-2 text-xs font-bold text-text">
                                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-tile-lavender"><x-icon name="clipboard" class="size-3.5" /></span> Tugas
                                </div>
                                <div class="flex items-center gap-2 text-xs font-bold text-text">
                                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-tile-sky"><x-icon name="calendar" class="size-3.5" /></span> Kalender
                                </div>
                                <div class="flex items-center gap-2 text-xs font-bold text-text">
                                    <span class="grid size-7 shrink-0 place-items-center rounded-full bg-tile-peach"><x-icon name="chart" class="size-3.5" /></span> Progres
                                </div>
                            </div>

                            <p data-reveal class="mt-6 text-sm text-muted">Akun dibuat oleh administrator. Tidak tersedia pendaftaran publik.</p>
                        </div>

                        <div data-reveal class="landing-hero-stage min-w-0 px-2 py-6 sm:px-6 sm:py-10">
                            <div class="landing-hero-grid pointer-events-none absolute inset-0 rounded-panel" aria-hidden="true"></div>
                            <div class="absolute inset-x-10 bottom-12 top-16 -rotate-3 rounded-[2rem] bg-tile-lavender/80" aria-hidden="true"></div>

                            <img
                                data-parallax="12"
                                src="{{ asset('images/landing/hero-student.png') }}"
                                width="2160"
                                height="2160"
                                alt="Ilustrasi mahasiswa mengatur tugas dan kalender akademik di laptop"
                                class="mx-auto w-full max-w-[640px] object-contain"
                                loading="eager"
                                decoding="async"
                            >

                            <div data-landing-float class="absolute -left-1 top-16 flex items-center gap-2 rounded-full bg-card px-4 py-2.5 text-xs font-bold text-text shadow-card sm:left-2">
                                <span class="grid size-7 place-items-center rounded-full bg-tile-lime text-text"><x-icon name="calendar" class="size-4" /></span>
                                Kalender akademik
                            </div>
                            <div data-landing-float class="absolute bottom-14 right-0 flex items-center gap-2 rounded-full bg-card px-4 py-2.5 text-xs font-bold text-text shadow-card sm:right-2">
                                <span class="grid size-7 place-items-center rounded-full bg-tile-peach text-text"><x-icon name="clipboard" class="size-4" /></span>
                                Tugas &amp; deadline
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION 3 — PROBLEM & SOLUTION --}}
            <section id="masalah" class="scroll-mt-24 w-full bg-soft px-5 py-16 sm:px-8 sm:py-24 lg:px-12 xl:px-16">
                @php
                    $problems = [
                        ['title' => 'Tugas tersebar di berbagai tempat.', 'body' => 'File, catatan, dan pengingat mudah terpisah sehingga sulit diketahui mana yang masih harus dikerjakan.', 'solution' => 'Kelola tugas dan pengumpulan dalam satu tempat.', 'image' => 'problem-scattered-tasks.png', 'imageAlt' => 'Ilustrasi tugas dan catatan yang tersebar di berbagai tempat'],
                        ['title' => 'Deadline mudah terlewat.', 'body' => 'Tanpa ringkasan yang jelas, batas pengumpulan bisa terlewati sebelum sempat disiapkan.', 'solution' => 'Pantau deadline melalui kalender akademik.', 'image' => 'problem-deadline.png', 'imageAlt' => 'Ilustrasi mahasiswa menghadapi tugas yang menumpuk dan deadline'],
                        ['title' => 'Jadwal akademik sulit dipantau.', 'body' => 'Kuliah, ujian, dan pengumuman datang dari banyak sumber yang berbeda-beda.', 'solution' => 'Lihat agenda akademik dalam satu tampilan.', 'image' => 'problem-academic-schedule.png', 'imageAlt' => 'Ilustrasi jadwal akademik yang bertumpuk dan sulit dipantau'],
                    ];
                @endphp

                <div class="mx-auto w-full max-w-[1400px]">
                    <x-landing.section-heading eyebrow="Masalah & Solusi" title="Kuliah Lebih Terarah," accent="Tanpa Kehilangan Jejak." description="Aplikasi membantu menyatukan informasi akademik. Kamu tetap menentukan prioritas dan mengambil tindakannya." index="01" />

                    <div data-reveal-group class="mt-14 space-y-6 sm:space-y-8">
                        @foreach ($problems as $index => $problem)
                            <article data-reveal-item class="landing-soft-frame grid items-center gap-6 rounded-panel bg-card p-5 shadow-card sm:p-8 md:grid-cols-[auto_1fr_0.9fr] md:gap-10">
                                <div class="grid size-14 shrink-0 place-items-center rounded-tile bg-tile-lime text-lg font-bold text-primary-text sm:size-16">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</div>
                                <div>
                                    <h3 class="text-xl font-bold leading-snug text-text sm:text-2xl">{{ $problem['title'] }}</h3>
                                    <p class="mt-3 max-w-xl text-sm leading-7 text-muted sm:text-base">{{ $problem['body'] }}</p>
                                    <p data-landing-hover="card" class="mt-5 inline-flex items-start gap-2 rounded-card bg-soft px-4 py-3 text-sm font-semibold text-text">
                                        <x-icon name="check" class="mt-0.5 size-4 shrink-0 text-success-text" /> {{ $problem['solution'] }}
                                    </p>
                                </div>
                                <div class="min-w-0">
                                    <img
                                        data-parallax="6"
                                        src="{{ asset('images/landing/'.$problem['image']) }}"
                                        width="2160"
                                        height="2160"
                                        alt="{{ $problem['imageAlt'] }}"
                                        class="mx-auto w-full max-w-[260px] object-contain sm:max-w-[300px]"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- SECTION 4 — ACADEMIC CALENDAR --}}
            <section id="kalender" class="scroll-mt-24 w-full bg-sidebar py-16 text-white sm:py-24">
                <div class="mx-auto w-full max-w-[1400px] px-5 sm:px-8 lg:px-12">
                    <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-end">
                        <x-landing.section-heading inverted eyebrow="Kalender Akademik" title="Semua Agenda Akademik" accent="dalam Satu Kalender." description="Pantau jadwal perkuliahan, tugas, ujian, dan pengumuman agar kamu dapat merencanakan aktivitas akademik dengan lebih teratur." index="02" />

                        <div data-reveal class="flex flex-wrap gap-2 lg:justify-end">
                            <span class="rounded-full bg-white/10 px-3.5 py-2 text-xs font-semibold text-white/80">Tugas</span>
                            <span class="rounded-full bg-white/10 px-3.5 py-2 text-xs font-semibold text-white/80">UTS &amp; UAS</span>
                            <span class="rounded-full bg-white/10 px-3.5 py-2 text-xs font-semibold text-white/80">Jadwal kuliah</span>
                            <span class="rounded-full bg-white/10 px-3.5 py-2 text-xs font-semibold text-white/80">Pengumuman</span>
                        </div>
                    </div>

                    <div class="landing-soft-frame mt-12 rounded-[2rem] border border-white/10 bg-white/5 p-3 sm:p-5">
                        <div role="group" aria-label="Pilih tampilan kalender">
                            <input type="radio" name="landing-calendar-view" id="landing-view-calendar" class="sr-only" checked>
                            <input type="radio" name="landing-calendar-view" id="landing-view-timeline" class="sr-only">

                            <div class="landing-cal-tabs mt-1 flex justify-center">
                                <div class="inline-flex rounded-full bg-card/10 p-1">
                                    <label for="landing-view-calendar" class="cursor-pointer rounded-full px-5 py-2.5 text-sm font-bold text-white/70 transition">Calendar</label>
                                    <label for="landing-view-timeline" class="cursor-pointer rounded-full px-5 py-2.5 text-sm font-bold text-white/70 transition">Timeline</label>
                                </div>
                            </div>

                            <div data-motion="panel-switch" class="landing-panels mt-7">
                                <div id="landing-panel-calendar" class="landing-panel">
                                    <x-landing.mockup-calendar />
                                </div>
                                <div id="landing-panel-timeline" class="landing-panel">
                                    <x-landing.mockup-timeline />
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="mt-6 text-center text-xs text-white/60">Ilustrasi antarmuka — contoh tampilan</p>
                </div>
            </section>

            {{-- SECTION 5 — FITUR UTAMA --}}
            <section id="fitur" class="scroll-mt-24 w-full px-5 py-16 sm:px-8 sm:py-24 lg:px-12 xl:px-16">
                <div class="mx-auto w-full max-w-[1400px]">
                    <x-landing.section-heading eyebrow="Fitur Utama" title="Fitur yang Membantu" accent="Aktivitas Akademik Lebih Terorganisir." description="Setiap fitur dirancang sesuai alur kerja mahasiswa, dosen, dan administrator di aplikasi." index="03" />

                    <div data-reveal-group class="mt-14 space-y-6">
                        {{-- Kelompok 1 — showcase tugas --}}
                        <article data-reveal-item class="grid items-center gap-8 rounded-[2rem] bg-tile-lavender p-6 sm:p-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-14">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-[0.18em] text-muted">01 / Alur tugas</span>
                                <span data-landing-float class="mt-5 grid size-12 place-items-center rounded-tile bg-card text-text shadow-card"><x-icon name="clipboard" class="size-6" /></span>
                                <h3 class="mt-5 text-2xl font-bold text-text sm:text-3xl">Manajemen Tugas</h3>
                                <p class="mt-3 leading-7 text-muted">Dosen membuat tugas pada kelas yang diajar dan melihat daftar pengumpulan. Mahasiswa melihat tugas, mengumpulkan berkas, dan dapat mengulang pengumpulan sebelum batas waktu.</p>
                                <p class="mt-4 text-sm font-semibold text-text">Tugas dan pengumpulan tersatu dalam alur yang jelas.</p>
                            </div>
                            <div class="landing-device min-w-0">
                                <div class="landing-device-bar flex items-center gap-1.5 rounded-t-panel px-4 py-2.5" aria-hidden="true">
                                    <span class="size-2 rounded-full bg-primary"></span>
                                    <span class="size-2 rounded-full bg-warning"></span>
                                    <span class="size-2 rounded-full bg-danger"></span>
                                </div>
                                <x-landing.mockup-feature variant="tasks" title="Daftar tugas" />
                            </div>
                        </article>

                        {{-- Kelompok 2 — tiga kartu pembelajaran --}}
                        <div data-reveal-group class="grid gap-6 md:grid-cols-3">
                            <article data-reveal-item class="overflow-hidden rounded-panel bg-card shadow-card">
                                <div class="h-24 bg-tile-lime"></div>
                                <div class="-mt-8 px-5 pb-5">
                                    <span class="grid size-11 place-items-center rounded-tile bg-card text-text shadow-card"><x-icon name="chart" class="size-5" /></span>
                                    <h3 class="mt-4 text-lg font-bold text-text">Materi dan Progres Pembelajaran</h3>
                                    <p class="mt-2 text-sm leading-6 text-muted">Dosen mengunggah materi. Mahasiswa membaca, mengunduh, dan memantau progres yang dihitung dari aktivitas pembelajaran.</p>
                                    <div class="mt-5"><x-landing.mockup-feature variant="progress" title="Progres materi" /></div>
                                </div>
                            </article>
                            <article data-reveal-item class="overflow-hidden rounded-panel bg-card shadow-card">
                                <div class="h-24 bg-tile-sky"></div>
                                <div class="-mt-8 px-5 pb-5">
                                    <span class="grid size-11 place-items-center rounded-tile bg-card text-text shadow-card"><x-icon name="exam" class="size-5" /></span>
                                    <h3 class="mt-4 text-lg font-bold text-text">Jadwal UTS dan UAS</h3>
                                    <p class="mt-2 text-sm leading-6 text-muted">Jadwal ujian institusi dikelola administrator dan dapat dilihat oleh dosen serta mahasiswa, termasuk di kalender akademik.</p>
                                    <div class="mt-5"><x-landing.mockup-feature variant="exam" title="Jadwal ujian" /></div>
                                </div>
                            </article>
                            <article data-reveal-item class="overflow-hidden rounded-panel bg-card shadow-card">
                                <div class="h-24 bg-tile-peach"></div>
                                <div class="-mt-8 px-5 pb-5">
                                    <span class="grid size-11 place-items-center rounded-tile bg-card text-text shadow-card"><x-icon name="check" class="size-5" /></span>
                                    <h3 class="mt-4 text-lg font-bold text-text">Absensi Perkuliahan</h3>
                                    <p class="mt-2 text-sm leading-6 text-muted">Dosen membuka sesi absensi dan memperbaiki data sesuai ketentuan. Mahasiswa mengikuti sesi yang sedang dibuka.</p>
                                    <div class="mt-5"><x-landing.mockup-feature variant="attendance" title="Rekap absensi" /></div>
                                </div>
                            </article>
                        </div>

                        {{-- Kelompok 3 — dua baris editorial --}}
                        <article data-reveal-item class="grid items-center gap-8 rounded-[2rem] bg-soft p-6 sm:p-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12">
                            <div class="landing-device min-w-0"><x-landing.mockup-feature variant="grades" title="Nilai & indeks prestasi" /></div>
                            <div>
                                <span class="text-xs font-bold uppercase tracking-[0.18em] text-muted">03 / Penilaian</span>
                                <span class="mt-5 grid size-12 place-items-center rounded-tile bg-card text-text shadow-card"><x-icon name="chart" class="size-6" /></span>
                                <h3 class="mt-5 text-2xl font-bold text-text">Nilai dan Indeks Prestasi</h3>
                                <p class="mt-3 leading-7 text-muted">Dosen mengelola komponen nilai UTS dan UAS. Mahasiswa melihat nilai akhir, IP, dan IPK yang dihitung aplikasi dari data yang tersedia.</p>
                            </div>
                        </article>

                        <article data-reveal-item class="grid items-center gap-8 rounded-[2rem] bg-soft p-6 sm:p-10 lg:grid-cols-[0.95fr_1.05fr] lg:gap-12">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-[0.18em] text-muted">04 / Kebiasaan belajar</span>
                                <span class="mt-5 grid size-12 place-items-center rounded-tile bg-card text-text shadow-card"><x-icon name="target" class="size-6" /></span>
                                <h3 class="mt-5 text-2xl font-bold text-text">Target Belajar</h3>
                                <p class="mt-3 leading-7 text-muted">Mahasiswa membuat target belajar, menandai capaian, dan mencatat target yang masih berjalan sesuai kebutuhan sendiri.</p>
                            </div>
                            <div class="landing-device min-w-0"><x-landing.mockup-feature variant="target" title="Target belajar" /></div>
                        </article>

                        {{-- Penutup fitur --}}
                        <article data-reveal-item class="grid items-center gap-8 rounded-[2rem] bg-tile-sand p-6 sm:p-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-[0.18em] text-muted">05 / Keterlibatan</span>
                                <span data-landing-float class="mt-5 grid size-12 place-items-center rounded-tile bg-card text-text shadow-card"><x-icon name="bell" class="size-6" /></span>
                                <h3 class="mt-5 text-2xl font-bold text-text sm:text-3xl">Notifikasi dan Pengumuman</h3>
                                <p class="mt-3 leading-7 text-muted">Notifikasi tampil di dalam aplikasi. Pengumuman akademik diterbitkan oleh administrator dan dosen sesuai cakupan perannya, lalu dapat dibaca oleh mahasiswa.</p>
                            </div>
                            <div class="landing-device min-w-0"><x-landing.mockup-feature variant="notification" title="Notifikasi terbaru" /></div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- SECTION 6 — UNTUK SIAPA --}}
            <section id="untuk-siapa" class="scroll-mt-24 w-full bg-soft px-5 py-16 sm:px-8 sm:py-24 lg:px-12 xl:px-16">
                <div class="mx-auto w-full max-w-[1400px]">
                    <x-landing.section-heading eyebrow="Untuk Siapa" title="Dirancang untuk" accent="Setiap Peran Akademik." description="Hak akses dibedakan agar setiap peran hanya mengelola data yang menjadi tanggung jawabnya." index="04" />

                    @php
                        $roles = [
                            ['id' => 'mahasiswa', 'name' => 'Mahasiswa', 'image' => 'role-student.png', 'imageAlt' => 'Ilustrasi mahasiswa dengan daftar aktivitas akademik', 'tone' => 'bg-tile-lime', 'summary' => 'Fokus pada tugas, materi, jadwal, dan progres sendiri.', 'items' => [
                                'Melihat kalender akademik', 'Melihat dan mengumpulkan tugas', 'Mengakses materi pembelajaran', 'Memantau progres pembelajaran', 'Mengikuti sesi absensi', 'Melihat jadwal UTS dan UAS', 'Melihat nilai serta IP/IPK', 'Mengatur target belajar', 'Membaca notifikasi dan pengumuman', 'Bergabung ke kelas menggunakan kunci kelas',
                            ]],
                            ['id' => 'dosen', 'name' => 'Dosen', 'image' => 'role-lecturer.png', 'imageAlt' => 'Ilustrasi dosen yang mengelola kelas dan tugas', 'tone' => 'bg-tile-sky', 'summary' => 'Mengelola kelas, materi, tugas, absensi, dan penilaian.', 'items' => [
                                'Mengelola kelas mata kuliah', 'Mengelola tugas kelas', 'Mengunggah materi pembelajaran', 'Mengelola sesi absensi', 'Memperbaiki data absensi sesuai ketentuan', 'Mengelola komponen penilaian dan nilai', 'Melihat jadwal ujian', 'Mengelola pengumuman kelas', 'Membuat dan mengelola kunci kelas',
                            ]],
                            ['id' => 'admin', 'name' => 'Admin', 'image' => 'role-admin.png', 'imageAlt' => 'Ilustrasi administrator yang mengelola data akademik', 'tone' => 'bg-tile-peach', 'summary' => 'Menyiapkan data akademik dan mengelola akses pengguna.', 'items' => [
                                'Mengelola pengguna', 'Mengelola data mahasiswa dan dosen', 'Mengelola mata kuliah', 'Mengelola tahun akademik', 'Mengelola jadwal kuliah dan ujian', 'Mengelola pengumuman institusi',
                            ]],
                        ];
                    @endphp

                    <div class="mx-auto mt-12 max-w-6xl">
                        <div role="group" aria-label="Pilih peran pengguna">
                            <input type="radio" name="landing-role" id="landing-role-mahasiswa" class="sr-only" checked>
                            <input type="radio" name="landing-role" id="landing-role-dosen" class="sr-only">
                            <input type="radio" name="landing-role" id="landing-role-admin" class="sr-only">

                            <div data-reveal-group class="landing-role-tabs mt-2 flex flex-wrap justify-center gap-2">
                                @foreach ($roles as $role)
                                    <label data-reveal for="landing-role-{{ $role['id'] }}" class="cursor-pointer rounded-full bg-card px-5 py-2.5 text-sm font-bold text-muted shadow-card transition">{{ $role['name'] }}</label>
                                @endforeach
                            </div>

                            <div data-motion="panel-switch" class="landing-role-panels mt-10">
                                @foreach ($roles as $role)
                                    <div id="landing-panel-{{ $role['id'] }}" class="landing-panel">
                                        <div data-landing-hover="card" class="landing-soft-frame grid items-center gap-8 rounded-[2rem] bg-card p-6 shadow-card sm:p-10 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">
                                            <div class="{{ $role['tone'] }} relative min-w-0 rounded-panel p-5 sm:p-8">
                                                <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-muted">Peran / {{ $role['name'] }}</span>
                                                <img
                                                    src="{{ asset('images/landing/'.$role['image']) }}"
                                                    width="2160"
                                                    height="2160"
                                                    alt="{{ $role['imageAlt'] }}"
                                                    class="mx-auto mt-3 w-full max-w-[320px] object-contain"
                                                    loading="lazy"
                                                    decoding="async"
                                                >
                                            </div>
                                            <div>
                                                <h3 class="text-2xl font-bold text-text sm:text-3xl">{{ $role['name'] }}</h3>
                                                <p class="mt-2 text-sm leading-7 text-muted">{{ $role['summary'] }}</p>
                                                <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                                                    @foreach ($role['items'] as $item)
                                                        <li class="flex items-start gap-2 text-sm text-text">
                                                            <x-icon name="check" class="mt-0.5 size-4 shrink-0 text-success-text" /> {{ $item }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <p class="mt-6 border-t border-border pt-4 text-xs font-semibold uppercase tracking-[0.12em] text-muted">Akses sesuai tanggung jawab peran</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION 7 — HOW IT WORKS --}}
            <section id="cara-kerja" class="scroll-mt-24 w-full px-5 py-16 sm:px-8 sm:py-24 lg:px-12 xl:px-16">
                <div class="mx-auto w-full max-w-[1400px]">
                    <x-landing.section-heading eyebrow="Cara Kerja" title="Mulai Gunakan" accent="Student Academic Planner." description="Empat langkah untuk memakai aplikasi. Seluruh akun disiapkan oleh administrator." index="05" />

                    @php
                        $steps = [
                            ['title' => 'Akun disiapkan admin', 'body' => 'Administrator membuat akun mahasiswa dan dosen. Tidak tersedia pendaftaran publik.'],
                            ['title' => 'Persiapan akademik', 'body' => 'Administrator menyiapkan tahun akademik, mata kuliah, dan jadwal akademik.'],
                            ['title' => 'Pengelolaan kelas', 'body' => 'Dosen menyiapkan kelas, materi, tugas, sesi absensi, dan kunci gabung kelas.'],
                            ['title' => 'Aktivitas mahasiswa', 'body' => 'Mahasiswa bergabung ke kelas dengan kunci, lalu mengelola tugas, materi, dan target belajar.'],
                        ];
                    @endphp

                    <div class="mt-14 grid items-start gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
                        <div data-reveal class="landing-hero-stage min-w-0 px-3 py-8 sm:px-8 sm:py-12">
                            <div class="landing-hero-grid pointer-events-none absolute inset-0 rounded-panel" aria-hidden="true"></div>
                            <img
                                data-parallax="6"
                                src="{{ asset('images/landing/how-it-works.png') }}"
                                width="2160"
                                height="2160"
                                alt="Ilustrasi alur penggunaan aplikasi dari penyiapan akun hingga aktivitas mahasiswa"
                                class="relative mx-auto w-full max-w-[560px] object-contain"
                                loading="lazy"
                                decoding="async"
                            >
                            <p class="relative mt-2 text-center text-xs font-semibold uppercase tracking-[0.16em] text-muted">Alur internal aplikasi</p>
                        </div>

                        <div data-reveal-group class="space-y-8">
                            @foreach ($steps as $index => $step)
                                <article data-reveal-item class="landing-step relative pl-16">
                                    <span class="landing-step-dot absolute left-0 top-0 grid size-10 place-items-center rounded-full bg-primary text-sm font-bold text-primary-text">{{ $index + 1 }}</span>
                                    <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-muted">Langkah {{ $index + 1 }}</span>
                                    <h3 class="mt-1 text-lg font-bold text-text">{{ $step['title'] }}</h3>
                                    <p class="mt-2 text-sm leading-7 text-muted">{{ $step['body'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION 8 — FAQ --}}
            <section id="faq" class="scroll-mt-24 w-full bg-soft px-5 py-16 sm:px-8 sm:py-24 lg:px-12 xl:px-16">
                <div class="mx-auto w-full max-w-[1400px]">
                    <x-landing.section-heading eyebrow="FAQ" title="Pertanyaan yang" accent="Sering Diajukan." index="06" />

                    @php
                        $faqs = [
                            ['Bagaimana cara mendapatkan akun?', 'Akun mahasiswa dan dosen dibuat oleh administrator. Hubungi administrator untuk mendapatkan akses.'],
                            ['Apakah saya bisa mendaftar sendiri?', 'Tidak. Tidak tersedia pendaftaran publik pada aplikasi ini. Pengguna dengan akun dapat langsung masuk melalui halaman login.'],
                            ['Bagaimana jika saya lupa password?', 'Hubungi administrator untuk mendapatkan bantuan terkait akses akun. Saat ini belum tersedia fitur pemulihan password mandiri melalui email.'],
                            ['Apakah mahasiswa dapat melihat jadwal UTS dan UAS?', 'Ya. Mahasiswa dapat melihat jadwal UTS dan UAS melalui menu Jadwal Ujian serta kalender akademik.'],
                            ['Apakah dosen dapat mengelola materi dan tugas?', 'Ya. Dosen dapat mengunggah materi dan mengelola tugas pada kelas mata kuliah yang diajar.'],
                            ['Apakah aplikasi dapat digunakan melalui ponsel?', 'Ya. Tampilan aplikasi responsif dan dapat dibuka pada layar ponsel, tablet, dan desktop.'],
                            ['Apakah semua pengguna memiliki akses yang sama?', 'Tidak. Hak akses dibedakan antara mahasiswa, dosen, dan administrator agar setiap peran hanya mengelola data yang menjadi tanggung jawabnya.'],
                        ];
                    @endphp

                    <div class="mt-12 grid gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-14">
                        <div data-reveal class="landing-soft-frame rounded-panel bg-card p-7 shadow-card sm:p-9">
                            <span class="grid size-11 place-items-center rounded-tile bg-tile-lime text-text"><x-icon name="bell" class="size-5" /></span>
                            <h3 class="mt-5 text-2xl font-bold leading-snug text-text">Butuh informasi sebelum masuk?</h3>
                            <p class="mt-3 text-sm leading-7 text-muted">Akses akun dan data akademik disiapkan oleh administrator. Jika ada pertanyaan lain, silakan masuk melalui halaman login yang tersedia.</p>
                            <a href="{{ route('login') }}" data-landing-hover="button" class="mt-6 inline-flex h-10 items-center gap-2 rounded-full bg-primary px-5 text-sm font-bold text-primary-text transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                                Masuk <x-icon name="chevron-right" class="size-4" />
                            </a>
                        </div>

                        <div data-reveal-group class="space-y-3">
                            @foreach ($faqs as $faq)
                                <details data-reveal-item class="landing-disclosure overflow-hidden rounded-card bg-card px-5 py-4 shadow-card">
                                    <summary data-landing-hover="link" class="flex items-center justify-between gap-4 text-left text-sm font-bold text-text sm:text-base">
                                        {{ $faq[0] }}
                                        <span class="grid size-7 shrink-0 place-items-center rounded-full bg-soft text-text" aria-hidden="true">
                                            <x-icon name="plus" class="landing-plus size-4" />
                                            <x-icon name="close" class="landing-minus size-4" />
                                        </span>
                                    </summary>
                                    <p class="mt-3 border-t border-border pt-3 text-sm leading-7 text-muted">{{ $faq[1] }}</p>
                                </details>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            {{-- SECTION 9 — CLOSING CTA --}}
            <section id="mulai" class="scroll-mt-24 w-full overflow-hidden bg-sidebar py-16 text-white sm:py-24">
                <div class="mx-auto w-full max-w-[1400px] px-5 sm:px-8 lg:px-12">
                    <div class="grid items-center gap-12 lg:grid-cols-[1.15fr_0.85fr] lg:gap-16">
                        <div data-reveal>
                            <span class="{{ $eyebrowBase }} bg-primary text-primary-text">Siap digunakan</span>
                            <h2 class="mt-6 text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-5xl">Mulai Kelola Aktivitas Akademik dengan <span class="landing-highlight">Lebih Terarah.</span></h2>
                            <p class="mt-6 max-w-xl text-base leading-7 text-white/75">Akses Student Academic Planner dan kelola kebutuhan akademikmu melalui satu platform.</p>
                            <a href="{{ route('login') }}" data-landing-hover="button" class="mt-9 inline-flex h-12 items-center justify-center gap-2 rounded-full bg-primary px-7 text-sm font-bold text-primary-text transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-sidebar">
                                Masuk ke Akun Anda <x-icon name="chevron-right" class="size-4" />
                            </a>
                            <p class="mt-5 text-sm text-white/60">Akun pengguna disiapkan oleh administrator.</p>
                        </div>
                        <div data-reveal class="landing-cta-orbit relative min-w-0 px-4 py-8 sm:px-8">
                            <img
                                data-parallax="10"
                                src="{{ asset('images/landing/closing-academic.png') }}"
                                width="2160"
                                height="2160"
                                alt="Ilustrasi mahasiswa menyelesaikan rencana akademik"
                                class="relative mx-auto w-full max-w-[340px] object-contain"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- SECTION 10 — FOOTER --}}
        <footer class="w-full bg-card px-5 py-14 sm:px-8 lg:px-12 xl:px-16">
            <div class="mx-auto w-full max-w-[1400px]">
                <div class="h-1 w-16 rounded-full bg-primary" aria-hidden="true"></div>
                <div class="mt-8 grid gap-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 place-items-center rounded-tile bg-primary text-primary-text shadow-card"><x-icon name="book" class="size-5" /></span>
                            <span class="text-sm font-bold text-text">Student Academic Planner</span>
                        </div>
                        <p class="mt-4 max-w-sm text-sm leading-7 text-muted">Sistem perencanaan akademik dan pembelajaran untuk mahasiswa, dosen, dan administrator dalam satu aplikasi.</p>
                        <p class="mt-5 inline-flex rounded-full bg-soft px-3 py-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-muted">Sistem internal</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-text">Navigasi</p>
                        <div class="mt-3 flex flex-col items-start gap-1.5">
                            <a href="#fitur" data-landing-hover="link" class="{{ $footerLink }}">Fitur</a>
                            <a href="#kalender" data-landing-hover="link" class="{{ $footerLink }}">Kalender</a>
                            <a href="#untuk-siapa" data-landing-hover="link" class="{{ $footerLink }}">Untuk Siapa</a>
                            <a href="#faq" data-landing-hover="link" class="{{ $footerLink }}">FAQ</a>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-text">Akses</p>
                        <div class="mt-3 flex flex-col items-start gap-1.5">
                            <a href="{{ route('login') }}" data-landing-hover="link" class="{{ $footerLink }}">Masuk</a>
                            <a href="#cara-kerja" data-landing-hover="link" class="{{ $footerLink }}">Cara Kerja</a>
                            <a href="#beranda" data-landing-hover="link" class="{{ $footerLink }}">Beranda</a>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-text">Catatan</p>
                        <p class="mt-3 text-sm leading-6 text-muted">Akun dibuat oleh administrator. Tidak tersedia pendaftaran publik.</p>
                    </div>
                </div>
                <p class="mt-10 border-t border-border pt-6 text-xs text-muted">Student Academic Planner</p>
            </div>
        </footer>
    </body>
</html>
