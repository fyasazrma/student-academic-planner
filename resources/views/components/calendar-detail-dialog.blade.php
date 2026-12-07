@props([
    'detailEvents' => [],
])

@push('modals')
    <script type="application/json" id="agenda-events-data">@json($detailEvents)</script>

    {{-- Dialog detail agenda ringkas terinspirasi kartu detail referensi --}}
    <dialog
        id="agenda-detail"
        class="ui-dialog max-w-md overflow-x-hidden overflow-y-auto"
        aria-labelledby="agenda-detail-title"
    >
        <div id="agenda-detail-accent" class="h-1.5 w-full bg-agenda-tugas" aria-hidden="true"></div>

        <div class="flex items-start gap-3.5 border-b border-border px-5 py-4 dark:border-white/12">
            <div
                id="agenda-detail-badge"
                class="w-13 shrink-0 overflow-hidden rounded-control border border-border bg-card text-center shadow-card dark:border-white/12"
                aria-hidden="true"
            >
                <div id="agenda-detail-badge-month" class="bg-sidebar px-1 py-1 text-[10px] font-bold uppercase tracking-wider text-white dark:bg-primary dark:text-primary-text">
                    AGD
                </div>
                <div id="agenda-detail-badge-day" class="py-1.5 text-lg font-extrabold leading-none tabular-nums text-text">
                    --
                </div>
            </div>

            <div class="min-w-0 flex-1">
                <span id="agenda-detail-label" class="inline-flex items-center rounded-full bg-soft px-2.5 py-0.5 text-[11px] font-semibold text-link">Agenda</span>
                <h3 id="agenda-detail-title" class="mt-1.5 text-base font-bold leading-snug text-text">Detail agenda</h3>
                <p id="agenda-detail-time-wrap" class="mt-1 inline-flex items-center gap-1.5 text-xs font-medium tabular-nums text-muted">
                    <x-icon name="clock" class="size-3.5 shrink-0" />
                    <span id="agenda-detail-time">Tidak tersedia</span>
                </p>
            </div>

            <button
                type="button"
                data-agenda-close
                class="shrink-0 rounded-full p-1.5 text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                aria-label="Tutup detail agenda"
            >
                <x-icon name="close" class="size-4" />
            </button>
        </div>

        <div class="space-y-3 px-5 py-4 text-sm">
            <div data-detail-row="description" class="rounded-control bg-soft/65 p-3">
                <p class="text-[11px] font-semibold text-muted">Catatan / deskripsi</p>
                <p id="agenda-detail-description" class="mt-1 text-xs leading-5 text-text">Tidak tersedia</p>
            </div>

            <dl class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                <div data-detail-row="course" class="rounded-control bg-soft/65 px-3 py-2.5 sm:col-span-2">
                    <dt class="text-[11px] font-medium text-muted">Mata kuliah / konteks</dt>
                    <dd id="agenda-detail-course" class="mt-0.5 text-xs font-semibold text-text"></dd>
                </div>
                <div data-detail-row="date" class="rounded-control bg-soft/65 px-3 py-2.5 sm:col-span-2">
                    <dt class="text-[11px] font-medium text-muted">Tanggal agenda</dt>
                    <dd id="agenda-detail-date" class="mt-0.5 text-xs font-semibold tabular-nums text-text"></dd>
                </div>
                <div data-detail-row="start" class="rounded-control bg-soft/65 px-3 py-2.5">
                    <dt id="agenda-detail-start-label" class="text-[11px] font-medium text-muted">Tanggal mulai</dt>
                    <dd id="agenda-detail-start" class="mt-0.5 text-xs font-semibold tabular-nums text-text">Tidak tersedia</dd>
                </div>
                <div data-detail-row="end" class="rounded-control bg-soft/65 px-3 py-2.5">
                    <dt id="agenda-detail-end-label" class="text-[11px] font-medium text-muted">Tanggal selesai</dt>
                    <dd id="agenda-detail-end" class="mt-0.5 text-xs font-semibold tabular-nums text-text">Tidak tersedia</dd>
                </div>
                <div data-detail-row="published" class="rounded-control bg-soft/65 px-3 py-2.5 sm:col-span-2">
                    <dt class="text-[11px] font-medium text-muted">Dipublikasikan pada</dt>
                    <dd id="agenda-detail-published" class="mt-0.5 text-xs font-semibold tabular-nums text-text">Tidak tersedia</dd>
                </div>
                <div data-detail-row="location" class="rounded-control bg-soft/65 px-3 py-2.5">
                    <dt class="text-[11px] font-medium text-muted">Lokasi</dt>
                    <dd id="agenda-detail-location" class="mt-0.5 text-xs font-semibold text-text">Tidak tersedia</dd>
                </div>
                <div data-detail-row="status" class="rounded-control bg-soft/65 px-3 py-2.5">
                    <dt class="text-[11px] font-medium text-muted">Status</dt>
                    <dd id="agenda-detail-status" class="mt-0.5 text-xs font-semibold text-text">Tidak tersedia</dd>
                </div>
            </dl>
        </div>

        <div class="flex justify-end border-t border-border bg-soft/60 px-5 py-3 dark:border-white/12">
            <button
                type="button"
                data-agenda-close
                class="rounded-full bg-sidebar px-4 py-2 text-xs font-semibold text-white transition hover:bg-sidebar-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-primary dark:text-primary-text dark:hover:bg-primary-hover"
            >Tutup</button>
        </div>
    </dialog>

    {{-- Dialog daftar agenda per tanggal (saat klik tombol +N overflow) --}}
    <dialog
        id="agenda-day-dialog"
        class="ui-dialog max-w-md overflow-x-hidden overflow-y-auto"
        aria-labelledby="agenda-day-title"
    >
        <div class="flex items-start justify-between gap-3 border-b border-border px-5 py-4 dark:border-white/12">
            <div class="min-w-0">
                <p id="agenda-day-count" class="text-xs font-semibold text-link">Daftar agenda</p>
                <h3 id="agenda-day-title" class="mt-0.5 text-base font-bold text-text">Agenda tanggal terpilih</h3>
            </div>
            <button
                type="button"
                data-agenda-day-close
                class="shrink-0 rounded-full p-1.5 text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                aria-label="Tutup daftar agenda tanggal"
            >
                <x-icon name="close" class="size-4" />
            </button>
        </div>

        <div id="agenda-day-items" class="max-h-[60vh] space-y-2 overflow-y-auto px-5 py-4"></div>

        <div class="flex justify-end border-t border-border bg-soft/60 px-5 py-3 dark:border-white/12">
            <button
                type="button"
                data-agenda-day-close
                class="rounded-full bg-sidebar px-4 py-2 text-xs font-semibold text-white transition hover:bg-sidebar-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary dark:bg-primary dark:text-primary-text dark:hover:bg-primary-hover"
            >Tutup</button>
        </div>
    </dialog>
@endpush
