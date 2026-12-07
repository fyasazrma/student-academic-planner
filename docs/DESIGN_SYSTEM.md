# Design System — Student Academic Planner

Dokumen ini menetapkan token dan pola komponen yang digunakan di seluruh aplikasi. Sesuaikan implementasinya dengan versi Tailwind dan struktur proyek yang benar-benar tersedia.

> **Tailwind versi aktual:** Tailwind CSS v4 (`@tailwindcss/vite`). Token didefinisikan via `@theme {}` di `resources/css/app.css`, bukan di `tailwind.config.js`.

> **Arah visual (disetujui pengguna):** aplikasi mempertahankan identitas visual **Student Academic Planner** (Navy `#201F31`, Lime `#DAF17C`, Off-white `#F8F8F8`, aksen pastel, Plus Jakarta Sans) dengan inspirasi bentuk dari referensi `docs/reference/eduplex-dashboard.png` dan kualitas komposisi Hero Banner + Stat Cards dari Tahap 2–3. **Keputusan final Tahap 3:**
> - Light Mode dan Dark Mode sama-sama dipertahankan sebagai mode resmi berbasis token semantik.
> - Shell aplikasi tetap memakai struktur aktual (`bg-surface` langsung dengan padding halaman dan sidebar navy mengambang) — **tanpa** floating frame `--color-canvas` / `--color-frame`.
> - Hero Banner per role menggunakan aset **WebP** lokal (`hero-mahasiswa.webp`, `hero-dosen.webp`, `hero-admin.webp`).
> - Stat Cards terdiri dari tepat **4 kartu** (1 anchor navy + 3 kartu sekunder).
> - Landing page dikecualikan dan tetap mengikuti `docs/LANDING_PAGE.md`.

## 0. Prinsip konsistensi visual
1. **Tiru gaya, bukan konten.** Warna, bentuk, radius, bayangan, tipografi, ritme spasi, dan pola komponen diterapkan secara konsisten. Konten referensi (nama kursus, rating bintang, "Go Premium", "Download mobile app", angka jam) **tidak** disalin; semua diganti data nyata aplikasi (lihat Bagian 7).
2. **Bentuk sebelum dekorasi.** Ciri khas dashboard: sidebar navy mengambang (`rounded-panel`), card permukaan bersih (`rounded-card`) dengan bayangan halus di Light Mode dan ring halus di Dark Mode, tombol/pil/chip/avatar `rounded-full`, ikon dalam ubin pastel (`rounded-tile`), serta kontrol form/aksi konsisten (`rounded-control`).
3. **Satu bahasa desain lintas halaman.** Halaman di luar dashboard utama (login, form CRUD, tabel nilai, absensi, notifikasi) memakai token semantik yang sama.
4. **Mode tema:** Light dan Dark harus terasa sebagai produk yang sama. Perbedaan hanya pada nilai token semantik di `resources/css/app.css`, bukan pada struktur, hierarki, atau identitas.

## 1. Warna & Mode Tema

### 1.1 Token semantik (sumber kebenaran implementasi — `resources/css/app.css`)
Gunakan CSS custom property semantik di `resources/css/app.css` (`@theme` untuk Light Mode, `:root[data-theme="dark"]` untuk Dark Mode). Komponen Blade/Tailwind memakai nama token (`bg-surface`, `bg-card`, `text-text`, `text-muted`, dll.), bukan hex hardcoded.

