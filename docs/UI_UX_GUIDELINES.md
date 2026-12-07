# UI/UX Guidelines — Student Academic Planner

## 1. Tujuan pengalaman pengguna
Antarmuka harus membuat pengguna cepat memahami:
- Apa yang harus dilakukan.
- Kapan tugas atau agenda berlangsung.
- Apa yang sudah selesai dan belum selesai.
- Ke mana pengguna harus pergi untuk tindakan berikutnya.

Desain bukan sekadar dekorasi. Kejelasan informasi, konsistensi, dan kemudahan penggunaan lebih penting daripada efek visual.

## 2. Arah visual
Aplikasi mempertahankan identitas visual **Student Academic Planner** (terinspirasi bentuk dari referensi `docs/reference/eduplex-dashboard.png` dan komposisi Hero + Stat Cards Tahap 2–3). **Light Mode dan Dark Mode adalah mode resmi** (keputusan Tahap 3) dan wajib dipertahankan.

- **Identitas SAP:** Navy `#201F31`, Lime `#DAF17C`, Off-white `#F8F8F8`, aksen lavender/peach/pastel pendukung, font Plus Jakarta Sans.
- **Light Mode:** surface off-white (`--color-surface: #F8F8F8`), sidebar navy mengambang (`--color-sidebar: #201F31`), card putih (`--color-card: #FFFFFF`), aksen lime (`--color-primary: #DAF17C`).
- **Dark Mode:** surface gelap bernuansa navy (`--color-surface: #12121C`), card `#1A1A28`, teks terang `#EEEFF5`, aksen lime tetap menjadi penanda aktif/CTA dengan kontras aman.
- **Struktur shell:** tetap menggunakan `bg-surface` langsung dengan padding halaman dan sidebar navy mengambang (`rounded-panel`) — **tanpa** floating frame luar (`--color-canvas` / `--color-frame`).
- **Prinsip:** kedua mode harus terasa sebagai produk yang sama. Gunakan token semantik dari `resources/css/app.css`, bukan hardcoded hex atau `hover:bg-white` pada komponen.
- **Ciri bentuk utama:** radius konsisten (`rounded-panel`, `rounded-card`, `rounded-tile`, `rounded-control`), tombol utama/pil/avatar `rounded-full`, card tanpa border tebal, shadow halus (Light) / ring halus (Dark).
- **Hindari:** glassmorphism/blur tebal, glow neon, gradient dekoratif berlebihan, warna aksen baru di luar token, dark mode yang sekadar invert warna tanpa hierarki.

## 3. Layout global
- Satu application shell untuk mahasiswa, dosen, dan admin.
- Struktur dashboard: sidebar kiri mengambang + area utama (tanpa topbar berwarna penuh) + panel kanan (dashboard).
- Sidebar: brand SAP, menu sesuai role, item aktif pil lime, profil singkat di bawah.
- Header area utama: greeting personal, subteks konteks/tanggal/periode, aksi kanan (search bila nyata, toggle tema, notifikasi, avatar).
- Panel kanan dashboard: notifikasi, mini kalender, deadline/ujian/agenda penting.
- Landing page tidak memakai shell dashboard ini dan mengikuti `docs/LANDING_PAGE.md`.

## 4. Aturan Light/Dark Mode
- Mode awal mengikuti preferensi sistem bila user belum memilih; pilihan user disimpan di `localStorage` key `sap_theme`.
- Root theme memakai `data-theme="light|dark"`. Implementasi anti-FOUC wajib ada (set tema awal sebelum render utama).
- Toggle tema berada di area header/topbar dashboard, punya label aksesibel, `aria-pressed`/state sinkron, ikon sun/moon yang sesuai, dan dapat dipakai dengan keyboard.
- Semua komponen wajib dicek di Light dan Dark: background, surface, text, muted text, border, icon, link, badge, chart, focus, hover, disabled, selected, modal, empty state.
- Jangan menambah library tema/dependency baru.

## 5. Hierarki dashboard
Prioritas visual:
1. Sapaan personal + konteks (periode/tanggal/identitas role).
2. Hero Banner (jika digunakan pada dashboard role).
3. Ringkasan angka penting (stat cards).
4. Kalender akademik sebagai fokus utama.
5. Notifikasi dan agenda mendatang.
6. Jadwal terdekat.
7. Informasi pendukung.

