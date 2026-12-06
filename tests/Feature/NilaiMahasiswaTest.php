<?php

namespace Tests\Feature;

use App\Enums\KomponenNilai;
use App\Models\Nilai;
use App\Models\User;
use App\Services\Akademik\IndeksPrestasiService;
use App\Services\Akademik\PenilaianService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatDataNilai;
use Tests\TestCase;

class NilaiMahasiswaTest extends TestCase
{
    use MembuatDataNilai;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Carbon::setTestNow('2026-11-19 09:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_halaman_nilai_hanya_untuk_mahasiswa(): void
    {
        $mahasiswa = $this->mahasiswaNilai();

        $this->get(route('mahasiswa.nilai'))->assertRedirect(route('login'));
        $this->actingAs($this->dosenNilai())->get(route('mahasiswa.nilai'))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get(route('mahasiswa.nilai'))->assertForbidden();
        $this->actingAs($mahasiswa)->get(route('mahasiswa.nilai'))->assertOk();
    }

    public function test_mahasiswa_hanya_melihat_mata_kuliah_yang_diikutinya(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $mahasiswa = $this->mahasiswaNilai();
        $mahasiswaLain = $this->mahasiswaNilai();

        $mkSendiri = $this->mataKuliahNilai('MK-SENDIRI');
        $mkLain = $this->mataKuliahNilai('MK-LAIN');
        $kelasSendiri = $this->kelasNilai($dosen, $mkSendiri, $tahun, 'AMS', true);
        $kelasLain = $this->kelasNilai($dosen, $mkLain, $tahun, 'AML', true);

        $pesertaSendiri = $this->pesertaNilai($kelasSendiri, $mahasiswa);
        $pesertaLain = $this->pesertaNilai($kelasLain, $mahasiswaLain);
        $tugasSendiri = $this->tugasNilai($kelasSendiri, $dosen);
        $tugasLain = $this->tugasNilai($kelasLain, $dosen);
        $this->kumpulkanNilai($tugasSendiri, $pesertaSendiri, '80', $dosen);
        $this->kumpulkanNilai($tugasLain, $pesertaLain, '100', $dosen);
        $this->nilaiKomponen($pesertaSendiri, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaSendiri, KomponenNilai::Uas, '80', $dosen);
        $this->nilaiKomponen($pesertaLain, KomponenNilai::Uts, '100', $dosen);
        $this->nilaiKomponen($pesertaLain, KomponenNilai::Uas, '100', $dosen);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.nilai'))
            ->assertOk()
            ->assertSee('MK-SENDIRI')
            ->assertDontSee('MK-LAIN');

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.nilai.show', $mkLain->getKey()))
            ->assertForbidden();

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.nilai.show', $mkSendiri->getKey()))
            ->assertOk()
            ->assertSee('Dihitung untuk IPK');
    }

    public function test_halaman_menampilkan_nilai_akhir_huruf_dan_bobot(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $mahasiswa = $this->mahasiswaNilai();
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-TAMPIL', 3), $tahun, 'AMT', false);
        $peserta = $this->pesertaNilai($kelas, $mahasiswa);
        $this->nilaiKomponen($peserta, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($peserta, KomponenNilai::Uas, '90', $dosen);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.nilai'))
            ->assertOk()
            ->assertSee('86.11')
            ->assertSee('4.00')
            ->assertSee('Lengkap');
    }

    public function test_ip_semester_memakai_nilai_pengambilan_dan_ipk_memakai_nilai_terbaik(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai();
        $mataKuliah = $this->mataKuliahNilai('MK-ULANG', 3);
        $tahunAwal = $this->tahunNilai(2025);
        $tahunAkhir = $this->tahunNilai(2026);
        $kelasAwal = $this->kelasNilai($dosen, $mataKuliah, $tahunAwal, 'AUA', false);
        $kelasAkhir = $this->kelasNilai($dosen, $mataKuliah, $tahunAkhir, 'AUB', false);

        $pesertaAwal = $this->pesertaNilai($kelasAwal, $mahasiswa);
        $pesertaAkhir = $this->pesertaNilai($kelasAkhir, $mahasiswa);
        $this->nilaiKomponen($pesertaAwal, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaAwal, KomponenNilai::Uas, '80', $dosen);
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uts, '60', $dosen);
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uas, '60', $dosen);

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);

