# Landing Page — Student Academic Planner (pedoman khusus)

> **Untuk agent:** baca seluruh file ini sebelum mengerjakan landing page. File ini adalah sumber kebenaran **visual dan struktural** untuk halaman publik.
>
> **Cakupan:** hanya landing page publik. Dashboard dan application shell tetap mengikuti `docs/DESIGN_SYSTEM.md`, `docs/UI_UX_GUIDELINES.md`, dan `.agents/rules/ui-ux-consistency.md`. Lihat pula pembagian cakupan di `AGENTS.md` §2 dan §9.
>
> **Prioritas:** untuk visual landing, file ini diutamakan di atas aturan visual dashboard. `docs/SYSTEM_REQUIREMENTS.md` tetap menjadi sumber kebenaran fitur, dan seluruh aturan keamanan serta batasan di `AGENTS.md` tetap berlaku penuh: tanpa registrasi publik, tanpa pembayaran/chat, tanpa data palsu, tanpa klaim fitur yang belum ada.
>
> **Referensi visual:** `docs/reference/landing-reference.png` (BrandBuzz). **Wajib dilihat** sebelum pekerjaan visual landing. Gunakan untuk meniru komposisi, ritme, hierarki, bentuk, spasi, dan pola komponen. **Jangan menyalin logo, teks, konten bisnis, warna merek, atau identitas BrandBuzz.** Identitas yang dipakai adalah identitas Student Academic Planner (§2). Jika model/lingkungan tidak dapat menampilkan gambar, nyatakan bahwa verifikasi visual belum dilakukan — jangan mengklaim sudah membandingkan.

## 0. Status implementasi dan batasan kerja

- Landing page **sudah terimplementasi**. Pekerjaan pada batch ini bersifat penyelarasan aturan, bukan redesign. Jangan membangun ulang struktur yang sudah ada tanpa kebutuhan dan persetujuan.
- Sebelum mengedit, periksa kode aktual: `resources/views/landing/index.blade.php`, `resources/views/components/landing/`, `resources/css/app.css`, `resources/js/app.js`, `vite.config.js`, dan `docs/SYSTEM_REQUIREMENTS.md`.
- `tests/Feature/LandingPageTest.php` adalah spesifikasi executable untuk route, struktur, aset, tab native, dan motion hooks. Perbarui test hanya jika perilaku memang berubah dan disetujui.
- Beri rencana singkat + daftar file sebelum mengedit, lalu tunggu persetujuan.
- Jangan mengubah route, autentikasi, middleware, database/migration, `.env`, dependency, CSS/JS, atau aset PNG hanya demi perubahan dokumentasi.

## 1. Route dan arsitektur aktual

Kondisi yang benar (periksa `routes/web.php` bila ragu):

- **Guest membuka `/` dan melihat landing page.** Route bernama `landing.index` berada di `/`.
- **Pengguna yang sudah login dan membuka `/` diarahkan ke dashboard sesuai role** (`admin.dashboard`, `dosen.dashboard`, `mahasiswa.dashboard`).
- **Tidak ada route `/landing`.** Jangan membuatnya tanpa persetujuan.
- **Tidak ada `LandingController`.** Route `/` saat ini berupa closure di `routes/web.php`. Jangan membuat controller baru tanpa kebutuhan teknis.
- **Tidak ada `resources/views/layouts/landing.blade.php`.** View aktual adalah `resources/views/landing/index.blade.php`, dokumen HTML mandiri dengan `<html lang="id">`, `<title>`, `<meta name="description">`, `@fonts`, dan `@vite(['resources/css/app.css', 'resources/js/app.js'])`.
- Komponen yang tersedia di `resources/views/components/landing/`: `section-heading`, `mockup-calendar`, `mockup-timeline`, `mockup-feature`, `illustration`, `person`. Gunakan yang sudah ada sebelum membuat komponen baru.
- Konten teks (problem, peran, langkah, FAQ) didefinisikan sebagai array `@php` di dalam view. **Landing tidak boleh melakukan query database.**
- Semua tautan "Masuk" mengarah ke `route('login')`. Tautan lain adalah anchor ke bagian landing yang benar-benar ada.

## 2. Identitas visual

BrandBuzz dipakai sebagai **referensi komposisi dan ritme visual saja**. Identitas aplikasi tetap:

