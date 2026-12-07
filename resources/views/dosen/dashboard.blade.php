<x-app-layout title="Dashboard Dosen" :user="$user" :unread-count="$unreadCount" role="dosen">
    @php
        $heroBadges = array_values(array_filter([
            [
                'icon' => 'calendar',
                'label' => $tahunAkademikAktif?->label() ?? 'Tahun akademik belum ditetapkan',
            ],
            $user->nidn
                ? ['icon' => 'user', 'label' => 'NIDN '.$user->nidn]
                : null,
        ]));
    @endphp

    <div class="space-y-5 ui-stagger">
        <x-dashboard-hero
            role="dosen"
            :greeting="'Selamat datang, '.($user->name ?? 'Dosen').' 👋'"
            :subtitle="'Ringkasan kelas yang Anda ampu · '.$today->translatedFormat('l, d F Y')"
            :badges="$heroBadges"
            cta-label="Kelola kelas"
            :cta-href="route('dosen.mata-kuliah.index')"
            cta-icon="book"
        />

        <section aria-label="Ringkasan kelas" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card
                variant="anchor"
                label="Kelas diampu"
                :value="$stats['kelas_diampu']"
                :pill="$stats['kelas_diampu'] === 0 ? 'Belum ada kelas' : 'Kelas aktif'"
                :hint="$stats['kelas_diampu'] === 0 ? 'Buat kelas pertama Anda' : 'Total seluruh kelas milik Anda'"
                icon="book"
            />
            <x-stat-card
                label="Pendaftaran buka"
                :value="$stats['pendaftaran_buka']"
                :pill="$stats['pendaftaran_buka'] === 0 ? 'Tertutup' : 'Terbuka'"
                :pill-tone="$stats['pendaftaran_buka'] === 0 ? 'netral' : 'kuliah'"
                :hint="$stats['pendaftaran_buka'] === 0 ? 'Belum menerima peserta' : 'Kelas siap diikuti mahasiswa'"
                icon="check"
                tone="kuliah"
            />
            <x-stat-card
                label="Peserta aktif"
                :value="$stats['peserta_aktif']"
                pill="Terdaftar"
                pill-tone="tugas"
                hint="Dari seluruh kelas yang diampu"
                icon="user"
                tone="tugas"
            />
            <x-stat-card
                label="Jadwal kuliah"
                :value="$stats['jadwal_kuliah']"
                pill="Mingguan"
                pill-tone="akademik"
                hint="Jadwal berulang pada kelas Anda"
                icon="calendar"
                tone="akademik"
            />
        </section>

        <x-dosen.calendar-panel
            :calendar="$calendar"
            :timeline="$timeline"
            :current-view="$currentView"
            :active-filters="$activeFilters"
            :filter-options="$filterOptions"
            :today="$today"
            route-name="dosen.dashboard"
        />

        <section class="rounded-card bg-card p-5 shadow-card" aria-label="Kelas yang diampu">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-text">Kelas yang Anda ampu</h2>
                    <p class="mt-1 text-xs leading-5 text-muted">Status pendaftaran, periode aktif, jumlah peserta, dan jadwal terdekat.</p>
                </div>
                <a
                    href="{{ route('dosen.mata-kuliah.index') }}"
                    class="inline-flex h-10 w-fit items-center gap-1.5 rounded-full bg-card px-4 text-xs font-semibold text-text shadow-card transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    Kelola kelas
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            </div>

            @if ($ringkasanKelas === [])
                <div class="mt-5">
                    <x-empty-state
                        title="Belum ada kelas"
                        description="Buat kelas pertama melalui menu Mata Kuliah Saya untuk melihat ringkasan pengampu."
                        icon="book"
                    />
                </div>
            @else
                <div class="mt-5 overflow-x-auto rounded-control border border-border bg-card">
                    <table class="w-full min-w-205 border-collapse text-left text-sm">
                        <thead class="bg-soft text-xs font-semibold text-muted">
                            <tr>
                                <th scope="col" class="px-4 py-3">Mata kuliah</th>
                                <th scope="col" class="px-4 py-3">Kelas</th>
                                <th scope="col" class="px-4 py-3">Periode</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3">Peserta</th>
                                <th scope="col" class="px-4 py-3">Jadwal terdekat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-card">
                            @foreach ($ringkasanKelas as $item)
                                <tr class="align-middle transition hover:bg-soft/60">
                                    <td class="px-4 py-3">
                                        <p class="font-bold text-text">{{ $item['nama_mata_kuliah'] }}</p>
                                        <p class="mt-0.5 text-xs text-muted">{{ $item['kode_mata_kuliah'] }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a
                                            href="{{ route('dosen.mata-kuliah.show', $item['id']) }}"
                                            class="font-semibold text-link underline-offset-2 transition hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        >{{ $item['kode_kelas'] }}</a>
                                        @if ($item['nama_kelas'])
                                            <p class="mt-0.5 text-xs text-muted">{{ $item['nama_kelas'] }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-xs text-text">{{ $item['tahun_akademik'] }}</p>
                                        <x-status-badge
                                            class="mt-1"
                                            :label="$item['periode_label']"
                                            :tone="$item['periode_label'] === 'Aktif' ? 'selesai' : 'netral'"
                                        />
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-status-badge
                                            :label="$item['status_label']"
                                            :tone="$item['status_pendaftaran'] === 'buka' ? 'selesai' : 'netral'"
                                        />
                                    </td>
                                    <td class="px-4 py-3 text-xs font-semibold tabular-nums text-text">{{ $item['jumlah_peserta_aktif'] }}</td>
                                    <td class="px-4 py-3 text-xs text-muted">{{ $item['jadwal_terdekat_label'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    <x-slot:rightPanel>
        <x-dosen.ringkasan-panel
            :notifications="$notifications"
            :deadlines="$deadlines"
            :next-schedules="$nextSchedules"
            :unread-count="$unreadCount"
            :absensi-ringkasan="$absensiRingkasan"
            :tugas-ringkasan="$tugasRingkasan"
        />
    </x-slot:rightPanel>
</x-app-layout>