**Surface, Sidebar, Primary, & Text:**
| Token | Light | Dark | Pakai untuk |
|---|---|---|---|
| `--color-surface` | `#F8F8F8` | `#12121C` | Latar halaman shell aplikasi & login |
| `--color-card` | `#FFFFFF` | `#1A1A28` | Card, panel, modal `.ui-dialog`, dropdown |
| `--color-soft` | `#F4F4F4` | `#242436` | Area sekunder, input idle, hover baris/tombol, chip non-aktif |
| `--color-border` | `#ECECF2` | `rgb(238 238 245 / 0.1)` | Border halus, divider, border grid kalender |
| `--color-sidebar` | `#201F31` | `#161622` | Sidebar navy, kartu anchor, backdrop hero, tooltip gelap |
| `--color-sidebar-hover` | `#2E2C45` | `#26263A` | Hover item sidebar |
| `--color-sidebar-text` | `#C9C8DA` | `#C2C1D6` | Teks/ikon sekunder di atas navy |
| `--color-primary` | `#DAF17C` | `#DAF17C` | CTA utama, item nav aktif, hari ini, fokus/aksen lime |
| `--color-primary-hover` | `#C9E35F` | `#C9E35F` | Hover lime |
| `--color-primary-text` | `#1A2200` | `#1A2200` | Teks di atas lime |
| `--color-text` | `#201F31` | `#EEEFF5` | Teks utama |
| `--color-muted` | `#686980` | `#9E9FB5` | Teks sekunder/meta |
| `--color-link` | `#5B43B8` | `#BFA7FF` | Link, aksi teks, eyebrow aksen |

**Status semantik:**
| Token | Light | Dark | Pakai untuk |
|---|---|---|---|
| `--color-success` | `#42B883` | `#42B883` | Indikator sukses/hadir/selesai |
| `--color-success-text` | `#1F7A55` | `#56D39A` | Teks status sukses |
| `--color-progress` | `#9CCB3B` | `#9CCB3B` | Progres positif |
| `--color-warning` | `#E9B94F` | `#E9B94F` | Peringatan / tenggat mendekat |
| `--color-danger` | `#D96C75` | `#D96C75` | Error / bahaya / terlambat |
| `--color-info` | `#5D9CEC` | `#5D9CEC` | Informasi |
| `--color-badge` | `#F9D3BE` | `#4A2A1D` | Latar badge hangat |
| `--color-badge-text` | `#7A3512` | `#FAD2C6` | Teks di atas `--color-badge` |

**Aksen agenda (konsisten antar mode):**
| Token | Nilai | Pakai untuk |
|---|---|---|
| `--color-agenda-tugas` | `#9A78E8` | Tugas / rentang pengerjaan tugas |
| `--color-agenda-uts` | `#76A9E8` | UTS |
| `--color-agenda-uas` | `#5B8FD0` | UAS |
| `--color-agenda-ujian` | `#6F6BB5` | Ujian umum (enum `ujian`) |
| `--color-agenda-akademik` | `#E78DB7` | Agenda akademik institusi |
| `--color-agenda-kuliah` | `#8DBE83` | Jadwal kuliah |
| `--color-agenda-pengumuman` | `#E9B94F` | Pengumuman |
| `--color-agenda-terlambat` | `#D96C75` | Tugas terlambat / deadline lewat |
| `--color-agenda-materi` | `#0F766E` | Aktivitas materi |

**Tile/pill pastel:**
| Token | Light | Dark | Token teks (Light / Dark) |
|---|---|---|---|
| `--color-tile-peach` | `#FFE5DE` | `#3A2624` | `--color-tile-peach-text` (`#7A3512` / `#FAD2C6`) |
| `--color-tile-lime` | `#F1F8CC` | `#2B341B` | `--color-tile-lime-text` (`#1A2200` / `#D8ED9A`) |
| `--color-tile-lavender` | `#DFDDF3` | `#2A2842` | `--color-tile-lavender-text` (`#201F31` / `#D0CCF5`) |
| `--color-tile-sand` | `#FCF1D5` | `#38301E` | `--color-tile-sand-text` (`#7A3512` / `#F7E2A8`) |
| `--color-tile-sky` | `#DCEBFB` | `#1F2E42` | `--color-tile-sky-text` (`#201F31` / `#BDD9F7`) |
| `--color-tile-rose` | `#F7D9DC` | `#3D2228` | `--color-tile-rose-text` (`#7A3512` / `#F7C5CC`) |

