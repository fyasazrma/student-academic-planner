<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Nilai Mahasiswa</title>
    <style>
        @page {
            margin: 28mm 16mm 22mm 16mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.45;
            color: #1f2937;
        }

        h1, h2, h3, p {
            margin: 0;
        }

        .header {
            border-bottom: 2px solid #334155;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .app-name {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #475569;
        }

        .title {
            margin-top: 4px;
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .subtitle {
            margin-top: 4px;
            font-size: 10px;
            color: #475569;
        }

        .meta {
            width: 100%;
            margin-top: 12px;
            border-collapse: collapse;
        }

        .meta td {
            padding: 2px 0;
            vertical-align: top;
        }

        .meta-label {
            width: 22%;
            color: #475569;
        }

        .meta-separator {
            width: 2%;
            color: #475569;
        }

        .meta-value {
            width: 76%;
            font-weight: 600;
            color: #111827;
        }

        .summary {
            margin: 0 0 10px 0;
            padding: 8px 10px;
            background-color: #f8fafc;
            border: 1px solid #dbe3ea;
        }

        .summary p {
            margin: 2px 0;
        }

        .warning {
            margin: 0 0 10px 0;
            padding: 8px 10px;
            background-color: #fffbeb;
            border: 1px solid #f3d38a;
            color: #7a4b00;
        }

        table.rekap {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.rekap thead {
            display: table-header-group;
        }

        table.rekap tfoot {
            display: table-row-group;
        }

        table.rekap th,
        table.rekap td {
            border: 1px solid #cbd5e1;
            padding: 6px 5px;
            vertical-align: top;
            word-wrap: break-word;
        }

        table.rekap th {
            background-color: #eef2f7;
            color: #0f172a;
            font-size: 9px;
            font-weight: 700;
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .muted {
            color: #64748b;
        }

        .small {
            font-size: 9px;
        }

        .footer-note {
            margin-top: 10px;
            font-size: 9px;
            color: #475569;
        }

        .page-footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: -10mm;
            font-size: 9px;
            color: #64748b;
            border-top: 1px solid #dbe3ea;
            padding-top: 4px;
        }

        .page-footer .left {
            float: left;
            width: 75%;
        }

        .page-footer .right {
            float: right;
            width: 25%;
            text-align: right;
        }

        .clearfix::after {
            content: "";
            display: block;
            clear: both;
        }
    </style>
</head>
<body>
    @php
        $gunakanTugas = $kelas->gunakanTugas();
        $mataKuliah = $kelas->mataKuliah;
        $tahunAkademik = $kelas->tahunAkademik;
        $periode = $tahunAkademik?->label() ?? '-';
        $semester = $tahunAkademik?->semester?->value ?? null;
        $semesterLabel = $semester ? ucfirst($semester) : '-';
    @endphp

    <div class="header">
        <p class="app-name">Student Academic Planner</p>
        <h1 class="title">REKAP NILAI MAHASISWA</h1>
        <p class="subtitle">Dokumen rekap nilai kelas mata kuliah.</p>

        <table class="meta">
            <tr>
                <td class="meta-label">Nama dosen</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $dosen->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">NIDN</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $dosen->nidn ?: '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Mata kuliah</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $mataKuliah?->nama ?? 'Mata kuliah tidak tersedia' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Kode mata kuliah</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $mataKuliah?->kode ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Kelas</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $kelas->kode_kelas ?? '-' }}@if($kelas->nama_kelas) ({{ $kelas->nama_kelas }})@endif</td>
            </tr>
            <tr>
                <td class="meta-label">Tahun akademik</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $periode }}</td>
            </tr>
            <tr>
                <td class="meta-label">Semester</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $semesterLabel }}</td>
            </tr>
            <tr>
                <td class="meta-label">Tanggal cetak</td>
                <td class="meta-separator">:</td>
                <td class="meta-value">{{ $dicetakPada->copy()->locale('id')->translatedFormat('d F Y H:i') }} WIB</td>
            </tr>
        </table>
    </div>

    <div class="summary">
        <p><strong>Ringkasan:</strong> {{ $total }} mahasiswa ditampilkan, {{ $lengkap }} nilai lengkap, {{ $belumLengkap }} belum lengkap.</p>
        <p>
            <strong>Komponen tugas:</strong>
            @if($gunakanTugas === true)
                Digunakan (bobot 10%, rata-rata tugas yang sudah dinilai).
            @elseif($gunakanTugas === false)
                Tidak digunakan (nilai akhir dinormalisasi UTS 35/90 dan UAS 55/90).
            @else
                Belum ditentukan.
            @endif
        </p>
    </div>

    @if($gunakanTugas === null)
        <div class="warning">
            Konfigurasi komponen tugas belum ditentukan. Nilai akhir belum dapat dihitung sampai dosen menetapkan apakah tugas digunakan atau tidak.
        </div>
    @endif

    <table class="rekap">
        <thead>
            <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th style="width: 14%;">NIM</th>
                <th style="width: {{ $gunakanTugas === true ? '24%' : '30%' }};">Nama Mahasiswa</th>
                <th class="text-center" style="width: 9%;">UTS</th>
                <th class="text-center" style="width: 9%;">UAS</th>
                @if($gunakanTugas === true)
                    <th class="text-center" style="width: 10%;">Tugas</th>
                @endif
                <th class="text-center" style="width: 10%;">Nilai Akhir</th>
                <th class="text-center" style="width: 8%;">Huruf</th>
                <th style="width: {{ $gunakanTugas === true ? '10%' : '14%' }};">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($baris as $item)
                @php
                    $keterangan = [];
                    if ($item['arsip']) {
                        $keterangan[] = 'Peserta nonaktif (arsip)';
                    }
                    if ($item['alasan_label'] !== '') {
                        $keterangan[] = $item['alasan_label'];
                    }
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item['nim'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td class="text-center">{{ $item['uts_label'] }}</td>
                    <td class="text-center">{{ $item['uas_label'] }}</td>
                    @if($gunakanTugas === true)
                        <td class="text-center">{{ $item['tugas_label'] }}</td>
                    @endif
                    <td class="text-center">{{ $item['akhir_label'] }}</td>
                    <td class="text-center">{{ $item['huruf'] ?? '-' }}</td>
                    <td class="small">{{ $keterangan === [] ? '-' : implode('; ', $keterangan) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $gunakanTugas === true ? 9 : 8 }}" class="text-center muted">
                        Belum ada mahasiswa yang ditampilkan pada rekap ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer-note">
        Catatan: nilai 0 yang sudah dinilai tetap ditampilkan sebagai nilai. Tanda "-" berarti nilai belum tersedia.
    </p>

    <div class="page-footer clearfix">
        <div class="left">Student Academic Planner &mdash; Rekap Nilai Mahasiswa</div>
        <div class="right">Dicetak: {{ $dicetakPada->copy()->format('d/m/Y H:i') }}</div>
    </div>
</body>
</html>
