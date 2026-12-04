<?php

// DATA WEBSITE — nama, kontak, hero, layanan, dan portofolio.
// Tampilan dan layout tetap diedit pada Blade dan CSS.

// EDIT DI SINI: nama, kontak, layanan, dan contoh portofolio.
return [

    // 01. IDENTITAS DAN KONTAK
    'name' => 'NusaHost',
    'tagline' => 'Digital ideas Real impact.',
    'email' => 'dimsary00@gmail.com',
    'location' => 'Sidoarjo, Indonesia',
    // Isi nomor milikmu: format 628..., tanpa +, spasi, atau tanda hubung.
    'whatsapp' => '+6287750833023',

    // 02. JUDUL DAN DESKRIPSI HERO
    'hero_title' => 'Ide besarmu',
    'hero_accent' => 'jadi nyata.',
    'hero_description' => 'Website yang memikat. Sistem yang memudahkan. Kami membantu bisnis Anda melangkah lebih jauh dengan solusi digital yang tepat.',

    // 03. DAFTAR LAYANAN — dipakai beranda dan detail layanan
    'services' => [
        'landing-page' => [
            'number' => '01',
            'icon' => '↗',
            'name' => 'Landing Page',
            'label' => 'MAKE A FIRST IMPRESSION',
            'description' => 'Ubah pengunjung menjadi peluang dengan halaman promosi yang fokus, cepat, dan menarik.',
            'features' => [
                'Desain responsif untuk desktop dan ponsel',
                'Bagian produk, manfaat, dan ajakan bertindak',
                'Integrasi tombol WhatsApp',
                'Struktur judul dan metadata dasar SEO',
                'Panduan mengubah konten'
            ],
            'audience' => 'Pemilik usaha, peluncuran produk, dan campaign pemasaran.'
        ],
        'company-profile' => [
            'number' => '02',
            'icon' => '🚀',
            'name' => 'Company Profile',
            'label' => 'BUILD YOUR CREDIBILITY',
            'description' => 'Perkenalkan cerita, layanan, dan keunggulan perusahaan dalam website yang profesional.',
            'features' => [
                'Halaman profil dan layanan perusahaan',
                'Galeri proyek atau portofolio',
                'Informasi kontak yang mudah ditemukan',
                'Desain sesuai identitas merek',
                'Tampilan responsif'
            ],
            'audience' => 'Perusahaan, konsultan, agensi, dan penyedia jasa.'
        ],
        'website-sekolah' => [
            'number' => '03',
            'icon' => '◇',
            'name' => 'Website Sekolah',
            'label' => 'CONNECT YOUR COMMUNITY',
            'description' => 'Satu tempat untuk profil, kegiatan, dan informasi penerimaan siswa baru.',
            'features' => [
                'Profil, visi, dan misi sekolah',
                'Informasi program dan fasilitas',
                'Galeri kegiatan sekolah',
                'Informasi PPDB dan konsultasi WhatsApp',
                'Layout yang mudah dibaca orang tua'
            ],
            'audience' => 'TK, SD, SMP, SMA, lembaga kursus, dan institusi pendidikan.'
        ],
        'web-application' => [
            'number' => '04',
            'icon' => '⌘',
            'name' => 'Web Application',
            'label' => 'SIMPLIFY YOUR OPERATIONS',
            'description' => 'Bangun sistem sesuai alur kerja bisnis, dari inventori sampai pengelolaan pelanggan.',
            'features' => [
                'Analisis kebutuhan dan alur kerja',
                'Dashboard sesuai peran pengguna',
                'Pengelolaan data dan laporan',
                'Validasi serta kontrol akses sesuai lingkup',
                'Dokumentasi penggunaan sistem'
            ],
            'audience' => 'Bisnis dengan proses operasional yang membutuhkan sistem khusus.'
        ],
    ],
    // Ini contoh konsep, BUKAN klaim proyek klien. Ganti dengan proyek asli.

    // 04. CONTOH PORTOFOLIO — ganti dengan proyek milikmu
    'projects' => [
        [
            'name' => 'Operasi lebih teratur.',
            'category' => 'WEB APPLICATION',
            'type' => 'dashboard',
            'description' => 'Konsep dashboard inventori untuk memantau stok dan aktivitas bisnis.',
            'tags' => [
                'Inventory',
                'Dashboard'
            ]
        ],
        [
            'name' => 'Cerita brand yang kuat.',
            'category' => 'COMPANY PROFILE',
            'type' => 'brand',
            'description' => 'Konsep website brand lokal dengan presentasi produk yang bersih.',
            'tags' => [
                'Branding',
                'Website'
            ]
        ],
        [
            'name' => 'Sekolah lebih terhubung.',
            'category' => 'EDUCATION',
            'type' => 'school',
            'description' => 'Konsep website sekolah untuk profil, program, dan informasi PPDB.',
            'tags' => [
                'School',
                'PPDB'
            ]
        ],
    ],
];