**Chart:**
| Token | Light | Dark |
|---|---|---|
| `--color-chart-navy` | `#201F31` | `#EEEFF5` |
| `--color-chart-violet` | `#9A78E8` | `#9A78E8` |
| `--color-chart-lime` | `#DAF17C` | `#DAF17C` |
| `--color-chart-sky` | `#76A9E8` | `#76A9E8` |
| `--color-chart-coral` | `#FFE5DE` | `#FFE5DE` |
| `--color-chart-rose` | `#F7D9DC` | `#F7D9DC` |
| `--color-chart-track` | `#ECECF2` | `#2A2A3E` |

### 1.2 Aturan mode tema
- Light dan Dark adalah mode resmi pada seluruh halaman aplikasi (dashboard, halaman manajemen, dan login). Landing page dikecualikan.
- Default mengikuti `prefers-color-scheme` saat belum ada pilihan tersimpan; pilihan pengguna disimpan di `localStorage` key `sap_theme` (`light`/`dark`) dan diprioritaskan.
- Root memakai `data-theme="light|dark"` pada `<html>`, `<meta name="color-scheme" content="light dark">`, dan `color-scheme` CSS agar kontrol native (scrollbar, select, date picker) ikut beradaptasi.
- Anti-FOUC wajib ada: inline script ringan di `<head>` (`app-layout.blade.php` dan `auth/login.blade.php`) menetapkan `document.documentElement.dataset.theme` sebelum render utama.
- Toggle tema di topbar memiliki `aria-label` dinamis, `aria-pressed` sinkron, ikon `sun`/`moon`, dan dukungan keyboard penuh.
- Hindari hardcoded hex dan hindari `hover:bg-white` di komponen aplikasi; gunakan token semantik (`bg-card`, `hover:bg-soft`, `dark:bg-primary dark:text-primary-text`).
- Jangan menambah library tema baru.

### 1.3 Aturan penggunaan warna
- Jangan menambah warna baru di luar token tanpa alasan kuat. Jika terpaksa, tambahkan token dulu dan dokumentasikan.
- Jangan memakai lime sebagai latar teks panjang; lime hanya untuk aksen/CTA/indikator. Teks di atas lime wajib `primary-text`.
- Gunakan warna agenda secara konsisten di kalender, badge, dot notifikasi, legenda, dan timeline.
- Status tidak boleh hanya bergantung pada warna — sertakan label/ikon/bentuk.
- Kontras minimum WCAG AA untuk teks normal; pastikan kontras AA juga pada Dark Mode.

## 2. Tipografi
- **Font keluarga:** Plus Jakarta Sans (sudah dikonfigurasi via Bunny Fonts di `vite.config.js`).
- **Heading halaman (greeting):** 28–32px, font-weight 700–800, warna `text`, line-height rapat. Sertakan emoji 👋 hanya pada sapaan.
- **Judul seksi/card:** 16–18px, font-weight 700.
- **Body:** 14px, font-weight 400–500.
- **Label/meta/badge:** 11–12px, font-weight 500–600.
- **Teks di atas navy:** `#FFFFFF` (primer) / `#C9C8DA` (sekunder/muted).
- Hindari `ALL CAPS` berkepanjangan kecuali label kecil yang memang pendek (mis. "NAVIGASI" di sidebar).
- Gunakan `tabular-nums` untuk angka statistik, waktu, dan nilai.

## 3. Radius & Bentuk (token `resources/css/app.css`)
- **Sidebar & panel besar (`--radius-panel`):** `1.5rem` (`24px`, class `rounded-panel`).
- **Card, hero, modal `.ui-dialog` (`--radius-card`):** `1.25rem` (`20px`, class `rounded-card`).
- **Ubin ikon pastel & empty-state tile (`--radius-tile`):** `0.875rem` (`14px`, class `rounded-tile`).
- **Kontrol form, select, tombol sekunder, pagination (`--radius-control`):** `0.75rem` (`12px`, class `rounded-control`).
- **Pill/chip/badge/tombol utama/avatar/tab segmented:** `rounded-full`.
- Hindari sudut tajam pada elemen interaktif dan hindari mencampur nilai radius acak di luar token.

