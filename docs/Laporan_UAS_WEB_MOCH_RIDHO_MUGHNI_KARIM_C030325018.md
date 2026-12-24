# LAPORAN PRAKTIKUM UJIAN AKHIR SEMESTER WEB
**Portal Institusi Sekolah Tinggi Bisnis & Inkubator Bisnis Mahasiswa (Project 5)**

- **Nama:** Moch Ridho Mughni Karim
- **NIM:** C030325018
- **Kelas:** TI 3D
- **Institusi:** Politeknik Negeri Banjarmasin — Jurusan Teknik Elektro, Program Studi D3 Teknik Informatika (2026)

---

## 1. Tujuan
Ujian Akhir Semester (UAS) Praktik Web bertujuan untuk membangun sebuah portal institusi perguruan tinggi dari tahap perancangan Product Requirements Document (PRD) hingga aplikasi berjalan secara online. Pada proyek ini, mahasiswa mengerjakan Project Nomor 5 yaitu Portal Sekolah Tinggi Bisnis dengan modul khusus Inkubator Bisnis Mahasiswa dan Produk (tabel `startups`). Selain itu, proyek ini bertujuan untuk menerapkan sistem autentikasi, pembatasan hak akses pengguna (RBAC) untuk peran `admin` dan `editor`, validasi server-side, pengujian otomatis menggunakan PHPUnit, migrasi database ke PostgreSQL Supabase, serta deployment ke Vercel.

## 2. Dasar Teori
- **Website:** Kumpulan halaman yang saling terhubung dan dapat diakses melalui browser untuk menyampaikan informasi institusi, mengelola data konten, serta menyediakan layanan publik kepada pengguna.
- **Laravel 13 & Blade:** Framework PHP dengan pola MVC (Model-View-Controller) yang menyediakan fitur routing, controller, Eloquent ORM, migration, validasi, autentikasi, serta Blade templating engine.
- **Tailwind CSS & Alpine.js:** Framework CSS utility-first untuk tampilan responsif (360 px dan 1366 px) serta Alpine.js untuk interaktivitas ringan pada navbar mobile dan sidebar admin.
- **Autentikasi & RBAC:** Proses verifikasi identitas pengguna saat login dan pengaturan hak akses berdasarkan peran (`admin` dengan akses penuh termasuk manajemen pengguna, serta `editor` yang hanya mengelola berita, pengumuman, dan inkubator startup).
- **Database, Migration, Supabase & Vercel:** Struktur tabel didefinisikan melalui migration Laravel, dikembangkan secara lokal dengan MySQL (XAMPP), lalu dimigrasikan ke PostgreSQL Supabase (Data API nonaktif) beserta Supabase Storage untuk unggahan gambar, dan di-deploy ke Vercel.

## 3. Alat dan Bahan
1. Laptop/komputer dengan sistem operasi Windows 11.
2. Visual Studio Code dan Antigravity IDE sebagai editor kode.
3. Google Stitch untuk perancangan desain antarmuka UI/UX.
4. PHP 8.3 dan Composer untuk menjalankan Laravel 13.
5. Node.js dan Vite untuk kompilasi asset Tailwind CSS dan Alpine.js.
6. MySQL (XAMPP) dan PostgreSQL Supabase sebagai database.
7. GitHub dan Vercel untuk version control dan deployment online.
8. Browser Google Chrome untuk pengujian aplikasi.

## 4. Tempat dan Waktu Pelaksanaan
- **Tempat:** Pengerjaan Mandiri (Take-Home Project)
- **Waktu:** 23–24 Desember 2026

## 5. Langkah Kerja
### 5.1 Tugas 1 & 2 – Penyusunan PRD, AGENTS.md, dan Prompt Desain
Disusun dokumen `docs/PRD.md`, `AGENTS.md`, dan `docs/prompt-desain.md` untuk mendefinisikan fitur publik, fitur admin, hak akses, tabel database, dan kriteria selesai.

### 5.2 Tugas 3 sampai 6 – Desain Google Stitch dan Ekspor ke `design/`
Dirancang antarmuka portal Sekolah Tinggi Bisnis Nusantara (STBN) dengan penekanan pada modul khusus Inkubator Bisnis Mahasiswa dan Produk, lalu disimpan ke `design/DESIGN.md`.

### 5.3 Tugas 7 – Inisialisasi Proyek Laravel 13 dan Repositori Git
Diinisialisasi proyek Laravel 13 (`v13.11.0`) beserta `alpinejs` dan repositori Git pada branch `main` dengan `.gitignore` agar `.env` tidak ikut terunggah.

### 5.4 Tugas 8 – Pembangunan Halaman Publik (Frontend)
Dibangun halaman Beranda, Profil, Program Studi, Fasilitas, Berita & Pengumuman berpaginasi dengan `slug` unik, serta katalog & detail Inkubator Bisnis Mahasiswa (`/inkubator`, `/inkubator/{slug}`) yang responsif pada lebar 360 px dan 1366 px.

### 5.5 Tugas 9 – Pembangunan Backend, RBAC, Modul Khusus, dan Pengujian
Dibuat 6 tabel database (`users`, `news`, `announcements`, `study_programs`, `facilities`, `startups`), middleware `EnsureUserHasRole` (menolak `editor` dengan HTTP `403` pada `/admin/users`), validasi server-side, trait `HasUniqueSlug`, dan 8 feature test PHPUnit (49 assertions passed).

### 5.6 Tugas 10 & 11 – Migrasi Database ke PostgreSQL Supabase dan Storage
Dibuat proyek Supabase (`fgzgjxgqocktllylejid`), dinonaktifkan Data API, dibuat bucket publik `portal-media`, dan dijalankan `php artisan migrate --seed` ke Session Pooler PostgreSQL Supabase.

### 5.7 Tugas 12 – Push ke GitHub, Deploy ke Vercel, dan Pengujian Online
Kode di-push ke `https://github.com/c030325018-cell/SEKOLAH-TINGGI-BISNIS` dan di-deploy ke `https://sekolah-tinggi-bisnis.vercel.app` menggunakan `vercel.json` dan `api/index.php`. Seluruh rute publik dan `/login` terverifikasi berstatus HTTP `200 OK`.

## 6. Kesimpulan
Portal Institusi Sekolah Tinggi Bisnis Nusantara (STBN) beserta modul khusus Inkubator Bisnis Mahasiswa dan Produk (`startups`) berhasil dibangun dengan Laravel 13, Blade, Tailwind CSS, dan Alpine.js hingga online di Vercel menggunakan PostgreSQL dan Storage dari Supabase. Seluruh ketentuan teknis termasuk RBAC `admin`/`editor`, validasi server-side, paginasi, `slug` unik, tampilan responsif 360 px & 1366 px, serta 8 feature test PHPUnit telah terpenuhi dan berjalan dengan baik.