### 5.1 Hero Banner per role
- Hero Banner dipertahankan untuk dashboard mahasiswa, dosen, dan admin melalui komponen bersama `x-dashboard-hero`.
- Isi wajib: sapaan/nama (dengan emoji `👋` khusus sapaan), konteks akademik nyata, badge identitas/periode nyata, dan 1 CTA yang benar-benar berfungsi.
- Ilustrasi lokal per role menggunakan aset **WebP** (`public/images/dashboard/hero-mahasiswa.webp`, `hero-dosen.webp`, `hero-admin.webp`) sebagai aset utama — bukan SVG — dengan `loading="eager"` dan `fetchpriority="high"`.
- Tinggi ringkas (`min-h-[136px] sm:min-h-[172px]`) agar tidak mendorong Kalender Akademik terlalu jauh ke bawah.
- Hero harus terbaca di Light dan Dark Mode melalui scrim navy dan penyesuaian kecerahan Dark Mode tanpa `backdrop-blur` atau glow dekoratif.
- Jangan gunakan hero untuk data palsu, promo fiktif, atau CTA mati.

### 5.2 Stat Cards
- Tepat 4 kartu ringkasan utama: **1 anchor card navy + 3 secondary card**.
- Anchor card menonjolkan metrik paling penting untuk role.
- Secondary card memakai surface/tile pastel lembut yang konsisten.
- Semua angka berasal dari data backend nyata. Jika data tidak ada, jangan tampilkan angka palsu.

## 6. Pola halaman dashboard
### 6.1 Dashboard mahasiswa
- Sapaan dengan nama lengkap.
- Hero Banner mahasiswa + CTA relevan.
- Tahun akademik dan semester aktif.
- 4 stat cards (1 anchor + 3 secondary) dengan data nyata.
- Kalender akademik besar (Calendar View + Timeline View).
- Mini kalender navigasi.
- Panel notifikasi.
- Jadwal terdekat / progres pembelajaran (hanya data nyata).

### 6.2 Dashboard dosen
- Hero Banner dosen + CTA relevan.
- Jadwal mengajar hari ini/minggu ini.
- Tugas dibuat/pengumpulan/penilaian (data nyata).
- Kelas yang diampu.
- Kalender akademik besar.
- Notifikasi akademik.

### 6.3 Dashboard admin
- Hero Banner admin + CTA relevan.
- Ringkasan institusi (mahasiswa aktif, dosen, mata kuliah, kelas aktif) dari query nyata.
- Tahun akademik/semester aktif.
- Kalender akademik institusi.
- Aktivitas administrasi terbaru.

## 7. Aturan kalender UI
Kalender adalah komponen paling penting.

### 7.1 Elemen wajib
- Navigasi bulan/minggu.
- Tombol "Hari ini".
- Toggle Bulanan / Mingguan / Agenda-List (sesuai konteks).
- Legenda warna/bentuk.
- Filter jenis agenda.
- Detail agenda saat item dipilih.
- Empty state yang jelas.

### 7.2 Tampilan
- Month view: grid kalender dengan event chip/pill.
- Week view: distribusi agenda mingguan.
- Agenda/list view: daftar kronologis, prioritas pada mobile.
- Timeline view: rentang waktu tugas (`dipublikasikan_pada` sampai `deadline`) dan penanda ujian.

### 7.3 Pembeda visual agenda
Warna adalah pembeda utama, tetapi bukan satu-satunya:
- Tugas: warna agenda tugas + label.
- Deadline tugas: warna deadline + bentuk marker tegas.
- UTS: warna UTS + label.
- UAS: warna UAS + label.
- Jadwal Kuliah: warna kuliah + label.
- Agenda Akademik: warna akademik + label.
- Pengumuman: warna pengumuman + label.

### 7.4 Aturan tugas
- Tanggal publikasi tugas dan deadline wajib tampil sebagai dua informasi berbeda.
- Timeline tugas menunjukkan rentang pengerjaan.
- Status tugas (belum dikerjakan, sedang dikerjakan, sudah dikumpulkan, terlambat) harus terlihat.
- Tugas terlambat tetap terlihat sesuai aturan data/akses yang berlaku.