## 4. Shadow & Border
- **Shadow card Light (`--shadow-card`):** `0 1px 2px rgb(32 31 49 / 0.04), 0 6px 20px rgb(32 31 49 / 0.05)`.
- **Shadow card hover Light (`--shadow-card-hover`):** `0 2px 4px rgb(32 31 49 / 0.05), 0 12px 28px rgb(32 31 49 / 0.09)`.
- **Shadow card Dark (`--shadow-card` / `--shadow-card-hover`):** elevasi via ring halus `0 0 0 1px rgb(255 255 255 / 0.06)` dan `0 0 0 1px rgb(255 255 255 / 0.12), 0 8px 24px rgb(0 0 0 / 0.35)`.
- **Border card:** tidak ada border tebal secara default; gunakan shadow/ring halus dan kontras surface.
- **Border yang diizinkan:** input/form (`border-border`), divider tipis tabel/list (`divide-border`), border grid kalender (`border-border/80`).
- **Dilarang (dashboard):** glassmorphism/blur tebal, glow neon, gradient dekoratif berlebihan, dekorasi `blur-2xl`.

## 5. Pola Komponen

### 5.1 Shell Aplikasi (`x-app-layout`)
- Body: `min-h-dvh bg-surface font-sans text-text antialiased` dengan skip link `Lewati ke konten utama` menuju `#main-content`.
- Wrapper halaman: `p-4 sm:p-5`, grid responsif `grid-cols-1 gap-5 lg:grid-cols-[232px_minmax(0,1fr)]` dan `xl:grid-cols-[232px_minmax(0,1fr)_300px]` saat slot panel kanan tersedia. **Tidak menggunakan floating frame luar (`--color-canvas` / `--color-frame`).**
- Sidebar desktop: sticky `top-5 h-[calc(100vh-2.5rem)]`, lebar `232px`, background `bg-sidebar`, `rounded-panel`, mengambang di dalam padding halaman. Di mobile/tablet (`< lg`), sidebar tampil sebagai slide-over drawer (`#sidebar-drawer`).
- Item nav aktif: pil penuh `bg-primary text-primary-text font-semibold`. Item non-aktif: `text-sidebar-text hover:bg-sidebar-hover hover:text-white`.
- Area utama: `flex min-w-0 flex-col gap-5`, tanpa topbar berwarna penuh; header menyatu di atas `<main id="main-content">`.
- Right panel (dashboard): lebar `300px` pada `xl+`, stack di bawah konten utama pada `< xl`, berisi mini kalender + panel notifikasi/ringkasan.

### 5.2 Header Halaman (`x-topbar`, tanpa bar berlatar)
- Kiri: tombol buka drawer (mobile/tablet) + judul halaman/konteks.
- Kanan: tombol toggle tema Light/Dark (`sun`/`moon`, `aria-pressed`), tombol notifikasi (lonceng + badge unread nyata), identitas/avatar singkat.
- Tidak ada bar berwarna penuh di atas; header adalah bagian alami dari area utama.

### 5.3 Hero Banner (`x-dashboard-hero`)
- Komponen bersama untuk `mahasiswa`, `dosen`, dan `admin`.
- Fungsi: menyapa pengguna (`Selamat {waktu}, {Nama} 👋`), memberi konteks role/periode akademik nyata, menampilkan badge identitas nyata (NIM/NIDN/tahun akademik), dan 1 CTA nyata ke route aktif.
- Aset ilustrasi utama: **WebP** lokal beresolusi tinggi per role (`public/images/dashboard/hero-mahasiswa.webp`, `hero-dosen.webp`, `hero-admin.webp`, `width="3712" height="1152"`), `loading="eager"`, `fetchpriority="high"`, `decoding="async"`. Jangan mengganti ke SVG.
- Tinggi ringkas: `min-h-[136px] sm:min-h-[172px]` agar Kalender Akademik tetap segera terlihat tanpa terdorong terlalu jauh.
- Keterbacaan: scrim gradient `bg-sidebar` di kiri-ke-kanan + penyesuaian `dark:brightness-75 dark:contrast-105` menjaga kontras teks putih dan badge pada Light maupun Dark Mode tanpa `backdrop-blur` atau glow dekoratif.
- Eyebrow memakai sentence case (`Ruang belajar mahasiswa`, `Ruang pengelolaan kelas`, `Pusat administrasi akademik`) dengan aksen titik lime kecil.

