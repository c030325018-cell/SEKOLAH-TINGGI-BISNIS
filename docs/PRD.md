# Product Requirements Document (PRD)
## Portal Institusi Sekolah Tinggi Bisnis Nusantara (STBN) & Inkubator Bisnis Mahasiswa

**Identitas Proyek**
- **Mahasiswa:** Moch Ridho Mughni Karim
- **NIM:** C030325018
- **Nomor Project:** 5
- **Institusi:** Sekolah Tinggi Bisnis
- **Modul Khusus:** Inkubator Bisnis Mahasiswa dan Produk (`startups`)
- **Stack Wajib:** Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal) → PostgreSQL (Supabase) + Supabase Storage (Data API nonaktif) → Vercel

---

## 1. Tujuan Produk
Membangun portal resmi **Sekolah Tinggi Bisnis Nusantara (STBN)** yang informatif, modern, dan responsif bagi calon mahasiswa, mahasiswa aktif, mitra industri, dan masyarakat umum, serta menonjolkan **Inkubator Bisnis Mahasiswa dan Produk** sebagai modul unggulan institusi untuk memamerkan startup dan produk karya mahasiswa.

---

## 2. Pengguna & Hak Akses (Role-Based Access Control)
Sistem memiliki dua role terautentikasi:
1. **`admin` (Administrator Penuh)**
   - Akses penuh ke seluruh modul: Dashboard, Berita (`news`), Pengumuman (`announcements`), Program Studi (`study_programs`), Fasilitas (`facilities`), Inkubator Startup (`startups`), dan **Manajemen Pengguna (`users`)**.
2. **`editor` (Editor Konten)**
   - Akses ke Dashboard, Berita (`news`), Pengumuman (`announcements`), dan Inkubator Startup (`startups`).
   - **Ditolak (`403 Forbidden`)** saat mengakses **Manajemen Pengguna (`users`)**, Program Studi (`study_programs`), dan Fasilitas (`facilities`).

---

## 3. Fitur Publik (Frontend)
Semua halaman publik harus tampil rapi pada lebar **360 px (mobile)** dan **1366 px (desktop)**, menggunakan Laravel Blade, Tailwind CSS, dan Alpine.js:

1. **Beranda (`/`)**
   - **Navbar:** Logo STBN, menu navigasi responsif (Beranda, Profil & Visi-Misi, Program Studi, Inkubator Bisnis, Berita, Pengumuman, Fasilitas, Login Admin).
   - **Hero Section:** Headline kampus bisnis modern, subheadline, dan CTA utama (Jelajahi Inkubator Bisnis & Lihat Program Studi).
   - **Sambutan Ketua Sekolah Tinggi Bisnis:** Foto/ilustrasi pimpinan, kutipan sambutan, nama & jabatan.
   - **Visi, Misi & Profil Singkat:** Ringkasan visi, misi, dan keunggulan institusi.
   - **Program Studi Unggulan:** Daftar ringkas program studi bisnis (S1 Manajemen Bisnis, S1 Akuntansi Bisnis, S1 Kewirausahaan Digital, D3 Bisnis Digital).
   - **Highlight Inkubator Bisnis Mahasiswa & Produk (Modul Khusus):** Kartu startup/produk unggulan mahasiswa dengan badge tahap (`Ideation`, `MVP`, `Growth`, `Graduated`).
   - **Berita & Pengumuman Terbaru:** Berita terbaru & daftar pengumuman penting.
   - **Fasilitas Kampus:** Ringkasan fasilitas penunjang bisnis dan inkubator (Business Lab, Co-Working Space, Ruang Pitching, Perpustakaan Bisnis).
   - **Footer:** Informasi alamat kampus, kontak resmi, tautan cepat, dan hak cipta.

2. **Halaman Profil & Visi-Misi (`/profil`)**
   - Visi, misi, tujuan institusi, struktur singkat, dan nilai inti kewirausahaan.

3. **Halaman Program Studi (`/program-studi`)**
   - Daftar lengkap program studi beserta jenjang, akreditasi, deskripsi, dan prospek karier.

4. **Halaman Fasilitas (`/fasilitas`)**
   - Daftar fasilitas kampus lengkap dengan kategori, kapasitas, dan foto/gambar.

5. **Halaman Berita (`/berita` & `/berita/{slug}`)**
   - Daftar berita dengan **paginasi** dan pencarian judul.
   - Halaman detail berita menggunakan **`slug` unik**, menampilkan gambar, tanggal terbit, penulis, dan isi lengkap.