### 7.5 Interaksi kalender
- Klik/tap item membuka detail.
- Hover/focus menampilkan state jelas.
- Navigasi periode tidak kehilangan konteks filter/tab yang relevan.
- Data selalu berdasarkan role dan sumber data nyata.
- Jangan ubah perilaku data/service/query hanya untuk merapikan UI.

## 8. Komponen UI
Gunakan komponen reusable secara konsisten:
- Button (primary/secondary/ghost/danger).
- Input/select/textarea/checkbox.
- Badge status.
- Card/panel.
- Table + pagination.
- Modal/drawer.
- Notification item.
- Empty state.
- Skeleton/loading.
- Calendar dan timeline.
- Hero banner dan stat card.

### 8.1 Button
- Primary: lime background, teks gelap, radius full/control sesuai komponen.
- Secondary: surface/card/soft dengan border halus.
- Danger: merah semantik.
- Semua state harus ada: default, hover, active, focus-visible, disabled, loading (bila dipakai).

### 8.2 Form
- Label selalu terlihat.
- Placeholder bukan pengganti label.
- Error message spesifik dan dekat field.
- Input tanggal/waktu jelas untuk publikasi, deadline, jadwal, dan ujian.

### 8.3 Tabel, Pagination, Loading & Dialog
- **Tabel:** kolom mudah dipindai (header sentence case `text-xs`), aksi baris konsisten, `tabular-nums` untuk angka/tanggal, empty state jelas, responsif (`overflow-x-auto` terkontrol di mobile).
- **Pagination:** memakai custom view `resources/views/vendor/pagination/tailwind.blade.php` yang mengikuti token Light/Dark dan halaman aktif lime.
- **Loading state:** memakai `<x-loading-spinner>` yang menghormati `prefers-reduced-motion`.
- **Dialog modal:** memakai native `<dialog class="ui-dialog">` yang terpusat (`margin: auto`), dapat discroll aman (`max-height: calc(100dvh - 2rem)`), dan memiliki backdrop adaptif Light/Dark.

## 9. Aksesibilitas
- Kontras teks memenuhi WCAG AA di Light dan Dark Mode.
- Semua fungsi utama bisa dipakai keyboard.
- `:focus-visible` jelas.
- Icon button punya `aria-label`.
- Modal punya struktur semantik dan dapat ditutup dengan cara yang jelas (termasuk Escape bila didukung komponen).
- Status tidak hanya mengandalkan warna.
- Hormati `prefers-reduced-motion`.

## 10. Responsivitas
Target utama:
- `1440×900` (desktop standar)
- `1366×768` (laptop)
- `768×1024` (tablet)
- `390×844` (mobile modern)
- `375×812` (mobile kompak)
- `360×800` (mobile kecil)

Aturan:
- Mobile: sidebar menjadi slide-over drawer; kalender tetap usable (agenda/list diprioritaskan); tombol dan kontrol punya target sentuh layak; tanpa overflow horizontal.
- Tablet: panel kanan stack rapi di bawah area utama; kalender tetap dominan.
- Desktop: sidebar navy sticky mengambang di kiri, area utama + kalender besar di tengah, panel kanan terlihat di `xl+`.

## 11. Performa
- CSS-first untuk visual.
- JS hanya untuk state/interaksi nyata.
- Jangan tambah library animasi/chart/UI tanpa persetujuan.
- Jangan lazy-load media above-the-fold.
- Lazy-load media below-the-fold bila relevan.
- Gambar harus punya ukuran jelas dan tidak berat.
- Hormati `prefers-reduced-motion`.

## 12. Hal yang harus dihindari
- Menyalin konten teks dari referensi visual.
- Data dummy yang tampak seperti data nyata.
- Dark mode yang merusak kontras/hierarki.
- Hardcoded warna yang mengabaikan token.
- Komponen kalender berbeda-beda antar role tanpa alasan.
- Modal/detail kalender yang tidak konsisten.
- Mengubah backend/logic demi kebutuhan visual.