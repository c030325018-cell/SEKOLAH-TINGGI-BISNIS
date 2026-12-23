# Prompt Backend — Portal Sekolah Tinggi Bisnis Nusantara (STBN)

Berdasarkan `docs/PRD.md`, bangun backend **Laravel 13** dengan fitur berikut:

1. **Database & Migrations (Minimal 4 tabel utama selain `users`):**
   - `users` (dengan kolom `role`: `admin` | `editor`).
   - `news` (`slug` unik, `is_published`, `published_at`, `image_path`, `user_id`).
   - `announcements` (`slug` unik, `is_published`, `published_at`, `user_id`).
   - `study_programs` (`slug` unik, `degree`, `accreditation`, `description`, `career_prospects`, `is_active`).
   - `facilities` (`slug` unik, `category`, `capacity`, `description`, `image_path`, `is_available`).
   - `startups` (**Modul Khusus**: `slug` unik, `name`, `product_name`, `tagline`, `category`, `stage`, `founder_names`, `cohort_year`, `description`, `image_path`, `website_url`, `contact_email`, `is_featured`, `is_published`, `user_id`).
2. **Autentikasi & Otorisasi Role:**
   - Login/logout berbasis session Laravel.
   - Middleware `role:admin` dan `role:admin,editor`.
   - Role `admin` mengakses semua modul termasuk `/admin/users`.
   - Role `editor` hanya mengakses `/admin/dashboard`, `/admin/news`, `/admin/announcements`, dan `/admin/startups`, serta **wajib ditolak (`403`)** saat mengakses `/admin/users*`, `/admin/study-programs*`, dan `/admin/facilities*`.
3. **CRUD Admin, Validasi, Paginasi, & Storage:**
   - Validasi server-side pada seluruh endpoint `store` dan `update`.
   - Paginasi (`paginate()`) di halaman daftar publik dan admin.
   - Helper `MediaStorageService` untuk menyimpan unggahan gambar ke disk `public` (lokal) atau **Supabase Storage** (produksi).
4. **Pengujian (`php artisan test`):**
   - Minimal 5 feature test yang menguji halaman publik, proteksi login admin, otorisasi `editor` ditolak `403` pada `/admin/users`, CRUD modul khusus `startups`, dan validasi/slug unik.
