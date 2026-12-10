<x-app-layout title="Rekap Nilai Kelas" :user="$user" :unread-count="$unreadCount" role="dosen">
    @php
        $statusTugas = $kelas->gunakanTugas();
        $labelTugas = match ($statusTugas) {
            true => 'Tugas digunakan',
            false => 'Tugas tidak digunakan',
            null => 'Belum ditentukan',
        };
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="{{ $kelas->kode_kelas }} — {{ $kelas->mataKuliah?->nama ?? 'Mata kuliah tidak tersedia' }}"
            eyebrow="Rekap nilai"
            description="Input nilai UTS dan UAS, tentukan komponen tugas, lalu pantau nilai akhir tiap mahasiswa."
        >
            <x-slot:actions>
                <a
                    href="{{ route('dosen.nilai.export-pdf', $kelas->getKey()) }}"
                    data-pdf-export
                    data-pdf-label="Menyiapkan PDF..."
                    class="inline-flex min-h-9 items-center gap-2 rounded-control border border-border bg-card px-3 py-2 text-xs font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    <x-loading-spinner data-pdf-spinner size="size-4" class="hidden" />
                    <x-icon name="file" data-pdf-icon class="h-4 w-4" />
                    <span data-pdf-label-text>Unduh PDF</span>
                </a>
                <a
                    href="{{ route('dosen.nilai.index') }}"
                    class="inline-flex min-h-9 items-center gap-2 rounded-control border border-border bg-card px-3 py-2 text-xs font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                >
                    <x-icon name="chevron-left" class="h-4 w-4" />
                    Kembali ke daftar kelas
                </a>
            </x-slot:actions>
        </x-page-header>

        @if (session('status'))
            <div role="status" class="rounded-control border border-success/30 bg-success/10 px-4 py-3 text-sm font-semibold text-text">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-control border border-danger/30 bg-danger/10 px-4 py-3 text-sm font-semibold text-text">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-control border border-danger/30 bg-danger/10 px-4 py-3 text-sm text-text">
                <p class="font-semibold">Periksa kembali input Anda.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="rounded-card bg-card p-5 shadow-card sm:p-6" aria-label="Konfigurasi komponen tugas">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-success-text">Komponen nilai</p>
                    <h2 class="mt-2 text-lg font-bold text-text">Penggunaan tugas</h2>
                    <p class="mt-2 max-w-2xl text-xs leading-5 text-muted">
                        UTS bobot 35%, UAS bobot 55%. Jika tugas digunakan, tugas bobot 10% dan diambil sebagai rata-rata
                        pengumpulan yang sudah dinilai. Jika tidak, UTS/UAS dinormalisasi dengan rasio 35/90 dan 55/90.
                    </p>
                </div>
                <x-status-badge :label="$labelTugas" :tone="$statusTugas === null ? 'peringatan' : 'selesai'" />
            </div>

            <form method="POST" action="{{ route('dosen.nilai.konfigurasi', $kelas->getKey()) }}" class="mt-5 space-y-3" data-loading-form data-loading-label="Menyimpan...">
                @csrf
                <div>
                    <label for="alasan_konfigurasi" class="block text-xs font-semibold text-muted">
                        Alasan perubahan (opsional, tercatat di riwayat)
                    </label>
                    <input
                        id="alasan_konfigurasi"
                        type="text"
                        name="alasan"
                        maxlength="255"
                        placeholder="Misalnya: komponen tugas tidak dipakai semester ini"
                        class="mt-1.5 w-full rounded-control border border-border bg-card px-3 py-2 text-sm text-text placeholder:text-muted/70 focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20"
                    >
                </div>
                <div class="flex flex-wrap gap-2">
                    <button
                        type="submit"
                        name="gunakan_tugas"
                        value="1"
                        @class([
                            'inline-flex min-h-9 items-center rounded-control px-4 py-2 text-xs font-bold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                            'bg-primary text-primary-text' => $statusTugas === true,
                            'border border-border bg-soft text-text hover:bg-card' => $statusTugas !== true,
                        ])
                    >
                        Gunakan tugas (10%)
                    </button>
                    <button
                        type="submit"
                        name="gunakan_tugas"
                        value="0"
                        @class([
                            'inline-flex min-h-9 items-center rounded-control px-4 py-2 text-xs font-bold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary',
                            'bg-primary text-primary-text' => $statusTugas === false,
                            'border border-border bg-soft text-text hover:bg-card' => $statusTugas !== false,
                        ])
                    >
                        Tanpa tugas (35/90 + 55/90)
                    </button>
                </div>
            </form>
        </section>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-stat-card label="Mahasiswa ditampilkan" :value="$total" hint="Peserta aktif dan arsip yang masih punya nilai" icon="user" tone="ujian" />
            <x-stat-card label="Nilai lengkap" :value="$lengkap" hint="UTS, UAS, dan tugas (jika dipakai) tersedia" icon="check" tone="hijau" />
            <x-stat-card label="Belum lengkap" :value="$belum_lengkap" hint="Nilai akhir belum dihitung" icon="info" tone="pengumuman" />
        </div>

        @if ($baris->isEmpty())
            <x-empty-state
                title="Belum ada mahasiswa yang ditampilkan"
                description="Daftar ini memuat peserta aktif dan arsip yang memiliki catatan nilai atau pengumpulan."
                icon="user"
            />
        @else
            <section aria-label="Rekap nilai (tabel)" class="hidden rounded-card bg-card p-5 shadow-card lg:block">
                <div class="overflow-x-auto rounded-control border border-border">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead class="bg-soft text-xs font-semibold text-muted">
                            <tr>
                                <th scope="col" class="px-4 py-3">Mahasiswa</th>
                                <th scope="col" class="px-4 py-3">UTS</th>
                                <th scope="col" class="px-4 py-3">UAS</th>
                                <th scope="col" class="px-4 py-3">Tugas</th>
                                <th scope="col" class="px-4 py-3">Akhir</th>
                                <th scope="col" class="px-4 py-3">Huruf / Bobot</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Riwayat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($baris as $item)
                                <tr class="align-middle transition hover:bg-soft/60">
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-text">{{ $item['nama'] }}</p>
                                        <p class="mt-1 text-xs tabular-nums text-muted">NIM {{ $item['nim'] }}</p>
                                        @if ($item['arsip'])
                                            <x-status-badge :label="$item['status_peserta']" tone="peringatan" />
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <form method="POST" action="{{ route('dosen.nilai.simpan', [$kelas->getKey(), $item['peserta_id'], 'uts']) }}" class="flex items-center gap-1.5" data-loading-form data-loading-label="Menyimpan...">
                                            @csrf
                                            <input
                                                type="number"
                                                name="nilai"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                value="{{ $item['uts_label'] === '-' ? '' : $item['uts_label'] }}"
                                                placeholder="-"
                                                aria-label="Nilai UTS {{ $item['nama'] }}"
                                                class="w-16 rounded-control border border-border bg-card px-2 py-1.5 text-xs tabular-nums text-text focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20"
                                            >
                                            <input
                                                type="text"
                                                name="alasan"
                                                maxlength="255"
                                                placeholder="Alasan"
                                                aria-label="Alasan perubahan UTS {{ $item['nama'] }}"
                                                class="w-24 rounded-control border border-border bg-card px-2 py-1.5 text-xs text-text placeholder:text-muted/70 focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20"
                                            >
                                            <button type="submit" class="inline-flex min-h-8.5 items-center rounded-control border border-border bg-soft px-2.5 py-1.5 text-xs font-semibold text-text transition hover:bg-card focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <form method="POST" action="{{ route('dosen.nilai.simpan', [$kelas->getKey(), $item['peserta_id'], 'uas']) }}" class="flex items-center gap-1.5" data-loading-form data-loading-label="Menyimpan...">
                                            @csrf
                                            <input
                                                type="number"
                                                name="nilai"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                value="{{ $item['uas_label'] === '-' ? '' : $item['uas_label'] }}"
                                                placeholder="-"
                                                aria-label="Nilai UAS {{ $item['nama'] }}"
                                                class="w-16 rounded-control border border-border bg-card px-2 py-1.5 text-xs tabular-nums text-text focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20"
                                            >
                                            <input
                                                type="text"
                                                name="alasan"
                                                maxlength="255"
                                                placeholder="Alasan"
                                                aria-label="Alasan perubahan UAS {{ $item['nama'] }}"
                                                class="w-24 rounded-control border border-border bg-card px-2 py-1.5 text-xs text-text placeholder:text-muted/70 focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20"
                                            >
                                            <button type="submit" class="inline-flex min-h-8.5 items-center rounded-control border border-border bg-soft px-2.5 py-1.5 text-xs font-semibold text-text transition hover:bg-card focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3 text-xs font-semibold tabular-nums text-text">{{ $item['tugas_label'] }}</td>
                                    <td class="px-4 py-3 text-sm font-bold tabular-nums text-text">{{ $item['akhir_label'] }}</td>
                                    <td class="px-4 py-3 text-xs tabular-nums text-text">
                                        {{ $item['huruf'] ?? '-' }}
                                        @if ($item['bobot_mutu_label'] !== '-')
                                            <span class="text-muted">({{ $item['bobot_mutu_label'] }})</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-status-badge :label="$item['status_label']" :tone="$item['status'] === 'lengkap' ? 'selesai' : 'peringatan'" />
                                        @if ($item['alasan_label'] !== '')
                                            <p class="mt-1 max-w-[14rem] text-[11px] leading-4 text-muted">{{ $item['alasan_label'] }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end">
                                            <a
                                                href="{{ $item['riwayat_url'] }}"
                                                class="inline-flex min-h-8.5 items-center rounded-control border border-border bg-card px-3 py-1.5 text-xs font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                            >
                                                Lihat
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section aria-label="Rekap nilai (kartu)" class="space-y-3 lg:hidden">
                @foreach ($baris as $item)
                    <article class="rounded-card bg-card p-4 shadow-card">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-text">{{ $item['nama'] }}</p>
                                <p class="mt-1 text-xs text-muted">NIM {{ $item['nim'] }}</p>
                            </div>
                            <x-status-badge :label="$item['status_label']" :tone="$item['status'] === 'lengkap' ? 'selesai' : 'peringatan'" />
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3 text-[11px] tabular-nums text-muted">
                            <p>Tugas: <span class="font-semibold text-text">{{ $item['tugas_label'] }}</span></p>
                            <p>Akhir: <span class="font-semibold text-text">{{ $item['akhir_label'] }}</span></p>
                            <p>Huruf: <span class="font-semibold text-text">{{ $item['huruf'] ?? '-' }}</span></p>
                            <p>Bobot: <span class="font-semibold text-text">{{ $item['bobot_mutu_label'] }}</span></p>
                        </div>

                        @if ($item['alasan_label'] !== '')
                            <p class="mt-3 text-[11px] leading-4 text-muted">{{ $item['alasan_label'] }}</p>
                        @endif

                        <div class="mt-4 grid gap-2 sm:grid-cols-2">
                            <form method="POST" action="{{ route('dosen.nilai.simpan', [$kelas->getKey(), $item['peserta_id'], 'uts']) }}" class="flex flex-wrap items-center gap-1.5" data-loading-form data-loading-label="Menyimpan...">
                                @csrf
                                <label class="text-[11px] font-semibold text-muted" for="uts_{{ $item['peserta_id'] }}">UTS</label>
                                <input
                                    id="uts_{{ $item['peserta_id'] }}"
                                    type="number"
                                    name="nilai"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    value="{{ $item['uts_label'] === '-' ? '' : $item['uts_label'] }}"
                                    placeholder="-"
                                    class="w-20 rounded-control border border-border bg-card px-2 py-1.5 text-xs tabular-nums text-text focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20"
                                >
                                <input
                                    type="text"
                                    name="alasan"
                                    maxlength="255"
                                    placeholder="Alasan"
                                    aria-label="Alasan perubahan UTS {{ $item['nama'] }}"
                                    class="w-full rounded-control border border-border bg-card px-2 py-1.5 text-xs text-text placeholder:text-muted/70 focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20 sm:w-24"
                                >
                                <button type="submit" class="inline-flex min-h-8.5 items-center rounded-control border border-border bg-soft px-2.5 py-1.5 text-xs font-semibold text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('dosen.nilai.simpan', [$kelas->getKey(), $item['peserta_id'], 'uas']) }}" class="flex flex-wrap items-center gap-1.5" data-loading-form data-loading-label="Menyimpan...">
                                @csrf
                                <label class="text-[11px] font-semibold text-muted" for="uas_{{ $item['peserta_id'] }}">UAS</label>
                                <input
                                    id="uas_{{ $item['peserta_id'] }}"
                                    type="number"
                                    name="nilai"
                                    min="0"
                                    max="100"
                                    step="0.01"
                                    value="{{ $item['uas_label'] === '-' ? '' : $item['uas_label'] }}"
                                    placeholder="-"
                                    class="w-20 rounded-control border border-border bg-card px-2 py-1.5 text-xs tabular-nums text-text focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20"
                                >
                                <input
                                    type="text"
                                    name="alasan"
                                    maxlength="255"
                                    placeholder="Alasan"
                                    aria-label="Alasan perubahan UAS {{ $item['nama'] }}"
                                    class="w-full rounded-control border border-border bg-card px-2 py-1.5 text-xs text-text placeholder:text-muted/70 focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20 sm:w-24"
                                >
                                <button type="submit" class="inline-flex min-h-8.5 items-center rounded-control border border-border bg-soft px-2.5 py-1.5 text-xs font-semibold text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Simpan</button>
                            </form>
                        </div>

                        <a
                            href="{{ $item['riwayat_url'] }}"
                            class="mt-4 block rounded-control border border-border bg-soft px-3 py-2 text-center text-xs font-semibold text-text transition hover:bg-card focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                        >
                            Lihat riwayat perubahan
                        </a>
                    </article>
                @endforeach
            </section>
        @endif
    </div>
</x-app-layout>
