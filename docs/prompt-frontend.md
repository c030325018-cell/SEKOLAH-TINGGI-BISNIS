# Prompt Frontend — Portal Sekolah Tinggi Bisnis Nusantara (STBN)

Berdasarkan `docs/PRD.md` dan `design/DESIGN.md`, bangun seluruh tampilan frontend publik menggunakan **Laravel Blade**, **Tailwind CSS**, dan **Alpine.js** dengan dukungan penuh responsivitas pada lebar **360 px (mobile)** dan **1366 px (desktop)**:

1. **Layout Utama (`layouts/app.blade.php`):**
   - Navbar sticky dengan logo STBN, menu Beranda, Profil, Program Studi, Inkubator Bisnis, Berita, Pengumuman, Fasilitas, serta tombol Login Admin/Dashboard.
   - Mobile menu toggle menggunakan Alpine.js (`x-data="{ open: false }"`).
   - Footer informatif dengan alamat, kontak, tautan cepat, dan hak cipta.
2. **Beranda (`home.blade.php`):**
   - Hero section dengan CTA ke `/inkubator` dan `/program-studi`.
   - Sambutan Ketua Sekolah Tinggi Bisnis Nusantara.
   - Visi & Misi ringkas.
   - Grid Program Studi unggulan.
   - Section Unggulan **Inkubator Bisnis Mahasiswa & Produk (`startups`)** menampilkan startup featured dengan badge tahap (`Ideation`, `MVP`, `Growth`, `Graduated`).
   - Berita & Pengumuman terbaru.
   - Ringkasan Fasilitas Kampus.
3. **Halaman Khusus & Daftar Berpaginasi:**
   - `/inkubator` & `/inkubator/{slug}`: Katalog startup mahasiswa dengan filter tahap, filter kategori, pencarian, paginasi, dan halaman detail lengkap (produk, tim founder, angkatan, website, email).
   - `/berita` & `/berita/{slug}`: Daftar berita berpaginasi + pencarian + detail artikel.
   - `/pengumuman` & `/pengumuman/{slug}`: Daftar pengumuman berpaginasi + detail.
   - `/profil`, `/program-studi`, `/fasilitas`.
