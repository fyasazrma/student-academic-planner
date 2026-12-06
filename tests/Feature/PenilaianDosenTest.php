<?php

namespace Tests\Feature;

use App\Enums\KomponenNilai;
use App\Models\Nilai;
use App\Models\RiwayatPerubahanNilai;
use App\Models\User;
use App\Services\Akademik\PenilaianService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatDataNilai;
use Tests\TestCase;

class PenilaianDosenTest extends TestCase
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

    public function test_halaman_nilai_hanya_untuk_dosen(): void
    {
        $dosen = $this->dosenNilai();
        $mahasiswa = $this->mahasiswaNilai();
        $admin = User::factory()->admin()->create();

        $this->get(route('dosen.nilai.index'))->assertRedirect(route('login'));

        $this->actingAs($mahasiswa)
            ->get(route('dosen.nilai.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('dosen.nilai.index'))
            ->assertForbidden();

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.index'))
            ->assertOk();
    }

    public function test_dosen_hanya_dapat_melihat_kelasnya_sendiri(): void
    {
        $dosen = $this->dosenNilai();
        $dosenLain = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelasSendiri = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVA');
        $kelasLain = $this->kelasNilai($dosenLain, $this->mataKuliahNilai(), $tahun, 'AVB');

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.kelas', $kelasLain->getKey()))
            ->assertNotFound();

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.kelas', $kelasSendiri->getKey()))
            ->assertOk()
            ->assertSee('AVA');
    }

    public function test_simpan_uts_membuat_nilai_dan_audit_lalu_update_tanpa_duplikat(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVC', false);
        $peserta = $this->pesertaNilai($kelas, $this->mahasiswaNilai());
        $url = route('dosen.nilai.simpan', [$kelas->getKey(), $peserta->getKey(), 'uts']);

        $this->actingAs($dosen)
            ->post($url, ['nilai' => '85', 'alasan' => 'Nilai awal'])
            ->assertRedirect(route('dosen.nilai.kelas', $kelas->getKey()))
            ->assertSessionHas('status', 'Nilai berhasil ditambahkan.');

        $this->assertDatabaseHas('nilai', [
            'peserta_mata_kuliah_id' => $peserta->getKey(),
            'komponen' => 'uts',
            'nilai' => '85.00',
            'dinilai_oleh' => $dosen->getKey(),
        ]);
        $this->assertDatabaseHas('riwayat_perubahan_nilai', [
            'komponen' => 'uts',
            'nilai_sebelum' => null,
            'nilai_sesudah' => '85.00',
            'actor_id' => $dosen->getKey(),
            'alasan' => 'Nilai awal',
        ]);

        $this->actingAs($dosen)
            ->post($url, ['nilai' => '90.50', 'alasan' => 'Koreksi'])
            ->assertSessionHas('status', 'Nilai berhasil diperbarui.');

        $this->assertSame(
            1,
            Nilai::query()->where('peserta_mata_kuliah_id', $peserta->getKey())->where('komponen', 'uts')->count(),
        );
        $this->assertDatabaseHas('nilai', [
            'peserta_mata_kuliah_id' => $peserta->getKey(),
            'komponen' => 'uts',
            'nilai' => '90.50',
        ]);
        $this->assertDatabaseHas('riwayat_perubahan_nilai', [
            'komponen' => 'uts',
            'nilai_sebelum' => '85.00',
            'nilai_sesudah' => '90.50',
            'alasan' => 'Koreksi',
        ]);
        $this->assertSame(2, $peserta->refresh()->nilai()->where('komponen', 'uts')->first()->riwayatPerubahan()->count());
    }

    public function test_nilai_di_luar_rentang_ditolak(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVD', false);
        $peserta = $this->pesertaNilai($kelas, $this->mahasiswaNilai());

        $this->actingAs($dosen)
            ->post(route('dosen.nilai.simpan', [$kelas->getKey(), $peserta->getKey(), 'uas']), ['nilai' => '101'])
            ->assertSessionHasErrors('nilai');

        $this->assertDatabaseMissing('nilai', [
            'peserta_mata_kuliah_id' => $peserta->getKey(),
            'komponen' => 'uas',
        ]);
    }

    public function test_komponen_tugas_tidak_bisa_ditulis_melalui_route(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVE', true);
        $peserta = $this->pesertaNilai($kelas, $this->mahasiswaNilai());

        $this->actingAs($dosen)
            ->post(route('dosen.nilai.simpan', [$kelas->getKey(), $peserta->getKey(), 'tugas']), ['nilai' => '90'])
            ->assertNotFound();

        $hasil = app(PenilaianService::class)->simpan(
            $dosen->getKey(),
            $kelas->getKey(),
            $peserta->getKey(),
            KomponenNilai::Tugas,
            '90',
            null,
            $dosen,
        );

        $this->assertFalse($hasil['berhasil']);
        $this->assertDatabaseMissing('nilai', [
            'peserta_mata_kuliah_id' => $peserta->getKey(),
            'komponen' => 'tugas',
        ]);
    }

    public function test_perubahan_konfigurasi_tugas_dicatat_di_audit(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVF', null);
        $url = route('dosen.nilai.konfigurasi', $kelas->getKey());

        $this->actingAs($dosen)
            ->post($url, ['gunakan_tugas' => '1', 'alasan' => 'Tugas dipakai'])
            ->assertSessionHas('status');

        $this->assertTrue($kelas->refresh()->gunakanTugas());
        $this->assertDatabaseHas('riwayat_perubahan_nilai', [
            'komponen' => 'konfigurasi_tugas',
            'nilai_sebelum' => null,
            'nilai_sesudah' => '1.00',
            'actor_id' => $dosen->getKey(),
            'alasan' => 'Tugas dipakai',
        ]);

        $this->actingAs($dosen)
            ->post($url, ['gunakan_tugas' => '0'])
            ->assertSessionHas('status');

        $this->assertFalse($kelas->refresh()->gunakanTugas());
        $this->assertSame(
            2,
            RiwayatPerubahanNilai::query()->where('komponen', 'konfigurasi_tugas')->count(),
        );
        $this->assertDatabaseHas('riwayat_perubahan_nilai', [
            'komponen' => 'konfigurasi_tugas',
            'nilai_sebelum' => '1.00',
            'nilai_sesudah' => '0.00',
        ]);
    }

    public function test_perubahan_konfigurasi_tugas_juga_tercatat_per_peserta_dan_tampil_di_riwayat(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVH', null);
        $peserta = $this->pesertaNilai($kelas, $this->mahasiswaNilai('Mahasiswa Konfigurasi', 'NIM-KON'));

        $this->actingAs($dosen)
            ->post(route('dosen.nilai.konfigurasi', $kelas->getKey()), [
                'gunakan_tugas' => '1',
                'alasan' => 'Tugas diperhitungkan',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('riwayat_perubahan_nilai', [
            'peserta_mata_kuliah_id' => $peserta->getKey(),
            'komponen' => 'konfigurasi_tugas',
            'nilai_sebelum' => null,
            'nilai_sesudah' => '1.00',
            'alasan' => 'Tugas diperhitungkan',
        ]);

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.riwayat', [$kelas->getKey(), $peserta->getKey()]))
            ->assertOk()
            ->assertSee('Konfigurasi tugas')
            ->assertSee('Tugas diperhitungkan');
    }

    public function test_halaman_riwayat_menampilkan_perubahan_nilai(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVG', false);
        $mahasiswa = $this->mahasiswaNilai('Mahasiswa Riwayat', 'NIM-RW');
        $peserta = $this->pesertaNilai($kelas, $mahasiswa);
        $url = route('dosen.nilai.simpan', [$kelas->getKey(), $peserta->getKey(), 'uts']);

        $this->actingAs($dosen)->post($url, ['nilai' => '85', 'alasan' => 'Nilai awal']);
        $this->actingAs($dosen)->post($url, ['nilai' => '90', 'alasan' => 'Revisi']);

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.riwayat', [$kelas->getKey(), $peserta->getKey()]))
            ->assertOk()
            ->assertSee('Mahasiswa Riwayat')
            ->assertSee('85.00')
            ->assertSee('90.00')
            ->assertSee('Revisi');
    }

    public function test_dosen_tidak_dapat_menyimpan_nilai_peserta_kelas_lain(): void
    {
        $dosen = $this->dosenNilai();
        $dosenLain = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelasSendiri = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVH', false);
        $kelasLain = $this->kelasNilai($dosenLain, $this->mataKuliahNilai(), $tahun, 'AVI', false);
        $pesertaLain = $this->pesertaNilai($kelasLain, $this->mahasiswaNilai());

        $this->actingAs($dosen)
            ->post(route('dosen.nilai.simpan', [$kelasSendiri->getKey(), $pesertaLain->getKey(), 'uts']), ['nilai' => '90'])
            ->assertNotFound();

        $this->assertDatabaseMissing('nilai', [
            'peserta_mata_kuliah_id' => $pesertaLain->getKey(),
        ]);
    }

    public function test_rekap_menandai_nilai_belum_lengkap_saat_konfigurasi_belum_dipilih(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'AVJ', null);
        $peserta = $this->pesertaNilai($kelas, $this->mahasiswaNilai());
        $this->nilaiKomponen($peserta, KomponenNilai::Uts, '80', $dosen);

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.kelas', $kelas->getKey()))
            ->assertOk()
            ->assertSee('Belum lengkap')
            ->assertSee('Belum ditentukan');
    }

    public function test_dosen_pemilik_kelas_dapat_mengunduh_pdf_rekap_nilai(): void
    {
        $dosen = User::factory()->dosen()->create([
            'name' => 'Dosen Ekspor PDF',
            'nidn' => '9988776655',
        ]);
        $tahun = $this->tahunNilai(2026);
        $mataKuliah = $this->mataKuliahNilai('IF101');
        $kelas = $this->kelasNilai($dosen, $mataKuliah, $tahun, 'A1', true);
        $peserta = $this->pesertaNilai($kelas, $this->mahasiswaNilai('Budi Mahasiswa', '1234567890'));
        $this->nilaiKomponen($peserta, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($peserta, KomponenNilai::Uas, '90', $dosen);
        $tugas = $this->tugasNilai($kelas, $dosen);
        $this->kumpulkanNilai($tugas, $peserta, '100', $dosen);

        $response = $this->actingAs($dosen)
            ->get(route('dosen.nilai.export-pdf', $kelas->getKey()));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $response->assertDownload('rekap-nilai-if101-a1.pdf');
    }

    public function test_export_pdf_nilai_ditolak_untuk_guest_dan_role_bukan_dosen(): void
    {
        $dosen = $this->dosenNilai();
        $tahun = $this->tahunNilai(2026);
        $kelas = $this->kelasNilai($dosen, $this->mataKuliahNilai(), $tahun, 'PDF1', false);
        $mahasiswa = $this->mahasiswaNilai();
        $admin = User::factory()->admin()->create();

        $this->get(route('dosen.nilai.export-pdf', $kelas->getKey()))
            ->assertRedirect(route('login'));

        $this->actingAs($mahasiswa)
            ->get(route('dosen.nilai.export-pdf', $kelas->getKey()))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('dosen.nilai.export-pdf', $kelas->getKey()))
            ->assertForbidden();
    }

    public function test_dosen_tidak_dapat_mengunduh_pdf_kelas_milik_dosen_lain(): void
    {
        $dosen = $this->dosenNilai('Dosen Pemilik');
        $dosenLain = $this->dosenNilai('Dosen Penyusup');
        $tahun = $this->tahunNilai(2026);
        $kelasLain = $this->kelasNilai($dosenLain, $this->mataKuliahNilai(), $tahun, 'PDFX', false);

        $this->actingAs($dosen)
            ->get(route('dosen.nilai.export-pdf', $kelasLain->getKey()))
            ->assertNotFound();
    }

    public function test_export_pdf_mencerminkan_data_rekap_dan_konsisten_dengan_service(): void
    {
        $dosen = User::factory()->dosen()->create([
            'name' => 'Dosen Konsistensi',
            'nidn' => '1122334455',
        ]);
        $tahun = $this->tahunNilai(2026);
        $mataKuliah = $this->mataKuliahNilai('SI202');
        $mataKuliah->forceFill(['nama' => 'Sistem Informasi Lanjut'])->save();
        $kelas = $this->kelasNilai($dosen, $mataKuliah, $tahun, 'B2', true);
        $kelas->forceFill(['nama_kelas' => 'Kelas Pagi'])->save();
        $mahasiswa = $this->mahasiswaNilai('Mahasiswa Nol Valid', 'NIM00077');
        $peserta = $this->pesertaNilai($kelas, $mahasiswa);
        $this->nilaiKomponen($peserta, KomponenNilai::Uts, '0', $dosen);
        $this->nilaiKomponen($peserta, KomponenNilai::Uas, '80', $dosen);
        $tugas = $this->tugasNilai($kelas, $dosen);
        $this->kumpulkanNilai($tugas, $peserta, '100', $dosen);

        $rekap = app(PenilaianService::class)->rekapKelas($kelas->refresh());
        $baris = $rekap['baris']->first();

        $this->assertSame('0.00', $baris['uts_label']);
        $this->assertSame('80.00', $baris['uas_label']);
        $this->assertSame('100.00', $baris['tugas_label']);
        $this->assertSame('54.00', $baris['akhir_label']);
        $this->assertNotSame('-', $baris['huruf']);
        $this->assertNotNull($baris['huruf']);

        $html = view('dosen.nilai.pdf', [
            'dosen' => $dosen,
            'kelas' => $rekap['kelas'],
            'baris' => $rekap['baris'],
            'total' => $rekap['total'],
            'lengkap' => $rekap['lengkap'],
            'belumLengkap' => $rekap['belum_lengkap'],
            'dicetakPada' => now(),
        ])->render();

        $this->assertStringContainsString('Student Academic Planner', $html);
        $this->assertStringContainsString('REKAP NILAI MAHASISWA', $html);
        $this->assertStringContainsString('Dosen Konsistensi', $html);
        $this->assertStringContainsString('1122334455', $html);
        $this->assertStringContainsString('Sistem Informasi Lanjut', $html);
        $this->assertStringContainsString('SI202', $html);
        $this->assertStringContainsString('B2', $html);
        $this->assertStringContainsString('2026/2027', $html);
        $this->assertStringContainsString('Ganjil', $html);
        $this->assertStringContainsString('Mahasiswa Nol Valid', $html);
        $this->assertStringContainsString('NIM00077', $html);
        $this->assertStringContainsString('>0.00<', $html);
        $this->assertStringContainsString('>80.00<', $html);
        $this->assertStringContainsString('>100.00<', $html);
        $this->assertStringContainsString('>'.$baris['akhir_label'].'<', $html);
        $this->assertStringContainsString('>'.$baris['huruf'].'<', $html);
        $this->assertStringContainsString('>Tugas<', $html);

        $response = $this->actingAs($dosen)
            ->get(route('dosen.nilai.export-pdf', $kelas->getKey()));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_export_pdf_menyembunyikan_tugas_saat_tidak_digunakan_dan_menampilkan_keterangan_saat_null(): void
    {
        $dosen = User::factory()->dosen()->create(['name' => 'Dosen Mode Tugas', 'nidn' => '5566778899']);

        $tahun = $this->tahunNilai(2026);
        $kelasTanpaTugas = $this->kelasNilai($dosen, $this->mataKuliahNilai('MT100'), $tahun, 'NT1', false);
        $pesertaTanpaTugas = $this->pesertaNilai($kelasTanpaTugas, $this->mahasiswaNilai('Tanpa Tugas', 'NIM-NT1'));
        $this->nilaiKomponen($pesertaTanpaTugas, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaTanpaTugas, KomponenNilai::Uas, '90', $dosen);

        $rekapTanpaTugas = app(PenilaianService::class)->rekapKelas($kelasTanpaTugas->refresh());
        $htmlTanpaTugas = view('dosen.nilai.pdf', [
            'dosen' => $dosen,
            'kelas' => $rekapTanpaTugas['kelas'],
            'baris' => $rekapTanpaTugas['baris'],
            'total' => $rekapTanpaTugas['total'],
            'lengkap' => $rekapTanpaTugas['lengkap'],
            'belumLengkap' => $rekapTanpaTugas['belum_lengkap'],
            'dicetakPada' => now(),
        ])->render();

        $this->assertStringNotContainsString('>Tugas<', $htmlTanpaTugas);
        $this->assertStringContainsString('Tidak digunakan', $htmlTanpaTugas);
        $this->assertStringContainsString('>86.11<', $htmlTanpaTugas);

        $tahun2 = $this->tahunNilai(2027);
        $kelasNull = $this->kelasNilai($dosen, $this->mataKuliahNilai('MT200'), $tahun2, 'NT2', null);
        $pesertaNull = $this->pesertaNilai($kelasNull, $this->mahasiswaNilai('Belum Konfigurasi', 'NIM-NT2'));
        $this->nilaiKomponen($pesertaNull, KomponenNilai::Uts, '80', $dosen);
        $this->nilaiKomponen($pesertaNull, KomponenNilai::Uas, '90', $dosen);

        $rekapNull = app(PenilaianService::class)->rekapKelas($kelasNull->refresh());
        $htmlNull = view('dosen.nilai.pdf', [
            'dosen' => $dosen,
            'kelas' => $rekapNull['kelas'],
            'baris' => $rekapNull['baris'],
            'total' => $rekapNull['total'],
            'lengkap' => $rekapNull['lengkap'],
            'belumLengkap' => $rekapNull['belum_lengkap'],
            'dicetakPada' => now(),
        ])->render();

        $this->assertStringContainsString('Konfigurasi komponen tugas belum ditentukan', $htmlNull);
        $this->assertStringContainsString('Belum ditentukan', $htmlNull);
        $this->assertStringNotContainsString('>86.11<', $htmlNull);
        $this->assertStringContainsString('Penggunaan komponen tugas belum ditentukan dosen', $htmlNull);
        $barisNull = $rekapNull['baris']->first();
        $this->assertSame('-', $barisNull['akhir_label']);
        $this->assertNull($barisNull['huruf']);
        $this->assertSame('belum_lengkap', $barisNull['status']);
    }

    public function test_export_pdf_tidak_menyimpan_file_publik_dan_nama_file_aman(): void
    {
        $dosen = User::factory()->dosen()->create(['name' => 'Dosen Aman']);
        $tahun = $this->tahunNilai(2026);
        $mataKuliah = $this->mataKuliahNilai('IF/../ 100');
        $kelas = $this->kelasNilai($dosen, $mataKuliah, $tahun, 'A / 1', false);
        $this->pesertaNilai($kelas, $this->mahasiswaNilai());

        $publicBefore = glob(public_path('*rekap-nilai*.pdf')) ?: [];
        $storageBefore = glob(storage_path('app/public/*rekap-nilai*.pdf')) ?: [];

        $response = $this->actingAs($dosen)
            ->get(route('dosen.nilai.export-pdf', $kelas->getKey()));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');

        $disposition = $response->headers->get('content-disposition', '');
        $this->assertStringContainsString('attachment;', $disposition);
        $this->assertStringContainsString('rekap-nilai-', $disposition);
        $this->assertStringContainsString('.pdf', $disposition);
        $this->assertStringNotContainsString('..', $disposition);
        $this->assertStringNotContainsString('/', $disposition);
        $this->assertStringNotContainsString('\\', $disposition);

        $publicAfter = glob(public_path('*rekap-nilai*.pdf')) ?: [];
        $storageAfter = glob(storage_path('app/public/*rekap-nilai*.pdf')) ?: [];

        $this->assertSame($publicBefore, $publicAfter);
        $this->assertSame($storageBefore, $storageAfter);
    }
}