### 5.4 Stat Card (`x-stat-card`)
- Struktur dashboard: tepat **4 kartu** pada baris ringkasan utama — **1 anchor card navy** (`variant="anchor"`) + **3 secondary card** (`variant="default"`).
- **Anchor card (navy):** `bg-sidebar text-white` menonjolkan metrik utama role, ikon dalam ubin `bg-white/10 text-primary`, pill status `bg-primary text-primary-text`.
- **Secondary card:** `bg-card`, `rounded-card`, `shadow-card`, ikon dalam ubin pastel (`tile-*`), label sentence case `text-xs font-medium text-muted`, angka `tabular-nums`, tanpa dekorasi garis samping atau lingkaran blur.
- Angka wajib berasal dari query backend nyata. Jangan tampilkan angka fiktif.
- Hover/focus: angkat halus (`hover:-translate-y-0.5`, `hover:shadow-card-hover`); hormati `prefers-reduced-motion`.

### 5.5 Kalender Akademik (elemen dominan)
- Komponen: `x-{role}.calendar-panel`, `x-calendar-toolbar`, `x-calendar-grid`, `x-calendar-list`, `x-calendar-event`, `x-timeline-item`.
- Card terbesar di area utama (`bg-card rounded-card shadow-card ring-1 ring-border/70`).
- Toolbar 2 baris rapi: baris 1 berisi judul periode + tombol Prev/Next + `Hari Ini` + toggle segmented `Bulan`/`Minggu`; baris 2 berisi filter jenis agenda berbasis chip interaktif (`:has(:checked)`) dan legenda warna inline.
- Grid bulan: 7 kolom, header hari responsif (`Sen`–`Min` di sempit, `Senin`–`Minggu` di `xl+`), highlight hari ini (`bg-primary text-primary-text`), highlight tanggal terpilih (`ring-2 ring-link/70`), bar event dengan garis aksen kiri `border-l-[3px]` dan kontras tinggi di Light & Dark Mode, serta indikator overflow `+N agenda`.
- Tampilan list/agenda: aktif di mobile dan tab Agenda; setiap item punya pita warna kategori di sisi kiri, chevron aksi, dan tanggal `tabular-nums`.
- Timeline view: bar horizontal dari `dipublikasikan_pada` ke `deadline` dengan titik publikasi (lingkaran) dan marker deadline (belah ketupat) yang jelas berbeda, serta penanda titik untuk ujian.
- Panel detail (`#agenda-detail`): daftar terstruktur berlatar `bg-soft/65` dengan metadata jelas dan tombol aksi ke halaman terkait.

### 5.6 Mini Kalender (`x-mini-calendar`)
- Header dengan ubin ikon pastel + navigasi bulan. Hari ini memakai lingkaran lime; tanggal terpilih memakai ring kontras; titik kecil menandai hari beragenda.
- Klik tanggal memfilter/mengarahkan kalender utama (`?date=YYYY-MM-DD`). Bukan kalender terpisah.

### 5.7 Panel Notifikasi (`x-notification-panel`)
- Daftar notifikasi nyata dengan ubin ikon pastel, judul, waktu relatif, status belum dibaca, dan tautan ke halaman detail/semua notifikasi.
- Teks minimum `text-xs` (hindari `text-[11px]` untuk keterbacaan). Empty state tenang: "Belum ada notifikasi."

