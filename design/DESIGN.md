# Design System — Portal Sekolah Tinggi Bisnis Nusantara (STBN)

## 1. Palet Warna
- **Primary Navy:** `#0F172A` (Slate 900) & `#1E3A8A` (Blue 900)
- **Accent Gold / Amber:** `#D97706` (Amber 600) & `#F59E0B` (Amber 500)
- **Background:** `#F8FAFC` (Slate 50) & `#FFFFFF` (White)
- **Text Primary:** `#0F172A`
- **Text Secondary:** `#475569` (Slate 600)
- **Border:** `#E2E8F0` (Slate 200)

## 2. Tipografi
- **Heading & Body:** `Plus Jakarta Sans` / `Inter`, sans-serif
- **Scale:**
  - H1 Hero: `text-3xl md:text-5xl font-extrabold tracking-tight`
  - H2 Section: `text-2xl md:text-3xl font-bold`
  - Card Title: `text-lg font-bold`
  - Body: `text-sm md:text-base leading-relaxed`

## 3. Komponen Utama
- **Navbar Responsif:** Sticky top bar dengan logo STBN, link navigasi desktop (`1366 px`), dan menu drawer Alpine.js untuk mobile (`360 px`).
- **Kartu Inkubator Startup (`startups`):** Thumbnail/logo produk, badge tahap (`Ideation`, `MVP`, `Growth`, `Graduated`), kategori, nama startup, nama produk, tim founder, dan tombol detail (`/inkubator/{slug}`).
- **Kartu Berita & Pengumuman:** Thumbnail (berita), tanggal terbit, ringkasan, dan link detail (`/berita/{slug}`, `/pengumuman/{slug}`).
- **Admin Layout:** Sidebar navigasi (Dashboard, Berita, Pengumuman, Inkubator Startup, Program Studi, Fasilitas, Manajemen Pengguna khusus admin) + area konten dengan tabel responsif dan form validasi server-side.
