<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\NilaiRequest;
use App\Services\Akademik\IndeksPrestasiService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function __construct(private readonly IndeksPrestasiService $service)
    {
    }

    public function index(NilaiRequest $request): View
    {
        $user = $request->user();

        return view('mahasiswa.nilai.index', [
            'user' => $user,
            'unreadCount' => $this->unreadCount(),
            ...$this->service->ringkasan(
                (int) $user->getAuthIdentifier(),
                $request->query('tahun_akademik_id'),
            ),
        ]);
    }

    public function show(NilaiRequest $request, mixed $mata_kuliah): View
    {
        $user = $request->user();
        $data = $this->service->riwayatMataKuliah(
            (int) $user->getAuthIdentifier(),
            (int) $mata_kuliah,
        );

        return view('mahasiswa.nilai.show', [
            'user' => $user,
            'unreadCount' => $this->unreadCount(),
            ...$data,
        ]);
    }

    public function exportPdf(NilaiRequest $request): Response
    {
        $user = $request->user();
        $ringkasan = $this->service->ringkasan(
            (int) $user->getAuthIdentifier(),
            $request->query('tahun_akademik_id'),
        );

        $namaBerkas = $this->namaBerkasPdf($user, $ringkasan['dipilih']?->label());

        $pdf = Pdf::loadView('mahasiswa.nilai.pdf', [
            'mahasiswa' => $user,
            'periode' => $ringkasan['periode'],
            'dipilih' => $ringkasan['dipilih'],
            'ip' => $ringkasan['ip'],
            'ipk' => $ringkasan['ipk'],
            'totalSks' => $ringkasan['total_sks'],
            'jumlahLengkap' => $ringkasan['jumlah_lengkap'],
            'baris' => $ringkasan['baris'],
            'dicetakPada' => now(),
        ])->setPaper('a4', 'portrait');

        $pdf->render();
        $dompdf = $pdf->getDomPDF();
        $font = $dompdf->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $dompdf->getCanvas()->page_text(430, 820, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 8, [0.39, 0.45, 0.55]);

        return $pdf->download($namaBerkas);
    }

    /**
     * @param mixed $mahasiswa
     */
    private function namaBerkasPdf(mixed $mahasiswa, ?string $periode): string
    {
        $nim = is_object($mahasiswa) && isset($mahasiswa->nim) ? (string) $mahasiswa->nim : 'mahasiswa';
        $periodeLabel = $periode ?: 'semua-periode';

        $nama = Str::slug($nim.'-'.$periodeLabel);
        $nama = $nama !== '' ? $nama : 'mahasiswa';

        return 'rekap-nilai-'.$nama.'.pdf';
    }
}