| Elemen | Nilai / ketentuan |
|---|---|
| Navy | `#201F31` — teks utama, band kalender dan CTA, lingkaran langkah, outline fokus |
| Lime | `#DAF17C` — tombol utama, highlight, status aktif; teks di atasnya wajib gelap (`#1A2200`) |
| Lime hover | `#C9E35F` |
| Off-white | `#F8F8F8` — latar halaman landing (`bg-surface`), bukan latar ungu dashboard |
| Peach & lavender | Aksen sesuai kebutuhan (mis. `bg-soft`, `bg-tile-lavender`, `bg-tile-sand`); bukan warna merek baru |
| Teks sekunder | `#686980` (`text-muted`), lolos AA di atas permukaan terang |
| Font | Plus Jakarta Sans (sudah dikonfigurasi; jangan menambah font) |
| Bentuk | Tombol/pil/tab `rounded-full`; kartu `rounded-card` (20px); ubin ikon `rounded-tile` (14px); bayangan `shadow-card` |

Prinsip:

- Komposisi, spacing, card, tombol, dan ilustrasi konsisten di seluruh bagian landing. Gunakan token yang sudah ada di `resources/css/app.css`; jangan menyebarkan hex baru ke Blade. Blok `<style>` kecil yang ada saat ini di `index.blade.php` hanya mengatur state radio dan `<details>` — pertahankan konsistensinya, konsolidasi hanya jika disetujui.
- Lime **tidak pernah** menjadi warna teks di atas putih/off-white (kontras rendah). Selalu sertakan label atau penanda selain warna.
- Ikon memakai satu keluarga outline yang sudah ada (`<x-icon>`). Tanpa emoji dekoratif.
- Terjemahkan ritme referensi ke konten nyata: hindari harga, testimoni, bintang, statistik pengguna, "Sign Up", "Blog", dan identitas BrandBuzz.

## 3. Struktur landing (bagian konseptual)

Berikut adalah **sepuluh bagian konseptual** dari atas ke bawah. Daftar ini bukan keharusan jumlah elemen HTML `<section>`; gunakan struktur semantik yang sesuai (`<header>`, `<main>`, `<footer>`, `<section>`, `<details>`).

1. **Navbar** — logo + nama aplikasi di kiri, tautan anchor (Fitur, Kalender, Untuk Siapa, FAQ) di tengah untuk desktop, tombol pil lime **"Masuk"** di kanan, dan hamburger `<details>` untuk mobile. Tidak ada scrollspy atau navbar sticky yang diwajibkan.
2. **Hero** (`#beranda`) — dua kolom pada desktop: judul besar, paragraf, tombol utama "Masuk ke Aplikasi" dan tautan "Jelajahi Fitur", serta ilustrasi resmi `hero-student.png`. Satu `<h1>` di halaman ini.
3. **Masalah dan Solusi** (`#masalah`) — tiga baris bergantian antara teks dan ilustrasi `problem-*.png`, masing-masing berisi masalah nyata dan padanan solusi aplikasi.
4. **Kalender Akademik** (`#kalender`) — band navy; judul, deskripsi, dan mockup HTML/CSS dengan tab radio **Calendar View / Timeline View**. Bedakan titik publikasi dan deadline, serta beri label eksplisit UTS/UAS. Mockup wajib berlabel "Contoh tampilan".
5. **Fitur Utama** (`#fitur`) — showcase dan kartu untuk fitur yang benar-benar ada: Manajemen Tugas, Materi dan Progres Pembelajaran, Jadwal UTS dan UAS, Absensi Perkuliahan, Nilai dan Indeks Prestasi, Target Belajar, Notifikasi dan Pengumuman. Gunakan `mockup-feature` dengan label contoh tampilan.
6. **Untuk Siapa** (`#untuk-siapa`) — tab radio **Mahasiswa / Dosen / Admin**, masing-masing berisi ilustrasi peran dan daftar kemampuan yang sesuai `SYSTEM_REQUIREMENTS.md`. Bukan carousel; tidak ada panah/bintang.
7. **Cara Kerja** (`#cara-kerja`) — ilustrasi `how-it-works.png` dan empat langkah bernomor: akun disiapkan admin → persiapan akademik → pengelolaan kelas → aktivitas mahasiswa.
8. **FAQ** (`#faq`) — accordion `<details>` tanpa JS. Isi hanya fakta yang berlaku, misalnya cara mendapat akun, tidak ada pendaftaran publik, dan dukungan perangkat. Jangan menjanjikan fitur yang belum ada.
9. **Closing CTA** (`#mulai`) — band navy, ajakan singkat, tombol lime "Masuk ke Akun Anda", dan ilustrasi `closing-academic.png`.
10. **Footer** — logo, deskripsi satu kalimat, kelompok tautan nyata (navigasi, akses, catatan), dan catatan bahwa akun dibuat administrator.

