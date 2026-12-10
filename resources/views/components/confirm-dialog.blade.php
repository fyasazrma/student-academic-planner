<dialog
    id="dialog-konfirmasi-aksi"
    class="ui-dialog max-w-md"
    aria-labelledby="dialog-konfirmasi-aksi-judul"
    aria-describedby="dialog-konfirmasi-aksi-pesan"
>
    <div class="p-5 sm:p-6">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-semibold text-danger">Konfirmasi tindakan</p>
                <h2 id="dialog-konfirmasi-aksi-judul" data-confirm-dialog-title class="mt-1 text-lg font-bold text-text">
                    Konfirmasi tindakan?
                </h2>
            </div>
            <button
                type="button"
                data-confirm-dialog-close
                class="shrink-0 rounded-control border border-border p-1.5 text-muted transition hover:bg-soft hover:text-text focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                aria-label="Tutup dialog konfirmasi"
            >
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>

        <p id="dialog-konfirmasi-aksi-pesan" data-confirm-dialog-message class="mt-3 text-sm leading-6 text-muted">
            Pastikan Anda yakin sebelum melanjutkan tindakan ini.
        </p>

        <p
            data-confirm-dialog-target
            class="mt-3 hidden wrap-break-words rounded-control bg-soft px-3 py-2 text-xs font-semibold text-text"
        ></p>

        <div class="mt-6 flex flex-wrap justify-end gap-2">
            <button
                type="button"
                data-confirm-dialog-cancel
                class="rounded-control border border-border bg-card px-4 py-2 text-xs font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
            >
                Batal
            </button>
            <button
                type="button"
                data-confirm-dialog-submit
                class="rounded-full bg-danger px-4 py-2 text-xs font-bold text-white transition hover:brightness-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-danger focus-visible:ring-offset-2 focus-visible:ring-offset-card disabled:cursor-not-allowed disabled:opacity-60"
            >
                Hapus
            </button>
        </div>
    </div>
</dialog>