6. **Halaman Pengumuman (`/pengumuman` & `/pengumuman/{slug}`)**
   - Daftar pengumuman dengan **paginasi**.
   - Halaman detail pengumuman menggunakan **`slug` unik**.

7. **Halaman Modul Khusus: Inkubator Bisnis Mahasiswa & Produk (`/inkubator` & `/inkubator/{slug}`)**
   - Katalog startup & produk mahasiswa dengan **paginasi**, filter tahap (`Ideation`, `MVP`, `Growth`, `Graduated`), filter kategori, dan pencarian.
   - Halaman detail startup menggunakan **`slug` unik**, menampilkan nama startup, nama produk, tagline, tim pendiri (mahasiswa), angkatan/cohort, deskripsi produk, logo/foto produk, tautan website/demo, dan email kontak.

---

## 4. Fitur Admin & Editor (Backend `/admin/*`)
1. **Autentikasi (`/login`, `/logout`)**
   - Login berbasis session Laravel dengan proteksi middleware `auth` dan `role`.
2. **Dashboard (`/admin/dashboard`)**
   - Ringkasan jumlah data: Berita, Pengumuman, Startup Inkubator, Program Studi, Fasilitas, dan Pengguna (khusus admin).
3. **CRUD Konten & Modul Khusus**
   - **Berita (`/admin/news`):** Tambah, lihat, edit, hapus berita, upload gambar, toggle status publish, auto-generate `slug` unik.
   - **Pengumuman (`/admin/announcements`):** Tambah, lihat, edit, hapus pengumuman, toggle status publish, auto-generate `slug` unik.
   - **Inkubator Startup (`/admin/startups`):** Tambah, lihat, edit, hapus data startup & produk mahasiswa (nama startup, nama produk, tagline, kategori, tahap inkubasi, tim founder, angkatan, deskripsi, upload gambar/logo, website URL, email kontak, status unggulan/publish, `slug` unik).
   - **Program Studi (`/admin/study-programs`):** Khusus `admin`.
   - **Fasilitas (`/admin/facilities`):** Khusus `admin`.
   - **Manajemen Pengguna (`/admin/users`):** Khusus `admin` (role `editor` wajib menerima HTTP `403`).

---

## 5. Struktur Data (Minimal 4 Tabel Utama selain `users`)
1. `users`: `id`, `name`, `email` (unique), `password`, `role` (`admin` | `editor`), `remember_token`, `timestamps`.
2. `news`: `id`, `title`, `slug` (unique), `excerpt`, `content`, `image_path`, `is_published`, `published_at`, `user_id` (FK), `timestamps`.
3. `announcements`: `id`, `title`, `slug` (unique), `content`, `is_published`, `published_at`, `user_id` (FK), `timestamps`.
4. `study_programs`: `id`, `name`, `slug` (unique), `degree`, `accreditation`, `description`, `career_prospects`, `is_active`, `timestamps`.
5. `facilities`: `id`, `name`, `slug` (unique), `category`, `capacity`, `description`, `image_path`, `is_available`, `timestamps`.
6. `startups` (**Modul Khusus**): `id`, `name`, `slug` (unique), `product_name`, `tagline`, `category`, `stage` (`ideation` | `mvp` | `growth` | `graduated`), `founder_names`, `cohort_year`, `description`, `image_path`, `website_url`, `contact_email`, `is_featured`, `is_published`, `user_id` (FK), `timestamps`.

---

## 6. Kebutuhan Non-Fungsional & Kriteria Selesai (Definition of Done)
- **Validasi Server-Side:** Seluruh form CRUD divalidasi di controller / FormRequest Laravel.
- **Paginasi & Slug Unik:** Daftar konten publik & admin menggunakan paginasi (`paginate()`), dan detail konten publik menggunakan `slug` unik.
- **Media Storage:** Mendukung upload lokal saat pengembangan dan **Supabase Storage** (via S3-compatible / REST upload dengan Data API dinonaktifkan) saat online.
- **Testing:** Minimal **5 feature test** pada `php artisan test`, termasuk:
  1. Halaman publik beranda & inkubator dapat diakses (`200 OK`).
  2. Pengguna tidak terautentikasi dialihkan ke `/login` saat mengakses `/admin/dashboard`.
  3. `admin` dapat membuat/mengelola startup di modul khusus dan mengakses manajemen pengguna.
  4. `editor` dapat mengelola berita dan startup, namun **ditolak (`403`)** saat mengakses `/admin/users`.
  5. Validasi server-side menolak input tidak valid dan `slug` unik terjaga.
- **Deployment:** Aplikasi berjalan di **Supabase PostgreSQL** dan **Vercel** serta dapat diakses online tanpa error.