### 5.8 Chart / Grafik Aktivitas
- Hanya ditampilkan jika didukung query data nyata (`x-chart.hbar`, dll.).
- Menggunakan SVG/CSS murni dengan token `--color-chart-*` tanpa library grafik tambahan. Tooltip gelap punya border halus (`dark:border-white/10`) agar jelas di Dark Mode.

### 5.9 Tabel, Pagination, & Loading State
- **Tabel:** wrapper `rounded-control` dengan `overflow-x-auto`, header sentence case `text-xs font-semibold text-muted` pada `bg-soft`, baris `hover:bg-soft/60`, angka/tanggal `tabular-nums`, tautan `text-link`, dan empty state jelas.
- **Pagination:** custom view terpusat di `resources/views/vendor/pagination/tailwind.blade.php` memakai token semantik (`bg-card`, `bg-soft`, halaman aktif `bg-primary text-primary-text`, tombol `rounded-control`, `focus-visible:ring-primary`, layout mobile & desktop).
- **Loading state:** komponen reusable `<x-loading-spinner>` (`resources/views/components/loading-spinner.blade.php`) yang ringan, berbasis SVG, dan menghormati `motion-reduce:animate-none`.

### 5.10 Form & Modal Dialog (`.ui-dialog`)
- **Form:** label selalu terlihat, input/select/textarea memakai `bg-card`/`bg-soft`, `border-border`, `rounded-control`, dan `focus:border-link focus:ring-2 focus:ring-link/20`. Error validasi tampil spesifik di bawah field.
- **Modal native (`<dialog class="ui-dialog">`):** terpusat otomatis (`margin: auto`), aman pada layar pendek (`max-height: calc(100dvh - 2rem); overflow-y: auto`), latar `bg-card`, backdrop gelap adaptif Light/Dark, header eyebrow sentence case `text-link`, tombol tutup `focus-visible:ring-primary`, dan dapat ditutup dengan `Escape`.

## 6. Ikon & Ilustrasi
- Satu set ikon inline SVG terpusat melalui `<x-icon>` (outline 1.75px, konsisten di seluruh role).
- Ikon sidebar berubah kontras saat aktif; ikon kartu berada di dalam ubin pastel (`rounded-tile`).
- Emoji hanya untuk sapaan `👋` pada header/hero dashboard.
- Ilustrasi Hero Banner menggunakan aset **WebP** lokal per role (`hero-mahasiswa.webp`, `hero-dosen.webp`, `hero-admin.webp`) yang tajam, ringan, dan menyatu dengan scrim navy. Jangan gunakan ilustrasi stok/eksternal atau animasi dekoratif berat.

## 7. Pemetaan Konten Referensi -> Data SAP (wajib)
Gunakan tabel ini saat mengimplementasikan UI agar "mirip gaya" tidak berubah menjadi "menyalin konten":