        $this->assertSame('4.00', $service->semester($mahasiswa->getKey(), $tahunAwal->getKey())['ip']);
        $this->assertSame('2.00', $service->semester($mahasiswa->getKey(), $tahunAkhir->getKey())['ip']);

        $ipk = $service->ipk($mahasiswa->getKey());
        $this->assertSame('4.00', $ipk['ipk']);
        $this->assertSame(3, $ipk['total_sks']);
        $this->assertCount(1, $ipk['baris']);
        $this->assertSame($pesertaAwal->getKey(), $ipk['baris']->first()['peserta_id']);
    }

    public function test_nilai_e_tetap_masuk_denominator_ipk(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai();
        $tahun = $this->tahunNilai(2026);
        $kelasA = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-A', 3), $tahun, 'AEA', false);
        $kelasE = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-E', 2), $tahun, 'AEB', false);

        foreach ([[$kelasA, '80'], [$kelasE, '0']] as [$kelas, $angka]) {
            $peserta = $this->pesertaNilai($kelas, $mahasiswa);
            $this->nilaiKomponen($peserta, KomponenNilai::Uts, $angka, $dosen);
            $this->nilaiKomponen($peserta, KomponenNilai::Uas, $angka, $dosen);
        }

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);
        $ipk = $service->ipk($mahasiswa->getKey());

        $this->assertSame('2.40', $ipk['ipk']);
        $this->assertSame(5, $ipk['total_sks']);
    }

    public function test_tie_break_ipk_memilih_periode_paling_awal(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai();
        $mataKuliah = $this->mataKuliahNilai('MK-TIE', 3);
        $tahunAwal = $this->tahunNilai(2025);
        $tahunAkhir = $this->tahunNilai(2026);

        $pesertaAwal = $this->pesertaNilai(
            $this->kelasNilai($dosen, $mataKuliah, $tahunAwal, 'TIEA', false),
            $mahasiswa,
        );
        $this->pesertaNilai(
            $this->kelasNilai($dosen, $mataKuliah, $tahunAkhir, 'TIEB', false),
            $mahasiswa,
        );

        foreach ([$pesertaAwal] as $peserta) {
            $this->nilaiKomponen($peserta, KomponenNilai::Uts, '80', $dosen);
            $this->nilaiKomponen($peserta, KomponenNilai::Uas, '80', $dosen);
        }
        $pesertaAkhir = $mahasiswa->pendaftaranKelas()
            ->whereHas('kelasMataKuliah', fn ($query) => $query->where('kode_kelas', 'TIEB'))
            ->firstOrFail();
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uas, '80', $dosen);

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);
        $riwayat = $service->riwayatMataKuliah($mahasiswa->getKey(), $mataKuliah->getKey());

        $this->assertSame($pesertaAwal->getKey(), $riwayat['terbaik_peserta_id']);
    }

    public function test_perubahan_nilai_mengubah_ip_dan_ipk_secara_dinamis(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-DIN', 3), $tahun, 'ADN', false);
        $peserta = $this->pesertaNilai($kelas, $mahasiswa);
        $this->nilaiKomponen($peserta, KomponenNilai::Uts, '80', $dosen);
        $uas = $this->nilaiKomponen($peserta, KomponenNilai::Uas, '80', $dosen);

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);
        $this->assertSame('4.00', $service->semester($mahasiswa->getKey(), $tahun->getKey())['ip']);

        $uas->forceFill(['nilai' => '55.00'])->save();

        $this->assertSame('2.00', $service->semester($mahasiswa->getKey(), $tahun->getKey())['ip']);
        $this->assertSame('2.00', $service->ipk($mahasiswa->getKey())['ipk']);
    }

    public function test_nilai_belum_lengkap_tidak_dimasukkan_dalam_ipk(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-BLM', 3), $tahun, 'ABL', false);
        $peserta = $this->pesertaNilai($kelas, $mahasiswa);
        $this->nilaiKomponen($peserta, KomponenNilai::Uts, '80', $dosen);

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);
        $ipk = $service->ipk($mahasiswa->getKey());

        $this->assertNull($ipk['ipk']);
        $this->assertSame(0, $ipk['total_sks']);
    }

    public function test_nilai_tugas_tidak_mengikutsertakan_pengumpulan_kelas_lain(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelasSendiri = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-TS', 3), $tahun, 'TSA', true);
        $kelasLain = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-TL', 3), $tahun, 'TSB', true);
        $mahasiswa = $this->mahasiswaNilai();
        $pesertaSendiri = $this->pesertaNilai($kelasSendiri, $mahasiswa);
        $tugasSendiri = $this->tugasNilai($kelasSendiri, $dosen);
        $tugasLain = $this->tugasNilai($kelasLain, $dosen);
        $this->kumpulkanNilai($tugasSendiri, $pesertaSendiri, '80', $dosen);
        $this->kumpulkanNilai($tugasLain, $pesertaSendiri, '100', $dosen);

        /** @var PenilaianService $service */
        $service = app(PenilaianService::class);

        $this->assertSame('80.00', $service->nilaiTugas($pesertaSendiri));
        $this->assertNull(Nilai::query()->where('komponen', 'tugas')->first());
    }

    public function test_mahasiswa_dapat_mengunduh_pdf_rekap_nilai(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $mahasiswa = $this->mahasiswaNilai('Mahasiswa PDF', 'NIMPDF001');
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-PDF', 3), $tahun, 'APF', false);
        $peserta = $this->pesertaNilai($kelas, $mahasiswa);
        $this->nilaiKomponen($peserta, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($peserta, KomponenNilai::Uas, '90', $dosen);

        $response = $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.nilai.export-pdf', ['tahun_akademik_id' => $tahun->getKey()]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $disposition = $response->headers->get('content-disposition', '');
        $this->assertStringContainsString('attachment;', $disposition);
        $this->assertStringContainsString('rekap-nilai-', $disposition);
        $this->assertStringContainsString('nimpdf001', strtolower($disposition));
        $this->assertStringContainsString('.pdf', $disposition);
    }

    public function test_export_pdf_mahasiswa_ditolak_untuk_guest_dan_role_lain(): void
    {
        $mahasiswa = $this->mahasiswaNilai();

        $this->get(route('mahasiswa.nilai.export-pdf'))->assertRedirect(route('login'));
        $this->actingAs($this->dosenNilai())->get(route('mahasiswa.nilai.export-pdf'))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get(route('mahasiswa.nilai.export-pdf'))->assertForbidden();
    }

    public function test_export_pdf_mahasiswa_tidak_bocor_data_mahasiswa_lain_meski_parameter_dimanipulasi(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $mahasiswa = $this->mahasiswaNilai('Mahasiswa Login', 'NIMLOGIN');
        $mahasiswaLain = $this->mahasiswaNilai('Mahasiswa Lain', 'NIMLAIN');

        $mkLogin = $this->mataKuliahNilai('MK-LOGIN');
        $mkLain = $this->mataKuliahNilai('MK-LAINPDF');
        $kelasLogin = $this->kelasNilai($dosen, $mkLogin, $tahun, 'LG1', false);
        $kelasLain = $this->kelasNilai($dosen, $mkLain, $tahun, 'LG2', false);

        $pesertaLogin = $this->pesertaNilai($kelasLogin, $mahasiswa);
        $pesertaLain = $this->pesertaNilai($kelasLain, $mahasiswaLain);
        $this->nilaiKomponen($pesertaLogin, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaLogin, KomponenNilai::Uas, '80', $dosen);
        $this->nilaiKomponen($pesertaLain, KomponenNilai::Uts, '10', $dosen);
        $this->nilaiKomponen($pesertaLain, KomponenNilai::Uas, '10', $dosen);

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);
        $ringkasan = $service->ringkasan($mahasiswa->getKey(), $tahun->getKey());

        $html = view('mahasiswa.nilai.pdf', [
            'mahasiswa' => $mahasiswa,
            'periode' => $ringkasan['periode'],
            'dipilih' => $ringkasan['dipilih'],
            'ip' => $ringkasan['ip'],
            'ipk' => $ringkasan['ipk'],
            'totalSks' => $ringkasan['total_sks'],
            'jumlahLengkap' => $ringkasan['jumlah_lengkap'],
            'baris' => $ringkasan['baris'],
            'dicetakPada' => now(),
        ])->render();

        $this->assertStringContainsString('Mahasiswa Login', $html);
        $this->assertStringContainsString('NIMLOGIN', $html);
        $this->assertStringContainsString('MK-LOGIN', $html);
        $this->assertStringNotContainsString('Mahasiswa Lain', $html);
        $this->assertStringNotContainsString('NIMLAIN', $html);
        $this->assertStringNotContainsString('MK-LAINPDF', $html);

        $response = $this->actingAs($mahasiswa)->get(route('mahasiswa.nilai.export-pdf', [
            'tahun_akademik_id' => $tahun->getKey(),
            'mahasiswa_id' => $mahasiswaLain->getKey(),
            'user_id' => $mahasiswaLain->getKey(),
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $disposition = $response->headers->get('content-disposition', '');
        $this->assertStringContainsString('nimlogin', strtolower($disposition));
        $this->assertStringNotContainsString('nimlain', strtolower($disposition));
    }

    public function test_export_pdf_mahasiswa_menggunakan_filter_periode_dan_aman_saat_periode_tidak_valid(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai('Mahasiswa Periode', 'NIMPERIODE');
        $tahunAwal = $this->tahunNilai(2025);
        $tahunAkhir = $this->tahunNilai(2026);
        $mkAwal = $this->mataKuliahNilai('MK-AWAL');
        $mkAkhir = $this->mataKuliahNilai('MK-AKHIR');

        $pesertaAwal = $this->pesertaNilai($this->kelasNilai($dosen, $mkAwal, $tahunAwal, 'PR1', false), $mahasiswa);
        $pesertaAkhir = $this->pesertaNilai($this->kelasNilai($dosen, $mkAkhir, $tahunAkhir, 'PR2', false), $mahasiswa);
        $this->nilaiKomponen($pesertaAwal, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaAwal, KomponenNilai::Uas, '80', $dosen);
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uts, '60', $dosen);
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uas, '60', $dosen);

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);
        $ringkasanDefault = $service->ringkasan($mahasiswa->getKey(), null);
        $ringkasanDipilih = $service->ringkasan($mahasiswa->getKey(), $tahunAkhir->getKey());

        $this->assertSame($tahunAwal->getKey(), $ringkasanDefault['dipilih']?->getKey());
        $this->assertSame($tahunAkhir->getKey(), $ringkasanDipilih['dipilih']?->getKey());
        $this->assertTrue($ringkasanDipilih['baris']->contains(fn (array $item): bool => $item['kode'] === 'MK-AKHIR'));

        $htmlDipilih = view('mahasiswa.nilai.pdf', [
            'mahasiswa' => $mahasiswa,
            'periode' => $ringkasanDipilih['periode'],
            'dipilih' => $ringkasanDipilih['dipilih'],
            'ip' => $ringkasanDipilih['ip'],
            'ipk' => $ringkasanDipilih['ipk'],
            'totalSks' => $ringkasanDipilih['total_sks'],
            'jumlahLengkap' => $ringkasanDipilih['jumlah_lengkap'],
            'baris' => $ringkasanDipilih['baris'],
            'dicetakPada' => now(),
        ])->render();

        $this->assertStringContainsString('2026/2027', $htmlDipilih);
        $this->assertStringContainsString('MK-AKHIR', $htmlDipilih);
        $this->assertStringContainsString((string) $ringkasanDipilih['ip'], $htmlDipilih);
        $this->assertStringContainsString((string) $ringkasanDipilih['ipk'], $htmlDipilih);

        $responseInvalid = $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.nilai.export-pdf', ['tahun_akademik_id' => 999999]));

        $responseInvalid->assertOk();
        $responseInvalid->assertHeader('content-type', 'application/pdf');

        $mahasiswaLain = $this->mahasiswaNilai('Mahasiswa Periode Lain', 'NIMPERIODELAIN');
        $tahunLain = $this->tahunNilai(2028);
        $mkRahasia = $this->mataKuliahNilai('MK-RAHASIA');
        $pesertaLain = $this->pesertaNilai($this->kelasNilai($dosen, $mkRahasia, $tahunLain, 'PRX', false), $mahasiswaLain);
        $this->nilaiKomponen($pesertaLain, KomponenNilai::Uts, '100', $dosen);
        $this->nilaiKomponen($pesertaLain, KomponenNilai::Uas, '100', $dosen);

        $ringkasanSetelahManipulasi = $service->ringkasan($mahasiswa->getKey(), $tahunLain->getKey());
        $this->assertSame($tahunAwal->getKey(), $ringkasanSetelahManipulasi['dipilih']?->getKey());
        $this->assertFalse($ringkasanSetelahManipulasi['baris']->contains(fn (array $item): bool => $item['kode'] === 'MK-RAHASIA'));
    }

    public function test_export_pdf_mahasiswa_konsisten_dengan_service_termasuk_nilai_nol_belum_lengkap_dan_retake(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai('Mahasiswa Konsisten', 'NIMKONS');
        $tahunAwal = $this->tahunNilai(2025);
        $tahunAkhir = $this->tahunNilai(2026);

        $mkRetake = $this->mataKuliahNilai('MK-RETAKE', 3);
        $kelasAwal = $this->kelasNilai($dosen, $mkRetake, $tahunAwal, 'RT1', false);
        $kelasAkhir = $this->kelasNilai($dosen, $mkRetake, $tahunAkhir, 'RT2', false);
        $pesertaAwal = $this->pesertaNilai($kelasAwal, $mahasiswa);
        $pesertaAkhir = $this->pesertaNilai($kelasAkhir, $mahasiswa);
        $this->nilaiKomponen($pesertaAwal, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaAwal, KomponenNilai::Uas, '80', $dosen);
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uts, '60', $dosen);
        $this->nilaiKomponen($pesertaAkhir, KomponenNilai::Uas, '60', $dosen);

        $mkNol = $this->mataKuliahNilai('MK-NOL', 2);
        $kelasNol = $this->kelasNilai($dosen, $mkNol, $tahunAkhir, 'RT3', true);
        $pesertaNol = $this->pesertaNilai($kelasNol, $mahasiswa);
        $this->nilaiKomponen($pesertaNol, KomponenNilai::Uts, '0', $dosen);
        $this->nilaiKomponen($pesertaNol, KomponenNilai::Uas, '70', $dosen);
        $tugas = $this->tugasNilai($kelasNol, $dosen);
        $this->kumpulkanNilai($tugas, $pesertaNol, '80', $dosen);

        $mkBelum = $this->mataKuliahNilai('MK-BELUM', 2);
        $kelasBelum = $this->kelasNilai($dosen, $mkBelum, $tahunAkhir, 'RT4', false);
        $pesertaBelum = $this->pesertaNilai($kelasBelum, $mahasiswa);
        $this->nilaiKomponen($pesertaBelum, KomponenNilai::Uts, '80', $dosen);

        /** @var IndeksPrestasiService $service */
        $service = app(IndeksPrestasiService::class);
        $ringkasan = $service->ringkasan($mahasiswa->getKey(), $tahunAkhir->getKey());
        $ipk = $service->ipk($mahasiswa->getKey());

        $this->assertSame('1.20', $ringkasan['ip']);
        $this->assertSame('2.40', $ringkasan['ipk']);
        $this->assertSame('2.40', $ipk['ipk']);
        $this->assertSame(5, $ipk['total_sks']);
        $this->assertCount(2, $ipk['baris']);
        $this->assertTrue($ipk['baris']->contains(fn (array $item): bool => $item['kode'] === 'MK-RETAKE' && $item['bobot_mutu'] === 4.0));
        $this->assertTrue($ipk['baris']->contains(fn (array $item): bool => $item['kode'] === 'MK-NOL' && $item['bobot_mutu'] === 0.0));

        $barisNol = $ringkasan['baris']->firstWhere('kode', 'MK-NOL');
        $barisBelum = $ringkasan['baris']->firstWhere('kode', 'MK-BELUM');

        $this->assertSame('0.00', $barisNol['uts_label']);
        $this->assertSame('46.50', $barisNol['akhir_label']);
        $this->assertSame('belum_lengkap', $barisBelum['status']);
        $this->assertSame('-', $barisBelum['akhir_label']);

        $html = view('mahasiswa.nilai.pdf', [
            'mahasiswa' => $mahasiswa,
            'periode' => $ringkasan['periode'],
            'dipilih' => $ringkasan['dipilih'],
            'ip' => $ringkasan['ip'],
            'ipk' => $ringkasan['ipk'],
            'totalSks' => $ringkasan['total_sks'],
            'jumlahLengkap' => $ringkasan['jumlah_lengkap'],
            'baris' => $ringkasan['baris'],
            'dicetakPada' => now(),
        ])->render();

        $this->assertStringContainsString('>0.00<', $html);
        $this->assertStringContainsString('>46.50<', $html);
        $this->assertStringContainsString('MK-RETAKE', $html);
        $this->assertStringContainsString('MK-BELUM', $html);
        $this->assertStringContainsString((string) $ringkasan['ip'], $html);
        $this->assertStringContainsString((string) $ringkasan['ipk'], $html);
        $this->assertStringContainsString('Belum lengkap', $html);
    }

    public function test_export_pdf_mahasiswa_tidak_menyimpan_file_publik_dan_nama_file_aman(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $mahasiswa = $this->mahasiswaNilai('Mahasiswa Aman', 'NIM/../001');
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai('MK-AMN'), $tahun, 'AMN1', false);
        $this->pesertaNilai($kelas, $mahasiswa);

        $publicBefore = glob(public_path('*rekap-nilai*.pdf')) ?: [];
        $storageBefore = glob(storage_path('app/public/*rekap-nilai*.pdf')) ?: [];

        $response = $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.nilai.export-pdf', ['tahun_akademik_id' => $tahun->getKey()]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');

        $disposition = $response->headers->get('content-disposition', '');
        $this->assertStringContainsString('attachment;', $disposition);
        $this->assertStringContainsString('rekap-nilai-', $disposition);
        $this->assertStringNotContainsString('..', $disposition);
        $this->assertStringNotContainsString('/', strtolower(str_replace('attachment;', '', $disposition)));
        $this->assertStringNotContainsString('\\', $disposition);

        $publicAfter = glob(public_path('*rekap-nilai*.pdf')) ?: [];
        $storageAfter = glob(storage_path('app/public/*rekap-nilai*.pdf')) ?: [];

        $this->assertSame($publicBefore, $publicAfter);
        $this->assertSame($storageBefore, $storageAfter);
    }
}
