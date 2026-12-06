<?php

namespace Tests\Feature;

use App\Enums\JenisAgenda;
use App\Enums\JenisUjian;
use App\Models\AgendaAkademik;
use App\Models\KelasMataKuliah;
use App\Models\MataKuliah;
use App\Models\TahunAkademik;
use App\Models\User;
use App\Services\JadwalUjian\JadwalUjianPageService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class AgendaKedaluwarsaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Carbon::setTestNow('2026-11-18 09:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_scope_belum_kedaluwarsa_menggunakan_tanggal_akhir_efektif_di_zona_waktu_jakarta(): void
    {
        $admin = User::factory()->admin()->create();

        $hariIni = $this->agenda($admin, 'Hari Ini', '2026-11-18', null);
        $lewatSatuHari = $this->agenda($admin, 'Kemarin', '2026-11-17', null);
        $rentangMasihAktif = $this->agenda($admin, 'Rentang Aktif', '2026-11-10', '2026-11-18');
        $rentangLewat = $this->agenda($admin, 'Rentang Lewat', '2026-11-10', '2026-11-17');
        $masaDepan = $this->agenda($admin, 'Masa Depan', '2026-11-20', '2026-11-21');
        $tanpaTanggalSelesaiNull = $this->agenda($admin, 'Mulai Null End', '2026-11-19', null);

        $ids = AgendaAkademik::query()->belumKedaluwarsa()->pluck('id')->all();

        $this->assertContains($hariIni->id, $ids);
        $this->assertContains($rentangMasihAktif->id, $ids);
        $this->assertContains($masaDepan->id, $ids);
        $this->assertContains($tanpaTanggalSelesaiNull->id, $ids);
        $this->assertNotContains($lewatSatuHari->id, $ids);
        $this->assertNotContains($rentangLewat->id, $ids);

        $this->assertDatabaseHas('agenda_akademik', ['id' => $lewatSatuHari->id]);
        $this->assertDatabaseHas('agenda_akademik', ['id' => $rentangLewat->id]);
    }

    public function test_widget_agenda_mendatang_admin_menyembunyikan_agenda_kedaluwarsa(): void
    {
        $admin = User::factory()->admin()->create();

        $this->agenda($admin, 'Agenda Mendatang Aktif', '2026-11-19', null);
        $this->agenda($admin, 'Agenda Sudah Lewat', '2026-11-10', '2026-11-17');

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $agendaMendatang = $response->viewData('agendaMendatang');
        $judul = collect($agendaMendatang)->pluck('judul')->all();

        $this->assertContains('Agenda Mendatang Aktif', $judul);
        $this->assertNotContains('Agenda Sudah Lewat', $judul);
    }

    public function test_jadwal_ujian_admin_dan_halaman_ujian_dosen_mahasiswa_tetap_menampilkan_riwayat_kedaluwarsa(): void
    {
        $admin = User::factory()->admin()->create();
        $dosen = User::factory()->dosen()->create();

        $tahun = new TahunAkademik();
        $tahun->forceFill([
            'tahun_mulai' => 2026,
            'tahun_selesai' => 2027,
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-08-01',
            'tanggal_selesai' => '2026-12-31',
            'aktif' => true,
        ])->save();

        $mataKuliah = new MataKuliah();
        $mataKuliah->forceFill([
            'kode' => 'MK-HIST',
            'nama' => 'Mata Kuliah Riwayat',
            'sks' => 3,
            'aktif' => true,
        ])->save();

        $kelas = new KelasMataKuliah();
        $kelas->forceFill([
            'mata_kuliah_id' => $mataKuliah->id,
            'tahun_akademik_id' => $tahun->id,
            'dosen_id' => $dosen->id,
            'kode_kelas' => 'A',
            'nama_kelas' => 'Kelas A',
            'kapasitas' => 30,
        ])->save();

        $ujianLewatInstitusional = new AgendaAkademik();
        $ujianLewatInstitusional->forceFill([
            'dibuat_oleh' => $admin->id,
            'kelas_mata_kuliah_id' => null,
            'tahun_akademik_id' => $tahun->id,
            'judul' => 'UTS Riwayat Institusi Lewat',
            'deskripsi' => 'Riwayat',
            'jenis' => JenisAgenda::Ujian->value,
            'jenis_ujian' => JenisUjian::Uts->value,
            'tanggal_mulai' => '2026-11-01',
            'tanggal_selesai' => '2026-11-01',
            'waktu_mulai' => '08:00:00',
            'waktu_selesai' => '10:00:00',
            'dipublikasikan_pada' => Carbon::parse('2026-10-20 08:00:00'),
        ])->save();

        $ujianLewatKelas = new AgendaAkademik();
        $ujianLewatKelas->forceFill([
            'dibuat_oleh' => $admin->id,
            'kelas_mata_kuliah_id' => $kelas->id,
            'judul' => 'UTS Riwayat Kelas Lewat',
            'deskripsi' => 'Riwayat',
            'jenis' => JenisAgenda::Ujian->value,
            'jenis_ujian' => JenisUjian::Uts->value,
            'tanggal_mulai' => '2026-11-01',
            'tanggal_selesai' => '2026-11-01',
            'waktu_mulai' => '08:00:00',
            'waktu_selesai' => '10:00:00',
            'dipublikasikan_pada' => Carbon::parse('2026-10-20 08:00:00'),
        ])->save();

        // Admin management (institusional) tetap menampilkan riwayat yang sudah lewat.
        $this->actingAs($admin)
            ->get(route('admin.jadwal-ujian.index', ['status' => 'semua', 'periode' => 'semua']))
            ->assertOk()
            ->assertSee('UTS Riwayat Institusi Lewat');

        // Halaman ujian dosen/mahasiswa (read-only, riwayat) tetap menampilkan data lewat.
        $mahasiswa = User::factory()->mahasiswa()->create();
        \App\Models\PesertaMataKuliah::query()->forceCreate([
            'kelas_mata_kuliah_id' => $kelas->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status' => \App\Enums\StatusPeserta::Aktif->value,
        ]);

        $this->actingAs($dosen)
            ->get(route('dosen.jadwal-ujian', ['status' => 'semua', 'periode' => 'semua']))
            ->assertOk()
            ->assertSee('UTS Riwayat Kelas Lewat');

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.jadwal-ujian', ['status' => 'semua', 'periode' => 'semua']))
            ->assertOk()
            ->assertSee('UTS Riwayat Kelas Lewat');

        $this->assertDatabaseHas('agenda_akademik', ['id' => $ujianLewatInstitusional->id]);
        $this->assertDatabaseHas('agenda_akademik', ['id' => $ujianLewatKelas->id]);
    }

    private function agenda(User $admin, string $judul, string $mulai, ?string $selesai): AgendaAkademik
    {
        $agenda = new AgendaAkademik();
        $agenda->forceFill([
            'dibuat_oleh' => $admin->id,
            'kelas_mata_kuliah_id' => null,
            'judul' => $judul,
            'deskripsi' => 'Deskripsi',
            'jenis' => JenisAgenda::Akademik->value,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'dipublikasikan_pada' => Carbon::parse('2026-11-01 08:00:00'),
        ])->save();

        return $agenda;
    }
}