Bagian konseptual ini sudah tercermin pada `resources/views/landing/index.blade.php` dan diuji oleh `tests/Feature/LandingPageTest.php`. Perubahan urutan atau konten memerlukan alasan dan persetujuan.

## 4. Aset ilustrasi

Sembilan PNG berikut adalah **aset resmi proyek** di `public/images/landing/` (sudah tracked):

- `hero-student.png`
- `problem-scattered-tasks.png`
- `problem-deadline.png`
- `problem-academic-schedule.png`
- `role-student.png`
- `role-lecturer.png`
- `role-admin.png`
- `how-it-works.png`
- `closing-academic.png`

Ketentuan:

- Muat melalui helper `asset('images/landing/<nama>.png')`.
- Pertahankan rasio dan transparansi. **Jangan crop, stretch, recolor, atau menambahkan filter** tanpa alasan dan persetujuan.
- **Jangan mengganti atau menghapus aset** tanpa alasan yang jelas dan persetujuan.
- Pertahankan atribut `width` dan `height` yang sudah ada untuk mencegah layout shift, serta `alt` yang deskriptif.
- Hero tetap `loading="eager"`; delapan gambar lainnya `loading="lazy"`.
- Optimasi ukuran file diperbolehkan sebagai **pekerjaan terpisah**, dengan syarat kualitas visual tetap dijaga dan aset tidak dihapus hanya demi target ukuran.

## 5. Motion system

Motion landing sudah terintegrasi pada entry point yang ada:

- **CSS:** blok "Landing motion foundation" di `resources/css/app.css`, dilingkupi selector `[data-landing]`.
- **JavaScript:** `initLandingMotion()` di `resources/js/app.js`, dipanggil saat DOM siap.
- **Entry Vite:** tetap `resources/css/app.css` dan `resources/js/app.js` (`vite.config.js`). **Jangan membuat `resources/js/landing.js` baru** tanpa kebutuhan teknis yang jelas dan persetujuan.

Pola yang sudah ada dan harus dipertahankan:

- Data attribute: `data-landing`, `data-progress`, `data-reveal`, `data-reveal-group`, `data-reveal-item`, `data-parallax`, `data-landing-hover`, `data-landing-float`, dan `data-motion="panel-switch"`.
- Status motion hanya dipasang lewat `data-motion-ready` oleh JavaScript setelah inisialisasi berhasil. Tanpa JavaScript, `IntersectionObserver`, atau saat reduced motion, **konten tetap terlihat penuh**.
- `prefers-reduced-motion: reduce` wajib menonaktifkan reveal, parallax, progress bar, dan floating animation.
- Transisi hanya pada `transform` dan `opacity`; tanpa library animasi/UI baru.
- Animasi floating halus boleh dipertahankan selama tidak mengganggu UX, performa, atau aksesibilitas, dan tetap mati pada reduced motion.
- Tab Calendar/Timeline dan tab peran **tetap memakai radio native**; FAQ dan navigasi mobile **tetap memakai `<details>`**. Keduanya bekerja tanpa JavaScript.

Tidak diwajibkan: scrollspy, storytelling ±250vh, carousel, `animation-timeline`, atau skrip inline `js-reveal`. Jangan menambahkannya hanya jika ada kebutuhan nyata dan persetujuan.

## 6. Performa dan aksesibilitas

Prinsip performa (tanpa target ukuran absolut yang tidak realistis untuk aset PNG saat ini):

- Hindari request dan pemrosesan yang tidak perlu; pertahankan satu entry CSS/JS yang sudah ada.
- Gambar non-Hero lazy loading, Hero eager loading, ukuran gambar dicadangkan dengan `width`/`height`.
- Ukuran aset saat ini relatif besar; optimasi boleh dilakukan terpisah dengan menjaga kualitas visual. **Jangan menghapus aset resmi hanya untuk mengejar angka ukuran halaman.**
- Ukur dan laporkan hasil yang benar-benar dijalankan, bukan target yang diklaim.

Prinsip aksesibilitas:

