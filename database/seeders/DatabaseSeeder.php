<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Startup;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@stbn.ac.id'],
            [
                'name' => 'Administrator STBN',
                'password' => Hash::make('AdminStbn2026!'),
                'role' => 'admin',
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@stbn.ac.id'],
            [
                'name' => 'Editor Konten STBN',
                'password' => Hash::make('EditorStbn2026!'),
                'role' => 'editor',
            ]
        );

        $programs = [
            [
                'name' => 'Manajemen Bisnis',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Mempersiapkan calon pemimpin bisnis yang adaptif terhadap transformasi digital, manajemen strategis, dan tata kelola perusahaan modern.',
                'career_prospects' => 'Business Analyst, Operations Manager, Management Consultant, Corporate Strategist.',
            ],
            [
                'name' => 'Akuntansi Bisnis',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Mengintegrasikan standar akuntansi keuangan, audit digital, perpajakan, dan analitik keuangan untuk pengambilan keputusan bisnis.',
                'career_prospects' => 'Akuntan Publik, Financial Controller, Auditor Internal, Tax Specialist.',
            ],
            [
                'name' => 'Kewirausahaan Digital',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Program studi berbasis praktik bisnis yang terhubung langsung dengan Inkubator Bisnis Mahasiswa STBN untuk membangun startup dari nol hingga siap pasar.',
                'career_prospects' => 'Startup Founder, Product Manager, Venture Builder, E-Commerce Lead.',
            ],
            [
                'name' => 'Bisnis Digital',
                'degree' => 'D3',
                'accreditation' => 'Baik Sekali',
                'description' => 'Pendidikan vokasi terapan yang berfokus pada pemasaran digital, pengelolaan UMKM berbasis teknologi, dan sistem operasional bisnis.',
                'career_prospects' => 'Digital Marketing Specialist, UMKM Consultant, Marketplace Manager.',
            ],
        ];

        foreach ($programs as $item) {
            StudyProgram::updateOrCreate(
                ['slug' => StudyProgram::generateUniqueSlug($item['name'])],
                [
                    ...$item,
                    'is_active' => true,
                ]
            );
        }

        $facilities = [
            [
                'name' => 'STBN Business Incubator & Co-Working Space',
                'category' => 'Inkubator Bisnis',
                'capacity' => 80,
                'description' => 'Ruang kerja kolaboratif 24/7 bagi tim startup mahasiswa lengkap dengan ruang diskusi mentor, koneksi fiber, dan studio prototyping produk.',
            ],
            [
                'name' => 'Pitching Arena & Auditorium Bisnis',
                'category' => 'Akademik & Event',
                'capacity' => 220,
                'description' => 'Auditorium modern untuk Demo Day inkubator, kuliah tamu praktisi industri, dan seminar nasional kewirausahaan.',
            ],
            [
                'name' => 'Laboratorium Pasar Modal & Simulasi Bisnis',
                'category' => 'Laboratorium',
                'capacity' => 45,
                'description' => 'Dilengkapi terminal data bursa efek real-time dan perangkat lunak simulasi ERP untuk praktik analisis investasi dan keuangan.',
            ],
            [
                'name' => 'Perpustakaan & Pusat Riset UMKM',
                'category' => 'Perpustakaan',
                'capacity' => 120,
                'description' => 'Menyediakan ribuan literatur bisnis, jurnal internasional, serta ruang konsultasi riset bisnis dan pendampingan UMKM.',
            ],
        ];

        foreach ($facilities as $item) {
            Facility::updateOrCreate(
                ['slug' => Facility::generateUniqueSlug($item['name'])],
                [
                    ...$item,
                    'is_available' => true,
                ]
            );
        }

        $newsItems = [
            [
                'title' => 'Demo Day Inkubator Bisnis STBN 2026 Lahirkan 12 Startup Mahasiswa Siap Pendanaan',
                'excerpt' => 'Sebanyak 12 tim mahasiswa mempresentasikan produk bisnis unggulan di hadapan investor dan mitra industri nasional.',
                'content' => "Sekolah Tinggi Bisnis Nusantara (STBN) sukses menggelar Demo Day Inkubator Bisnis Mahasiswa Tahun 2026 di Pitching Arena STBN.\n\nAcara ini mempertemukan 12 tim startup binaan mahasiswa dari berbagai program studi dengan para angel investor, venture capital, serta pimpinan perusahaan mitra. Produk yang ditampilkan meliputi platform rantai pasok UMKM, SaaS pembukuan koperasi, hingga produk pangan berkelanjutan.\n\nKetua STBN menyampaikan bahwa inkubator bisnis merupakan tulang punggung pembelajaran berbasis praktik agar lulusan tidak hanya siap kerja, tetapi juga mampu menciptakan lapangan kerja baru.",
            ],
            [
                'title' => 'STBN Jalin Kemitraan Strategis dengan Asosiasi E-Commerce & UMKM Nasional',
                'excerpt' => 'Kolaborasi mencakup program magang terstruktur, mentoring produk, dan akses pasar bagi tenant inkubator.',
                'content' => "Dalam upaya memperkuat ekosistem kewirausahaan kampus, STBN menandatangani nota kesepahaman dengan Asosiasi E-Commerce dan UMKM Nasional.\n\nMelalui kerja sama ini, mahasiswa dan produk inkubator STBN akan mendapatkan akses kurasi produk, pelatihan digital marketing langsung dari praktisi, serta peluang ekspansi ke pasar regional.",
            ],
            [
                'title' => 'Mahasiswa Kewirausahaan Digital Raih Juara 1 Kompetisi Business Plan Nasional',
                'excerpt' => 'Tim KasirNusa dari Inkubator Bisnis STBN berhasil mengungguli 140 tim perguruan tinggi se-Indonesia.',
                'content' => "Tim mahasiswa STBN yang tergabung dalam produk KasirNusa meraih juara pertama pada ajang Kompetisi Business Plan Nasional 2026.\n\nInovasi manajemen inventori berbasis AI ringan untuk warung dan UMKM dinilai juri sangat aplikatif, terukur, dan telah memiliki pengguna aktif di kota sekitar kampus.",
            ],
            [
                'title' => 'Kuliah Umum: Membangun Bisnis Berkelanjutan di Era Ekonomi Hijau',
                'excerpt' => 'Praktisi industri dan alumni sukses berbagi strategi membangun model bisnis ESG yang menguntungkan.',
                'content' => "STBN menyelenggarakan kuliah umum bertema Ekonomi Hijau dan Bisnis Berkelanjutan yang diikuti lebih dari 300 mahasiswa.\n\nPembicara menekankan pentingnya efisiensi rantai pasok, transparansi laporan keuangan, dan inovasi produk ramah lingkungan sebagai keunggulan kompetitif generasi baru.",
            ],
            [
                'title' => 'Penerimaan Tenant Batch 7 Inkubator Bisnis Mahasiswa STBN Resmi Dibuka',
                'excerpt' => 'Mahasiswa aktif seluruh program studi dapat mendaftarkan ide bisnis maupun produk rintisannya.',
                'content' => "Unit Inkubator Bisnis STBN membuka pendaftaran tenant Batch 7. Mahasiswa yang terpilih akan memperoleh ruang kerja di Co-Working Space, dana hibah prototipe, serta pendampingan intensif selama dua semester.",
            ],
        ];

        foreach ($newsItems as $index => $item) {
            News::updateOrCreate(
                ['slug' => News::generateUniqueSlug($item['title'])],
                [
                    ...$item,
                    'is_published' => true,
                    'published_at' => now()->subDays($index * 2),
                    'user_id' => $admin->id,
                ]
            );
        }

        $announcements = [
            [
                'title' => 'Jadwal Pendaftaran & Seleksi Tenant Inkubator Bisnis Batch 7',
                'content' => "Diberitahukan kepada seluruh mahasiswa STBN bahwa pendaftaran Inkubator Bisnis Mahasiswa Batch 7 dibuka mulai tanggal 2 Januari hingga 20 Januari 2027. Berkas pitch deck dapat dikirimkan melalui portal kemahasiswaan atau diserahkan langsung ke ruang Co-Working Space Inkubator.",
            ],
            [
                'title' => 'Pengumuman Kalender Akademik Semester Genap 2026/2027',
                'content' => "Perkuliahan Semester Genap Tahun Akademik 2026/2027 akan dimulai pada 1 Februari 2027. Pengisian KRS online dilaksanakan pada 18–25 Januari 2027 melalui sistem akademik terpadu.",
            ],
            [
                'title' => 'Pembukaan Program Beasiswa Wirausaha Muda Berprestasi 2027',
                'content' => "STBN menyediakan potongan biaya kuliah hingga 50% bagi mahasiswa yang memiliki produk bisnis aktif di bawah binaan Inkubator Bisnis STBN dan memenuhi syarat akademik.",
            ],
            [
                'title' => 'Sertifikasi Profesi Manajemen & Akuntansi Bisnis Gelombang I',
                'content' => "Pendaftaran uji kompetensi sertifikasi profesi bersama LSP mitra dibuka bagi mahasiswa semester akhir. Informasi jadwal pembekalan dapat dilihat di papan pengumuman prodi masing-masing.",
            ],
        ];

        foreach ($announcements as $index => $item) {
            Announcement::updateOrCreate(
                ['slug' => Announcement::generateUniqueSlug($item['title'])],
                [
                    ...$item,
                    'is_published' => true,
                    'published_at' => now()->subDays($index * 3),
                    'user_id' => $editor->id,
                ]
            );
        }

        $startups = [
            [
                'name' => 'KasirNusa',
                'product_name' => 'KasirNusa POS & Inventory',
                'tagline' => 'Aplikasi kasir dan stok cerdas untuk UMKM kuliner dan ritel.',
                'category' => 'SaaS & FinTech',
                'stage' => 'growth',
                'founder_names' => 'Moch Ridho Mughni Karim, Rina Wulandari, Bagus Pratama',
                'cohort_year' => '2025',
                'description' => 'KasirNusa membantu pelaku UMKM mencatat transaksi harian, memantau stok bahan baku secara real-time, dan menyusun laporan laba rugi otomatis yang siap diajukan untuk pembiayaan mikro.',
                'website_url' => 'https://kasirnusa.example.com',
                'contact_email' => 'hello@kasirnusa.id',
                'is_featured' => true,
            ],
            [
                'name' => 'KopiLokal Hub',
                'product_name' => 'Biji Kopi & Subscription Roastery',
                'tagline' => 'Menghubungkan petani kopi daerah langsung ke kedai kopi perkotaan.',
                'category' => 'Agribisnis & F&B',
                'stage' => 'graduated',
                'founder_names' => 'Dimas Saputra, Nadia Putri',
                'cohort_year' => '2024',
                'description' => 'KopiLokal Hub mengelola kurasi, roasting terstandar, dan pengiriman rutin biji kopi Nusantara dengan sistem kontrak adil bagi petani mitra.',
                'website_url' => 'https://kopilokal.example.com',
                'contact_email' => 'mitra@kopilokal.id',
                'is_featured' => true,
            ],
            [
                'name' => 'LaporCepat UMKM',
                'product_name' => 'Platform Pembukuan Pajak Mikro',
                'tagline' => 'Otomasi laporan keuangan dan kepatuhan pajak PPh Final UMKM.',
                'category' => 'SaaS & FinTech',
                'stage' => 'mvp',
                'founder_names' => 'Siti Aminah, Rizky Ramadhan',
                'cohort_year' => '2026',
                'description' => 'Dikembangkan oleh mahasiswa Akuntansi Bisnis STBN, LaporCepat menyederhanakan pencatatan arus kas dan perhitungan pajak bulanan bagi pemilik usaha kecil.',
                'website_url' => 'https://laporcepat.example.com',
                'contact_email' => 'tim@laporcepat.id',
                'is_featured' => true,
            ],
            [
                'name' => 'EcoPack Nusantara',
                'product_name' => 'Kemasan Ramah Lingkungan Berbasis Serat Alam',
                'tagline' => 'Solusi kemasan biodegradable pengganti plastik sekali pakai.',
                'category' => 'Produk Berkelanjutan',
                'stage' => 'mvp',
                'founder_names' => 'Aulia Rahman, Farhan Hakim',
                'cohort_year' => '2026',
                'description' => 'EcoPack memproduksi kotak makanan dan kantong kemasan dari limbah pertanian lokal yang tahan panas dan mudah terurai secara alami.',
                'website_url' => 'https://ecopack.example.com',
                'contact_email' => 'sales@ecopack.id',
                'is_featured' => true,
            ],
            [
                'name' => 'NiagaDesa',
                'product_name' => 'Marketplace Produk Kerajinan & Pangan Desa',
                'tagline' => 'Etalase digital produk unggulan BUMDes ke pasar nasional.',
                'category' => 'E-Commerce',
                'stage' => 'ideation',
                'founder_names' => 'Hendra Wijaya, Maya Lestari',
                'cohort_year' => '2026',
                'description' => 'NiagaDesa mendampingi pengemasan, foto katalog, dan integrasi logistik agar produk kerajinan dan olahan pangan desa dapat dipasarkan secara luas.',
                'website_url' => null,
                'contact_email' => 'niagadesa@stbn.ac.id',
                'is_featured' => false,
            ],
            [
                'name' => 'BrandCraft Studio',
                'product_name' => 'Layanan Digital Branding & Performance Ads',
                'tagline' => 'Agensi kreatif mahasiswa untuk akselerasi merek lokal.',
                'category' => 'Jasa Kreatif & Digital',
                'stage' => 'growth',
                'founder_names' => 'Kevin Pratama, Tasya Amelia',
                'cohort_year' => '2025',
                'description' => 'BrandCraft Studio membantu bisnis rintisan membangun identitas merek, desain kemasan, serta kampanye iklan digital berbasis data konversi.',
                'website_url' => 'https://brandcraft.example.com',
                'contact_email' => 'studio@brandcraft.id',
                'is_featured' => false,
            ],
        ];

        foreach ($startups as $item) {
            Startup::updateOrCreate(
                ['slug' => Startup::generateUniqueSlug($item['name'])],
                [
                    ...$item,
                    'is_published' => true,
                    'user_id' => $admin->id,
                ]
            );
        }
    }
}
