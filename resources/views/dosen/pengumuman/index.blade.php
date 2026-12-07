<x-app-layout title="Pengumuman Kelas" :user="$user" :unread-count="$unreadCount" role="dosen">
    @php
        $statusInfo = function ($item): array {
            if ($item->dipublikasikan_pada === null) {
                return ['label' => 'Draft', 'tone' => 'netral'];
            }
            if ($item->dipublikasikan_pada->isFuture()) {
                return ['label' => 'Terjadwal', 'tone' => 'peringatan'];
            }

            return ['label' => 'Terbit', 'tone' => 'sukses'];
        };
    @endphp

    <x-page-header
        title="Pengumuman Kelas"
        eyebrow="Komunikasi kelas"
        description="Kelola pengumuman hanya untuk kelas yang Anda ampu. Mahasiswa menerima notifikasi saat pengumuman diterbitkan."
    >
        <x-slot:actions>
            <a
                href="{{ route('dosen.pengumuman.create') }}"
                class="inline-flex items-center gap-2 rounded-full bg-primary px-4 py-2.5 text-sm font-bold text-primary-text transition hover:bg-primary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2"
            >
                <x-icon name="plus" class="h-4 w-4" />
                Tambah pengumuman
            </a>
        </x-slot:actions>
    </x-page-header>

    @if (session('status'))
        <div role="status" class="mt-5 rounded-control border border-success/30 bg-success/10 px-4 py-3 text-sm font-semibold text-text">
            {{ session('status') }}
        </div>
    @endif

    <section class="mt-6 rounded-card bg-card p-5 shadow-card sm:p-6" aria-label="Daftar pengumuman kelas">
        <form method="GET" action="{{ route('dosen.pengumuman.index') }}" role="search" class="grid gap-3 sm:grid-cols-3">
            <div class="sm:col-span-2">
                <label for="q" class="block text-xs font-semibold text-text">Cari pengumuman</label>
                <div class="relative mt-2">
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
                    <input id="q" type="search" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="Judul atau isi pengumuman" autocomplete="off" class="w-full rounded-control border border-border bg-surface py-2.5 pl-10 pr-3 text-sm text-text placeholder:text-muted focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20">
                </div>
            </div>
            <div>
                <label for="status" class="block text-xs font-semibold text-text">Status</label>
                <select id="status" name="status" class="mt-2 w-full rounded-control border border-border bg-surface px-3 py-2.5 text-sm text-text focus:border-link focus:outline-none focus:ring-2 focus:ring-link/20">
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3 flex justify-end">
                <button type="submit" class="inline-flex min-h-9 items-center rounded-control border border-border bg-surface px-4 py-2 text-xs font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Terapkan filter</button>
            </div>
        </form>

        @if ($pengumuman->isEmpty())
            <div class="mt-6">
                <x-empty-state
                    title="Belum ada pengumuman kelas"
                    description="Buat pengumuman untuk menyampaikan informasi kepada mahasiswa di kelas Anda."
                    icon="info"
                />
            </div>
        @else
            <div class="mt-6 overflow-x-auto rounded-control border border-border">
                <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                    <thead class="bg-soft text-xs font-semibold text-muted">
                        <tr>
                            <th scope="col" class="px-4 py-3">Judul</th>
                            <th scope="col" class="px-4 py-3">Kelas</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-card">
                        @foreach ($pengumuman as $item)
                            @php $status = $statusInfo($item); @endphp
                            <tr class="align-middle transition hover:bg-soft/60">
                                <td class="px-4 py-3">
                                    <a href="{{ route('dosen.pengumuman.show', $item) }}" class="font-semibold text-text transition hover:text-link focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">{{ $item->judul }}</a>
                                    <p class="mt-1 line-clamp-1 text-xs text-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi ?? '', 90) }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs text-muted">{{ $item->kelasMataKuliah?->mataKuliah?->nama ?? '-' }}</td>
                                <td class="px-4 py-3"><x-status-badge :label="$status['label']" :tone="$status['tone']" /></td>
                                <td class="px-4 py-3 text-right text-xs">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('dosen.pengumuman.edit', $item) }}" class="inline-flex min-h-8.5 items-center rounded-control border border-border bg-card px-3 py-1.5 font-semibold text-text transition hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">Ubah</a>
                                        <form
                                            method="POST"
                                            action="{{ route('dosen.pengumuman.destroy', $item) }}"
                                            data-confirm-dialog
                                            data-loading-form
                                            data-loading-label="Menghapus..."
                                            data-confirm-title="Hapus pengumuman?"
                                            data-confirm-message="Pengumuman kelas yang dihapus tidak dapat dikembalikan."
                                            data-confirm-target="{{ $item->judul }}"
                                            data-confirm-submit="Hapus"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex min-h-8.5 items-center rounded-control border border-danger/30 bg-card px-3 py-1.5 font-semibold text-danger transition hover:bg-danger/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($pengumuman->hasPages())
                <div class="mt-5 border-t border-border pt-4">{{ $pengumuman->links() }}</div>
            @endif
        @endif
    </section>
</x-app-layout>