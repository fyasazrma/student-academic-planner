<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai Akademik Mahasiswa</title>
    <style>
        @page { margin: 28mm 16mm 22mm 16mm; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; font-size: 10px; line-height: 1.45; color: #1f2937; }
        h1, h2, h3, p { margin: 0; }
        .header { border-bottom: 2px solid #334155; padding-bottom: 10px; margin-bottom: 14px; }
        .app-name { font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #475569; }
        .title { margin-top: 4px; font-size: 18px; font-weight: 700; color: #0f172a; }
        .subtitle { margin-top: 4px; font-size: 10px; color: #475569; }
        .meta { width: 100%; margin-top: 12px; border-collapse: collapse; }
        .meta td { padding: 2px 0; vertical-align: top; }
        .meta-label { width: 24%; color: #475569; }
        .meta-separator { width: 2%; color: #475569; }
        .meta-value { width: 74%; font-weight: 600; color: #111827; }
        .summary { margin: 0 0 10px 0; padding: 8px 10px; background-color: #f8fafc; border: 1px solid #dbe3ea; }
        .summary p { margin: 2px 0; }
        .note { margin: 0 0 10px 0; padding: 8px 10px; background-color: #fffbeb; border: 1px solid #f3d38a; color: #7a4b00; }
        table.rekap { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.rekap thead { display: table-header-group; }
        table.rekap tfoot { display: table-row-group; }
        table.rekap th, table.rekap td { border: 1px solid #cbd5e1; padding: 6px 5px; vertical-align: top; word-wrap: break-word; }
        table.rekap th { background-color: #eef2f7; color: #0f172a; font-size: 9px; font-weight: 700; text-align: left; }
        .text-center { text-align: center; }
        .muted { color: #64748b; }
        .small { font-size: 9px; }
        .footer-note { margin-top: 10px; font-size: 9px; color: #475569; }
        .page-footer { position: fixed; left: 0; right: 0; bottom: -10mm; font-size: 9px; color: #64748b; border-top: 1px solid #dbe3ea; padding-top: 4px; }
        .page-footer .left { float: left; width: 75%; }
        .page-footer .right { float: right; width: 25%; text-align: right; }
        .clearfix::after { content: ""; display: block; clear: both; }
    </style>
</head>
<body>
    @php
        $periodeLabel = $dipilih?->label() ?? 'Semua periode';
        $filterAktif = $dipilih !== null && (string) request()->query('tahun_akademik_id', '') !== '';
    @endphp

    <div class="header">
        <p class="app-name">Student Academic Planner</p>
        <h1 class="title">REKAP NILAI AKADEMIK MAHASISWA</h1>
        <p class="subtitle">Dokumen ringkasan nilai akademik mahasiswa.</p>

        <table class="meta">
            <tr>
                <td class="meta-label">Nama mahasiswa</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $mahasiswa->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">NIM</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $mahasiswa->nim ?: '-' }}</td>
            </tr>
            @if(!empty($mahasiswa->program_studi))
                <tr>
                    <td class="meta-label">Program studi</td>
                    <td class="meta-separator">:</td>
                    <td class="meta-value">{{ $mahasiswa->program_studi }}</td>
                </tr>
            @endif
            @if(!empty($mahasiswa->angkatan))
                <tr>
                    <td class="meta-label">Angkatan</td>
                    <td class="meta-separator">:</td>
                    <td class="meta-value">{{ $mahasiswa->angkatan }}</td>
                </tr>
            @endif
            <tr>
                <td class="meta-label">Tahun akademik / semester</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $periodeLabel }}</td>
            </tr>
            <tr>
                <td class="meta-label">Tanggal cetak</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $dicetakPada->copy()->locale('id')->translatedFormat('d F Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <div class="summary">
        <p><strong>IP semester:</strong> {{ $ip ?? '-' }} @if($dipilih) <span class="muted">({{ $dipilih->label() }}, {{ $totalSks }} SKS nilai lengkap)</span> @endif</p>
        <p><strong>IPK:</strong> {{ $ipk ?? '-' }} <span class="muted">(nilai terbaik per mata kuliah, sesuai perhitungan sistem)</span></p>
        <p><strong>Total SKS (semester dipilih):</strong> {{ $totalSks }} &nbsp;|&nbsp; <strong>Jumlah mata kuliah nilai lengkap:</strong> {{ $jumlahLengkap }}</p>
    </div>

    @if(! $filterAktif)
        <div class="note">
            Dokumen ini menampilkan ringkasan sesuai cakupan data yang dikembalikan sistem untuk periode yang dipilih secara default. Gunakan filter tahun akademik pada halaman Nilai Akademik untuk mengunduh PDF per periode tertentu.
        </div>
    @endif

    <table class="rekap">
        <thead>
            <tr>
                <th class="text-center" style="width: 5%;">No</th>
                <th style="width: 11%;">Kode MK</th>
                <th style="width: 24%;">Mata Kuliah</th>
                <th class="text-center" style="width: 6%;">SKS</th>
                <th class="text-center" style="width: 10%;">Nilai Akhir</th>
                <th class="text-center" style="width: 8%;">Huruf</th>
                <th class="text-center" style="width: 9%;">Bobot Mutu</th>
                <th style="width: 11%;">Status</th>
                <th style="width: 16%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($baris as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item['kode'] ?? '-' }}</td>
                    <td>{{ $item['nama'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['sks'] ?? 0 }}</td>
                    <td class="text-center">{{ $item['akhir_label'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['huruf'] ?? '-' }}</td>
                    <td class="text-center">{{ $item['bobot_mutu_label'] ?? '-' }}</td>
                    <td class="small">{{ $item['status_label'] ?? '-' }}</td>
                    <td class="small">{{ ($item['alasan_label'] ?? '') !== '' ? $item['alasan_label'] : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center muted">Belum ada data nilai untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer-note">
        Catatan: nilai 0 yang sudah dinilai tetap ditampilkan sebagai nilai. Tanda "-" berarti nilai belum tersedia. Nilai yang belum lengkap tidak ditampilkan sebagai nilai akhir final.
    </p>

    <div class="page-footer clearfix">
        <div class="left">Student Academic Planner &mdash; Rekap Nilai Akademik Mahasiswa</div>
        <div class="right">Dicetak: {{ $dicetakPada->copy()->format('d/m/Y H:i') }}</div>
    </div>
</body>
</html>