- Satu `<h1>`; landmark `<header>/<main>/<footer>`; urutan tab logis; `focus-visible` yang jelas.
- `aria-label` pada kontrol ikon (mis. hamburger), `aria-hidden` pada dekorasi, `alt` deskriptif pada gambar.
- Kontras AA: teks gelap di atas lime/peach/lavender; lime bukan satu-satunya penanda status.
- Responsif dan terbaca pada desktop, tablet, dan mobile (minimal 1440 px dan 390 px).
- Konten tidak boleh hilang saat JavaScript dimatikan atau reduced motion aktif.

## 7. Yang dilarang di landing

Harga/paket, testimoni, bintang rating, logo mitra, angka statistik pengguna, "Sign Up/Daftar", "Blog", tautan/tombol tanpa tujuan nyata, ikon sosial tanpa akun nyata, pembayaran/chat, data palsu yang tampak seperti produksi, klaim fitur yang belum jalan, library animasi/UI baru, query database dari landing, **salinan identitas BrandBuzz** (logo, teks, konten bisnis, warna merek), serta penghapusan atau penggantian aset PNG resmi tanpa persetujuan.

## 8. Daftar periksa kemiripan

Bandingkan dengan `docs/reference/landing-reference.png` pada 1440 px dan 390 px, dengan catatan pada §0 bila gambar tidak dapat ditampilkan:

1. Komposisi umum: navbar bersih dengan logo kiri, tautan tengah, satu tombol lime "Masuk" di kanan.
2. Hero dua kolom dengan judul besar, dua CTA, dan ilustrasi resmi — bukan konten atau ilustrasi BrandBuzz.
3. Ritme bagian bergantian: teks/ilustrasi, band navy kalender, kartu fitur, band monoton untuk peran/cara kerja/FAQ, CTA navy, footer.
4. Tab Calendar/Timeline dan tab peran dapat dipakai dengan keyboard tanpa JavaScript; FAQ dan menu mobile memakai `<details>`.
5. Mockup kalender/fitur diberi label "Contoh tampilan"; titik publikasi, deadline, UTS, dan UAS dibedakan.
6. Sembilan PNG resmi tampil melalui `asset()`, dengan rasio, transparansi, `alt`, dan ukuran yang dipertahankan.
7. Motion: reveal, progress, parallax, dan floating sesuai `[data-landing]`; mati pada reduced motion; konten tetap tampil tanpa JS.
8. Tidak ada elemen palsu, tidak ada identitas BrandBuzz, tidak ada library baru, tidak ada query database.
9. Guest melihat landing di `/`; user login dialihkan ke dashboard per role; `/landing` tidak diperlukan.
10. Dashboard dan halaman aplikasi lain tidak terpengaruh oleh aturan landing.

## 9. Verifikasi dan laporan

Jalankan hanya bila kode benar-benar diubah (jangan klaim tanpa menjalankan): `php artisan view:cache`, `php artisan test --filter=LandingPageTest`, `npm run build`. Untuk pekerjaan dokumentasi saja, cukup verifikasi isi dokumen dan `git diff --check`.

Pemeriksaan visual bila ada perubahan tampilan: 1440 px dan 390 px; JavaScript dimatikan; `prefers-reduced-motion` aktif; bandingkan dengan referensi sesuai §8.

Laporan akhir: apa yang diubah, file utama, cara melihat hasil di `/`, pemeriksaan yang benar-benar dijalankan, dan yang belum diuji (termasuk bila referensi visual tidak dapat ditampilkan).

## 10. Prompt siap tempel untuk agent

```
Baca docs/LANDING_PAGE.md seluruhnya dan lihat docs/reference/landing-reference.png (nyatakan bila gambar tidak dapat ditampilkan).
Periksa docs/SYSTEM_REQUIREMENTS.md agar klaim landing sesuai fitur yang ada, dan AGENTS.md untuk batasan keamanan.
Kerjakan perubahan kecil pada landing yang sudah ada di / (route bernama landing.index). Jangan membuat route /landing, LandingController, layouts/landing.blade.php, atau resources/js/landing.js baru tanpa kebutuhan dan persetujuan.
Gunakan 9 PNG resmi di public/images/landing/ melalui asset(); jangan crop, stretch, recolor, filter, ganti, atau hapus tanpa persetujuan.
Pertahankan motion di app.css/app.js dengan pola data attribute, progressive enhancement, dan reduced motion; radio native serta <details> tetap dipakai.
Tanpa library baru, tanpa query database, tanpa konten atau identitas BrandBuzz, tanpa registrasi publik.
Beri rencana singkat + daftar file dan tunggu persetujuan sebelum mengedit. Verifikasi sesuai §9 dan laporkan hasil yang benar-benar dijalankan.
```
