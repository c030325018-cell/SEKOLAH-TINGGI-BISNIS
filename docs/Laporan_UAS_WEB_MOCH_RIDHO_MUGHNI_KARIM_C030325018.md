# LAPORAN PRAKTIKUM UJIAN AKHIR SEMESTER (UAS)
## MATA KULIAH WEB — PORTAL INSTITUSI SEKOLAH TINGGI BISNIS NUSANTARA (STBN)

---

**Disusun Oleh:**
- **Nama:** Moch Ridho Mughni Karim
- **NIM:** C030325018
- **Nomor Absen / Project:** 5
- **Program Studi:** Teknik Informatika (Semester III)
- **Dosen Pengampu:** Arifin Noor Asyikin
- **Institusi Project:** Sekolah Tinggi Bisnis
- **Modul Khusus:** Inkubator Bisnis Mahasiswa dan Produk (`startups`)

---

## 1. Pendahuluan & Tujuan Proyek
Pada Ujian Akhir Semester (UAS) mata kuliah Praktik Web ini, saya mendapatkan **Project Nomor 5** yaitu membangun portal resmi untuk **Sekolah Tinggi Bisnis** dengan modul khusus **Inkubator Bisnis Mahasiswa dan Produk** menggunakan tabel utama `startups`.

Portal ini saya beri nama **Sekolah Tinggi Bisnis Nusantara (STBN)**. Tujuannya adalah menyediakan website institusi yang informatif untuk publik (berisi hero, sambutan pimpinan, visi-misi, program studi, berita, pengumuman, fasilitas, dan showcase startup mahasiswa) sekaligus panel admin yang aman untuk mengelola konten menggunakan pembagian dua hak akses (`admin` dan `editor`).

---

## 2. Teknologi & Alat Bantu yang Digunakan
Sesuai ketentuan soal UAS, stack dan alat bantu yang saya gunakan dalam proyek ini adalah:
- **Backend & Template:** Laravel 13 (`v13.11.0`, PHP 8.3.33) dan Laravel Blade
- **Frontend Styling & Interaktivitas:** Tailwind CSS v4 + Alpine.js (dibuild dengan Vite)
- **Database Lokal & Produksi:** MySQL (XAMPP) saat pengembangan lokal, lalu dimigrasikan ke PostgreSQL di **Supabase** (dengan **Data API dinonaktifkan**)
- **Penyimpanan Media:** Disk `public` (lokal) dan **Supabase Storage** bucket `portal-media` (produksi)
- **Deployment & Version Control:** GitHub & **Vercel**
- **Alat Bantu AI & Desain:** Google Stitch (termasuk integrasi MCP), Antigravity IDE, dan dokumentasi prompt yang disimpan di folder `docs/`

---

## 3. Alur Pengerjaan (Tugas 1 s.d. Tugas 12)

### Tugas 1 & 2: Penyusunan PRD, `AGENTS.md`, dan Prompt Desain
Langkah pertama yang saya kerjakan adalah menyusun **Product Requirements Document (PRD)** pada berkas `docs/PRD.md`. Di dalamnya saya merinci fitur halaman publik, fitur dashboard admin, pembagian role (`admin` dan `editor`), struktur tabel database, serta kriteria selesai (*Definition of Done*).

Setelah PRD selesai, saya membuat `AGENTS.md` sebagai panduan teknis agar pengembangan tetap konsisten dengan aturan proyek (Laravel 13, Blade, Tailwind, validasi server-side, paginasi, slug unik, dan proteksi role `403`). Saya juga menyusun prompt desain pada `docs/prompt-desain.md` beserta catatan revisinya.

### Tugas 3, 4, 5, & 6: Desain di Google Stitch & Ekspor ke `design/`
Saya menggunakan Google Stitch untuk merancang tampilan portal dengan tema korporat bisnis (perpaduan Deep Navy `#0F172A` / `#1E3A8A` dan aksen Amber Gold `#D97706`). Pada proses revisi desain, saya menekankan bagian **Inkubator Bisnis Mahasiswa dan Produk** agar tampil menonjol lengkap dengan badge tahap inkubasi (`Ideation`, `MVP`, `Growth`, `Graduated`), serta memastikan tampilan mobile (`360 px`) tetap rapi tanpa geser horizontal. Hasil spesifikasi sistem desain saya simpan ke folder `design/DESIGN.md`.

