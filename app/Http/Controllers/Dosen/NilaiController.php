<?php

namespace App\Http\Controllers\Dosen;

use App\Enums\KomponenNilai;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dosen\NilaiKelasRequest;
use App\Http\Requests\Dosen\PerbaruiKonfigurasiNilaiRequest;
use App\Http\Requests\Dosen\RiwayatNilaiRequest;
use App\Http\Requests\Dosen\SimpanNilaiRequest;
use App\Services\Akademik\PenilaianService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function __construct(private readonly PenilaianService $service)
    {
    }

    public function index(NilaiKelasRequest $request): View
    {
        $daftar = $this->service->daftarKelas((int) $request->user()->getAuthIdentifier());

        return view('dosen.nilai.index', [
            'user' => $request->user(),
            'unreadCount' => $this->unreadCount(),
            'kelas' => $daftar,
            'belum_dikonfigurasi' => $daftar
                ->filter(fn (array $item): bool => $item['gunakan_tugas_label'] === 'Belum ditentukan')
                ->count(),
        ]);
    }

    public function kelas(NilaiKelasRequest $request, mixed $kelas): View
    {
        $milik = $this->service->kelasMilikDosen((int) $request->user()->getAuthIdentifier(), $kelas);

        return view('dosen.nilai.kelas', [
            'user' => $request->user(),
            'unreadCount' => $this->unreadCount(),
            ...$this->service->rekapKelas($milik),
        ]);
    }

    public function konfigurasi(
        PerbaruiKonfigurasiNilaiRequest $request,
        mixed $kelas,
    ): RedirectResponse {
        $hasil = $this->service->aturGunakanTugas(
            (int) $request->user()->getAuthIdentifier(),
            $kelas,
            $request->boolean('gunakan_tugas'),
            $request->validated('alasan'),
            $request->user(),
        );

        return redirect()
            ->route('dosen.nilai.kelas', $kelas)
            ->with($hasil['berhasil'] ? 'status' : 'error', $hasil['pesan']);
    }

    public function simpan(
        SimpanNilaiRequest $request,
        mixed $kelas,
        mixed $peserta,
        mixed $komponen,
    ): RedirectResponse {
        $hasil = $this->service->simpan(
            (int) $request->user()->getAuthIdentifier(),
            $kelas,
            $peserta,
            KomponenNilai::from((string) $komponen),
            (string) $request->validated('nilai'),
            $request->validated('alasan'),
            $request->user(),
        );

        if (! $hasil['berhasil']) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['nilai' => $hasil['pesan']]);
        }

        return redirect()
            ->route('dosen.nilai.kelas', $kelas)
            ->with('status', $hasil['pesan']);
    }

    public function riwayat(RiwayatNilaiRequest $request, mixed $kelas, mixed $peserta): View
    {
        $milik = $this->service->kelasMilikDosen((int) $request->user()->getAuthIdentifier(), $kelas);
        $pesertaMilik = $this->service->pesertaMilikKelas($milik, $peserta);

        return view('dosen.nilai.riwayat', [
            'user' => $request->user(),
            'unreadCount' => $this->unreadCount(),
            'kelas' => $milik,
            'peserta' => $pesertaMilik,
            'riwayat' => $this->service->riwayat($milik, $pesertaMilik),
        ]);
    }

    public function exportPdf(NilaiKelasRequest $request, mixed $kelas): Response
    {
        $milik = $this->service->kelasMilikDosen((int) $request->user()->getAuthIdentifier(), $kelas);
        $rekap = $this->service->rekapKelas($milik);

        $namaBerkas = $this->namaBerkasPdf($milik);

        $pdf = Pdf::loadView('dosen.nilai.pdf', [
            'dosen' => $request->user(),
            'kelas' => $rekap['kelas'],
            'baris' => $rekap['baris'],
            'total' => $rekap['total'],
            'lengkap' => $rekap['lengkap'],
            'belumLengkap' => $rekap['belum_lengkap'],
            'dicetakPada' => now(),
        ])->setPaper('a4', 'portrait');

        $pdf->render();
        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $dompdf->getCanvas()->page_text(430, 820, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 8, [0.39, 0.45, 0.55]);

        return $pdf->download($namaBerkas);
    }

    private function namaBerkasPdf(\App\Models\KelasMataKuliah $kelas): string
    {
        $kode = $kelas->mataKuliah?->kode ?? 'mata-kuliah';
        $kelasLabel = $kelas->kode_kelas ?? 'kelas';

        $nama = Str::slug($kode.'-'.$kelasLabel);
        $nama = $nama !== '' ? $nama : 'kelas';

        return 'rekap-nilai-'.$nama.'.pdf';
    }
}