| Elemen di referensi | Di SAP (data nyata) | Jika data belum ada |
|---|---|---|
| "Hello, Devon Lane 👋" | "Selamat {waktu}, {nama} 👋" + NIM/NIDN/role konteks | Tetap tampilkan nama user dari sesi |
| Kartu "Web Design / 9.6/10" (navy) | **1 stat card anchor (navy)**: metrik utama role (mis. tugas aktif mahasiswa / perlu dinilai dosen / agenda mendatang admin) | Jangan tampilkan kartu dummy |
| 3 kartu kecil (Graphic/Color/Animation) | 3 stat card sekunder: metrik nyata role (deadline dekat, ujian mendatang, kelas aktif, dsb.) | Tampilkan hanya metrik yang tersedia |
| "Calendar February 2024" | Kalender Akademik bulan aktif (Calendar + Timeline) | Empty state kalender |
| "Your Activity" chart | Aktivitas belajar 7 hari (`aktivitas_materi`/pengumpulan_tugas`) | Sembunyikan widget, jangan chart dummy |
| "Information" + "Go Premium" | Panel notifikasi + agenda penting (deadline/ujian/pengumuman) | "Belum ada notifikasi." |
| "Download our mobile app" | Tidak ditampilkan | — |
| Kelas "Interface Design / Mon 9:00" | Jadwal kuliah/jadwal mengajar terdekat dari DB | "Belum ada jadwal." |
| "2 hour 20 min" / "64 hours" | Durasi/angka nyata hasil agregasi | Sembunyikan jika belum ada sumber data |

## 8. Gerak, Interaksi & Performa
- **CSS-first.** Gunakan CSS untuk hover, focus, active, transition warna/bayangan/transform, tooltip sederhana, dan animasi masuk (fade/slide kecil).
- **JS seperlunya.** Pakai JS hanya untuk state nyata: toggle sidebar, dropdown, modal, kalender, tab, theme toggle. Gunakan Alpine.js hanya jika sudah terpasang; jika tidak, JS vanilla kecil.
- **Dilarang menambah dependency** animasi/chart/UI (GSAP, Framer Motion, AOS, Lottie, Chart.js, dll.) tanpa persetujuan eksplisit.
- **Performa adalah fitur.** Target: interaksi terasa instan, tanpa layout shift nyata, tanpa scroll jank.
  - Jangan lazy-load media above-the-fold (hero/gambar utama); boleh lazy-load media below-the-fold.
  - Jangan ada video background, gambar besar tidak terkompresi, atau script blocking yang tidak perlu.
  - Hormati `prefers-reduced-motion: reduce` (matikan animasi non-esensial).
  - Chart (jika ada) SVG/CSS murni, tanpa library.
  - Setelah implementasi, jalankan `npm run build` dan laporkan ukuran bundle JS/CSS.
- **Aksesibilitas interaksi:** semua kontrol bisa keyboard, `:focus-visible` jelas, tooltip tidak menyembunyikan satu-satunya label kritis.

## 9. Checklist Kepatuhan (Dashboard & In-App)
Gunakan sebelum menyelesaikan pekerjaan UI dashboard dan halaman manajemen:
- [ ] Tampil rapi pada viewport target desktop (`1440×900`, `1366×768`), tablet (`768×1024`), dan mobile (`390×844`, `375×812`, `360×800`) tanpa overflow horizontal.
- [ ] Light Mode dan Dark Mode sama-sama terbaca (teks, badge, tabel, chart, kalender, modal `.ui-dialog`, form, pagination, halaman login) tanpa `hover:bg-white` atau hex hardcoded.
- [ ] Shell memakai `bg-surface` langsung + sidebar navy mengambang (`rounded-panel`), tanpa floating frame luar.
- [ ] Header tanpa topbar berwarna penuh; toggle tema + notifikasi + identitas nyata tersedia.
- [ ] Hero Banner memakai aset WebP lokal (`hero-mahasiswa.webp`, `hero-dosen.webp`, `hero-admin.webp`), tinggi ringkas, kontras aman, CTA nyata, dan emoji `👋` hanya pada sapaan.
- [ ] 4 stat card: 1 anchor navy + 3 secondary, semua data nyata, tanpa dekorasi berlebihan.
- [ ] Kalender adalah elemen terbesar di main area; mini kalender hanya menavigasi kalender utama.
- [ ] Warna agenda konsisten dengan legenda; `dipublikasikan_pada` vs `deadline` dibedakan secara eksplisit.
- [ ] Tidak ada konten referensi yang disalin; tidak ada data dummy sebagai data nyata.
- [ ] Tidak ada gradient berlebihan, glow, `blur-2xl`, atau glassmorphism.
- [ ] Tidak ada library animasi/chart/UI baru; CSS-first; `prefers-reduced-motion` dipatuhi (termasuk `<x-loading-spinner>`).
- [ ] Tidak ada media above-the-fold yang di-lazy-load; aset WebP hero memakai `loading="eager"` dan `fetchpriority="high"`.
- [ ] Fokus keyboard (`:focus-visible`) terlihat; skip link ke `#main-content` tersedia; kontras teks lulus WCAG AA.
- [ ] `npm run build` lulus dan ukuran bundle JS/CSS dicatat.