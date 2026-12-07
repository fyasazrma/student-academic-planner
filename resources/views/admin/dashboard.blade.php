<x-app-layout title="Dashboard Admin" :user="$user" :unread-count="$unreadCount" role="admin">
    @php
        $heroBadges = [
            [
                'icon' => 'calendar',
                'label' => $tahunAkademikAktif?->label() ?? 'Tahun akademik belum ditetapkan',
            ],
            [
                'icon' => 'user',
                'label' => $user?->name ?? 'Administrator',
            ],
        ];
    @endphp

    <div class="space-y-5 ui-stagger">
        <x-dashboard-hero
            role="admin"
            :greeting="'Halo, '.($user?->name ?? 'Administrator').' 👋'"
            :subtitle="'Ringkasan data akademik institusi · '.$today->translatedFormat('l, d F Y')"
            :badges="$heroBadges"
            cta-label="Kelola jadwal ujian"
            :cta-href="route('admin.jadwal-ujian.index')"
            cta-icon="exam"
        />

        <section aria-label="Ringkasan data akademik" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card
                variant="anchor"
                label="Mahasiswa aktif"
                :value="$statistik['mahasiswa_aktif']"
                pill="Status aktif"
                hint="Akun mahasiswa terdaftar"
                icon="user"
            />
            <x-stat-card
                label="Dosen aktif"
                :value="$statistik['dosen_aktif']"
                pill="Pengampu"
                pill-tone="kuliah"
                hint="Akun dosen berstatus aktif"
                icon="user"
                tone="kuliah"
            />
            <x-stat-card
                label="Mata kuliah aktif"
                :value="$statistik['mata_kuliah_aktif']"
                pill="Data induk"
                pill-tone="akademik"
                hint="Dapat digunakan pada kelas"
                icon="book"
                tone="akademik"
            />
            <x-stat-card
                label="Kelas periode aktif"
                :value="$statistik['kelas_periode_aktif']"
                :pill="$tahunAkademikAktif ? 'Periode aktif' : 'Belum aktif'"
                :pill-tone="$tahunAkademikAktif ? 'ujian' : 'netral'"
                :hint="$tahunAkademikAktif ? 'Pada '.$tahunAkademikAktif->label() : 'Tidak ada periode aktif'"
                icon="dashboard"
                tone="ujian"
            />
        </section>

        <x-admin.calendar-panel
            :calendar="$calendar"
            :timeline="$timeline"
            :current-view="$currentView"
            :active-filters="$activeFilters"
            :filter-options="$filterOptions"
            :today="$today"
            route-name="admin.dashboard"
        />
    </div>

    <x-slot:rightPanel>
        <aside class="space-y-5 ui-rise" aria-label="Agenda dan perubahan data">
            <section class="rounded-card bg-card p-5 shadow-card">
                <div class="flex items-center gap-2">
                    <x-icon name="calendar" class="size-5 text-agenda-uts" />
                    <h3 class="text-sm font-bold text-text">Agenda mendatang</h3>
                </div>

                @if ($agendaMendatang === [])
                    <x-empty-state
                        class="mt-4"
                        title="Belum ada agenda mendatang"
                        description="Agenda institusi yang dipublikasikan akan tampil di sini."
                        icon="calendar"
                    />
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($agendaMendatang as $agenda)
                            <li class="rounded-control bg-soft p-3">
                                <p class="text-xs font-medium text-muted">
                                    {{ $agenda['jenis_label'] }} · {{ $agenda['tanggal_label'] }}
                                </p>
                                <p class="mt-1 text-sm font-semibold text-text">{{ $agenda['judul'] }}</p>
                                @if ($agenda['waktu_label'])
                                    <p class="mt-0.5 text-xs text-muted">{{ $agenda['waktu_label'] }}</p>
                                @endif
                                <p class="mt-0.5 text-xs text-muted">
                                    {{ $agenda['konteks'] }}{{ $agenda['lokasi'] ? ' · '.$agenda['lokasi'] : '' }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="rounded-card bg-card p-5 shadow-card">
                <div class="flex items-center gap-2">
                    <x-icon name="list" class="size-5 text-agenda-akademik" />
                    <h3 class="text-sm font-bold text-text">Perubahan data terbaru</h3>
                </div>
                <p class="mt-1 text-xs leading-5 text-muted">Berdasarkan waktu pembaruan data induk, bukan catatan audit terpisah.</p>

                @if ($perubahanTerbaru === [])
                    <x-empty-state
                        class="mt-4"
                        title="Belum ada perubahan data"
                        description="Perubahan pada mata kuliah dan tahun akademik akan tampil di sini."
                        icon="list"
                    />
                @else
                    <ul class="mt-4 space-y-3">
                        @foreach ($perubahanTerbaru as $perubahan)
                            <li class="flex items-start gap-3 rounded-control bg-soft p-3">
                                <span class="mt-1.5 size-2 shrink-0 rounded-full bg-agenda-akademik"></span>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-muted">
                                        {{ $perubahan['jenis'] }} · {{ $perubahan['waktu_label'] }}
                                    </p>
                                    <p class="mt-1 truncate text-sm font-semibold text-text">{{ $perubahan['judul'] }}</p>
                                    <p class="mt-0.5 truncate text-xs text-muted">{{ $perubahan['keterangan'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </aside>
    </x-slot:rightPanel>
</x-app-layout>