### Tugas 7: Inisialisasi Proyek Laravel 13 & Repositori Git
Saya menginisialisasi proyek Laravel 13 (`v13.11.0`) menggunakan Composer dengan PHP 8.3.33 pada direktori `C:\SEKOLAH_TINGGI_BISNIS\uas`, menginstal `alpinejs` via npm, serta menyiapkan repositori Git pada branch `main` dengan `.gitignore` agar file sensitif seperti `.env` tidak ikut terunggah ke GitHub.

### Tugas 8: Pembangunan Frontend Halaman Publik
Saya menyusun prompt frontend pada `docs/prompt-frontend.md`, lalu membangun seluruh tampilan publik menggunakan Blade, Tailwind CSS, dan Alpine.js:
- **Beranda (`/`):** Hero section, sambutan Ketua STBN, ringkasan Visi-Misi, highlight **Inkubator Bisnis Mahasiswa & Produk**, daftar Program Studi, Berita terbaru, Pengumuman terbaru, Fasilitas, dan Footer.
- **Profil & Visi-Misi (`/profil`), Program Studi (`/program-studi`), dan Fasilitas (`/fasilitas`).**
- **Berita (`/berita` & `/berita/{slug}`)** dan **Pengumuman (`/pengumuman` & `/pengumuman/{slug}`):** Dilengkapi pencarian, paginasi, dan URL detail berbasis `slug` unik.
- **Modul Khusus Inkubator Bisnis (`/inkubator` & `/inkubator/{slug}`):** Menampilkan katalog startup dan produk mahasiswa lengkap dengan filter tahap inkubasi, filter kategori, pencarian, paginasi, serta halaman detail startup (nama produk, tagline, tim founder mahasiswa, cohort, website, dan email kontak).

Untuk tampilan responsif, navbar memakai menu hamburger Alpine.js pada ukuran layar `360 px` dan navigasi penuh pada layar `1366 px`.

### Tugas 9: Pembangunan Backend, Autentikasi, Role, CRUD Admin & Testing
Saya menyusun prompt backend di `docs/prompt-backend.md`, lalu membangun:
1. **Struktur Database (5 tabel utama selain `users`):**
   - `users` (dengan kolom `role`: `admin` atau `editor`)
   - `news`
   - `announcements`
   - `study_programs`
   - `facilities`
   - `startups` (**tabel modul khusus Inkubator Bisnis Mahasiswa**)
2. **Hak Akses (Middleware `EnsureUserHasRole`):**
   - Role **`admin`** dapat mengakses semua modul termasuk `/admin/users`, `/admin/study-programs`, dan `/admin/facilities`.
   - Role **`editor`** hanya dapat mengakses Dashboard, Berita, Pengumuman, dan Inkubator Startup, serta **otomatis ditolak dengan HTTP `403 Forbidden`** saat mencoba mengakses manajemen pengguna (`/admin/users`), program studi, maupun fasilitas.
3. **Validasi Server-Side, Slug Unik, dan Seeder:**
   - Setiap controller admin memvalidasi input di sisi server.
   - Trait `HasUniqueSlug` memastikan setiap `slug` yang dibuat tidak bentrok meskipun judulnya sama.
   - `DatabaseSeeder` mengisi data awal untuk 2 akun (`admin@stbn.ac.id` dan `editor@stbn.ac.id`), 4 program studi, 4 fasilitas, 5 berita, 4 pengumuman, dan 6 startup mahasiswa.
4. **Pengujian Otomatis (`php artisan test`):**
   - Saya membuat feature test pada `tests/Feature/PortalTest.php` dan menjalankan `php artisan test`. Seluruh **8 test (49 assertions)** berhasil lulus (*passed*), termasuk test yang membuktikan `editor` ditolak `403` pada `/admin/users`, validasi input ditolak jika tidak valid, dan `slug` unik berfungsi dengan baik.

### Tugas 10 & 11: Konfigurasi Supabase (PostgreSQL & Storage)
Pada tahap online database:
1. Saya membuat proyek Supabase (`fgzgjxgqocktllylejid`).
2. Saya menonaktifkan **Data API** pada menu *Project Settings → Data API* sesuai ketentuan soal agar akses database hanya lewat koneksi backend Laravel.
3. Saya membuat bucket **Storage** publik bernama `portal-media` dan menghubungkannya melalui `App\Services\MediaStorageService` agar unggahan gambar dari panel admin tersimpan ke Supabase Storage saat online.
4. Saya mengaktifkan ekstensi `pdo_pgsql` dan `pgsql` di PHP 8.3, mengarahkan `.env` ke **Session Pooler PostgreSQL Supabase** (`aws-1-eu-west-1.pooler.supabase.com:5432`), lalu menjalankan `php artisan migrate --seed` sehingga seluruh tabel dan data awal berhasil masuk ke PostgreSQL Supabase.

### Tugas 12: Push ke GitHub & Deploy ke Vercel
Setelah seluruh kode diverifikasi dan di-commit, saya mengunggah repositori ke GitHub (`https://github.com/c030325018-cell/SEKOLAH-TINGGI-BISNIS`) tanpa menyertakan `.env`. Untuk keperluan deployment serverless Vercel, saya menambahkan `vercel.json` (dengan `buildCommand: npm run build` dan `outputDirectory: public`) serta entrypoint `api/index.php` yang mengarahkan cache view/config Laravel ke direktori `/tmp` agar kompatibel dengan filesystem Vercel yang bersifat read-only.

Seluruh Environment Variables (`APP_KEY`, kredensial PostgreSQL Supabase, dan `SUPABASE_URL` / `SUPABASE_SERVICE_ROLE_KEY` / `SUPABASE_STORAGE_BUCKET`) dipasang di Vercel, lalu aplikasi di-deploy ke production pada URL:
**https://sekolah-tinggi-bisnis.vercel.app**

Pengujian langsung pada URL production menunjukkan seluruh halaman publik (`/`, `/inkubator`, `/berita`, `/pengumuman`, `/program-studi`, `/fasilitas`) dan halaman `/login` mengembalikan status **HTTP 200 OK** serta menampilkan data dari PostgreSQL Supabase.

---

## 4. Kendala yang Dihadapi & Solusinya
1. **Perbedaan Versi PHP di XAMPP:** PHP bawaan XAMPP masih versi 8.0.30, sedangkan Laravel 13 membutuhkan PHP minimal 8.3. Solusinya, saya tetap memakai **MySQL XAMPP** untuk database lokal, namun menjalankan perintah Artisan menggunakan binary **PHP 8.3.33** dan membuatkan skrip bantu `start-server.bat` serta `test.bat`.
2. **Error `outputDirectory` saat Deploy Vercel:** Saat deploy pertama kali, Vercel gagal karena mencari folder `dist` (default Vite). Masalah ini saya selesaikan dengan menambahkan `"outputDirectory": "public"` pada `vercel.json` dan menambahkan `.vercelignore` agar file lokal seperti `.env` dan `node_modules` tidak ikut terunggah.
3. **Vite Font Plugin Offline:** Pada saat build awal Vite mencoba mengunduh font dari `fonts.bunny.net`. Saya menyesuaikan `vite.config.js` dan `resources/css/app.css` agar menggunakan system font stack yang stabil dan cepat saat di-build maupun diakses.

---

## 5. Daftar Tautan & Akun Uji Pengumpulan
- **URL Aplikasi Live (Vercel):** https://sekolah-tinggi-bisnis.vercel.app
- **Halaman Modul Khusus (Inkubator Bisnis):** https://sekolah-tinggi-bisnis.vercel.app/inkubator
- **Repositori GitHub:** https://github.com/c030325018-cell/SEKOLAH-TINGGI-BISNIS
- **Akun Uji Admin (`/login`):** `admin@stbn.ac.id` | Password: `AdminStbn2026!`
- **Akun Uji Editor (`/login`):** `editor@stbn.ac.id` | Password: `EditorStbn2026!`

---

## 6. Kesimpulan
Melalui proyek UAS ini, portal resmi **Sekolah Tinggi Bisnis Nusantara (STBN)** beserta modul khusus **Inkubator Bisnis Mahasiswa dan Produk (`startups`)** berhasil dibangun dari tahap perancangan PRD dan desain hingga online di Vercel menggunakan PostgreSQL dan Storage dari Supabase. Seluruh syarat teknis—mulai dari minimal 4 tabel utama selain `users`, dua role (`admin` dan `editor`), validasi server-side, paginasi, `slug` unik, tampilan responsif `360 px` dan `1366 px`, hingga minimal 5 feature test—telah terpenuhi dan berjalan dengan baik.
