<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NusaHost</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animasi.css') }}">
</head>
<body>

    <!-- 1. NAVBAR -->
    <header class="navbar">
        <div class="container navbar-isi">

            <a class="logo" href="#home">
                 <!-- Gambar logo -->
                <img
                    class="logo-gambar"
                    src="{{ asset('image/logo.png') }}"
                    alt=""
                    width="44"
                    height="44"
                >

                <!-- Nama website -->
                <span class="logo-nama">
                    Nusa<span>Host</span>
                </span>
            </a>

            <nav class="menu" aria-label="Menu utama">
                <a href="#home">Home</a>
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Layanan</a>
                <a href="#kontak">Kontak</a>
                <a href="#portofolio">Portofolio</a>
            </nav>

        </div>
    </header>

    <main>
        <!-- HERO / BAGIAN PEMBUKA -->
        <section class="hero" id="home">
            <canvas id="hero-network" aria-hidden="true"></canvas>
            <div class="container hero-layout">

                <!-- Tulisan di kiri -->
                <div class="hero-konten">
                    <p class="hero-label">
                        PARTNER DIGITAL BISNIS ANDA
                    </p>

                    <h1>
                        Wujudkan Transformasi Digital
                        untuk Bisnis Anda
                    </h1>

                    <p class="hero-deskripsi">
                        Kami membantu bisnis Anda tumbuh melalui
                        website dan aplikasi yang sesuai kebutuhan,
                        profesional, dan mudah digunakan.
                    </p>

                    <div class="hero-tombol">
                        <a class="tombol tombol-kuning" href="#kontak">
                            Konsultasi Gratis
                        </a>

                        <a class="tombol tombol-biru" href="#layanan">
                            Lihat Layanan
                        </a>
                    </div>

                    <div class="hero-keunggulan">
                        <span>Custom</span>
                        <span>Flexible</span>
                        <span>Support</span>
                    </div>
                </div>

                <!-- Preview di kanan -->
                <div class="hero-preview">
                    <div class="hero-browser">

                        <div class="hero-browser-bar">
                            <div class="hero-browser-titik" aria-hidden="true">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <span>Preview Project</span>
                        </div>

                        <!-- Ganti dengan screenshot website milikmu -->
                        <img
                            src="{{ asset('image/portofolio/00.jpg') }}"
                            alt="Preview project Studio Web"
                            width="600"
                            height="400"
                        >

                        <div class="hero-browser-footer">
                            <span class="hero-preview-status">
                                <span aria-hidden="true"></span>
                                Dirancang sesuai kebutuhan
                            </span>

                            <span aria-hidden="true">↗</span>
                        </div>

                    </div>

                    <p class="hero-preview-catatan">
                        Dari ide menjadi pengalaman digital.
                    </p>
                </div>

            </div>
        </section>

        <!-- 3. TENTANG KAMI -->
        <section class="tentang" id="tentang">
            <div class="container tentang-isi">

                <!-- Bagian kiri -->
                <div class="tentang-visual">
                    <span class="tentang-simbol" aria-hidden="true">&lt;/&gt;</span>

                    <h2>Ide Anda.<br>Solusi Digital Kami.</h2>

                    <p>Website • Aplikasi • Sistem Bisnis</p>
                </div>

                <!-- Bagian kanan -->
                <div class="tentang-teks">
                    <span class="tentang-label">Tentang Kami</span>

                    <h2>Dari Ide Menjadi Solusi Digital</h2>

                    <p>
                        NusaHost membantu bisnis menghadirkan website
                        dan aplikasi ERP yang sesuai kebutuhan.
                        Kami mengutamakan desain yang profesional
                        dan pengalaman yang mudah digunakan.
                    </p>

                    <p>
                        Mulai dari website profil perusahaan hingga
                        sistem operasional, setiap solusi dikembangkan
                        dengan memahami tujuan dan cara kerja bisnis Anda.
                    </p>

                    <a class="tombol tombol-biru" href="#layanan">
                        Jelajahi Layanan
                    </a>
                </div>

            </div>
        </section>

        <!-- 4. LAYANAN -->
        <section class="layanan" id="layanan">
            <div class="container">

                <!-- Judul bagian -->
                <div class="layanan-judul">
                    <h2>Solusi Digital Lengkap</h2>

                    <p>
                        Dari website promosi hingga aplikasi bisnis,
                        kami membantu mewujudkan solusi sesuai kebutuhan Anda.
                    </p>
                </div>

                <div class="layanan-grid">

                    <!-- KARTU 1: LANDING PAGE -->
                    <article class="layanan-kartu">
                        <div class="layanan-header">

                            <div class="layanan-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M12 3C8 6 6 10 7 16l-3 4 2 2 4-3h4l4 3 2-2-3-4c1-6-1-10-5-13Z"/>
                                    <circle cx="12" cy="11" r="2"/>
                                </svg>
                            </div>

                            <div class="layanan-nama">
                                <h3>Website Landing Page</h3>
                                <p>Modern Marketing Website</p>
                            </div>

                        </div>

                        <p class="layanan-deskripsi">
                            Website satu halaman untuk marketing,
                            promosi produk, atau campaign digital bisnis Anda.
                        </p>

                        <a class="tombol tombol-kuning" href="#kontak">
                            Konsultasi <span aria-hidden="true">➜</span>
                        </a>
                    </article>

                    <!-- KARTU 2: COMPANY PROFILE -->
                    <article class="layanan-kartu">
                        <div class="layanan-header">

                            <div class="layanan-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M4 21V3h11v18M15 10h5v11M2 21h20"/>
                                    <path d="M8 7h3M8 11h3M8 15h3"/>
                                </svg>
                            </div>

                            <div class="layanan-nama">
                                <h3>Website Company Profile</h3>
                                <p>Professional Business Website</p>
                            </div>

                        </div>

                        <p class="layanan-deskripsi">
                            Website profesional untuk menampilkan profil
                            perusahaan, layanan, produk, dan identitas bisnis Anda.
                        </p>

                        <a class="tombol tombol-kuning" href="#kontak">
                            Konsultasi <span aria-hidden="true">➜</span>
                        </a>
                    </article>

                    <!-- KARTU 3: WEBSITE SEKOLAH -->
                    <article class="layanan-kartu">
                        <div class="layanan-header">

                            <div class="layanan-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="m2 9 10-6 10 6-10 6L2 9Z"/>
                                    <path d="M6 12v6c4 3 8 3 12 0v-6M22 9v8"/>
                                </svg>
                            </div>

                            <div class="layanan-nama">
                                <h3>Website Sekolah</h3>
                                <p>Education Digital Platform</p>
                            </div>

                        </div>

                        <p class="layanan-deskripsi">
                            Website sekolah untuk informasi profil,
                            program pendidikan, fasilitas, dan penerimaan siswa baru.
                        </p>

                        <a class="tombol tombol-kuning" href="#kontak">
                            Konsultasi <span aria-hidden="true">➜</span>
                        </a>
                    </article>

                    <!-- KARTU 4: WEB APPLICATION -->
                    <article class="layanan-kartu">
                        <div class="layanan-header">

                            <div class="layanan-ikon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="m7 6-5 6 5 6m10-12 5 6-5 6M15 2 9 22"/>
                                </svg>
                            </div>

                            <div class="layanan-nama">
                                <h3>Web Application</h3>
                                <p>Custom Business System</p>
                            </div>

                        </div>

                        <p class="layanan-deskripsi">
                            Aplikasi web sesuai kebutuhan bisnis Anda,
                            seperti HRD, ERP, CRM, inventory, hingga sistem kasir.
                        </p>

                        <a class="tombol tombol-kuning" href="#kontak">
                            Konsultasi <span aria-hidden="true">➜</span>
                        </a>
                    </article>

                </div>
            </div>
        </section>

        <!-- PORTOFOLIO -->
        <section class="portofolio" id="portofolio">
            <div class="container">

                <div class="portofolio-judul">
                    <h2>Solusi Digital untuk Berbagai Kebutuhan</h2>

                    <p>
                        Contoh konsep website dan aplikasi untuk membantu
                        operasional bisnis, organisasi, dan pendidikan.
                    </p>
                </div>

                <div class="portofolio-grid">

                    <!-- PROYEK 1 -->
                    <article class="portofolio-kartu">

                        <div class="portofolio-gambar">
                            <img
                                src="{{ asset('image/portofolio/00.jpg') }}"
                                alt="Tampilan konsep aplikasi ERP"
                                loading="lazy"
                                width="600"
                                height="400"
                            >
                        </div>

                        <div class="portofolio-detail">
                            <p class="portofolio-kategori">
                                ERP Manufacturing System
                            </p>

                            <h3>Sistem Manajemen Bisnis</h3>

                            <p class="portofolio-deskripsi">
                                Konsep platform ERP untuk mengelola pelanggan,
                                produksi, inventori, keuangan, dan sumber daya
                                manusia dalam satu sistem.
                            </p>

                            <div class="portofolio-tag">
                                <span>ERP</span>
                                <span>Inventory</span>
                                <span>Finance</span>
                                <span>HRD</span>
                            </div>
                        </div>

                    </article>

                    <!-- PROYEK 2 -->
                    <article class="portofolio-kartu">

                        <div class="portofolio-gambar">
                            <img
                                src="{{ asset('images/portofolio/akademi.png') }}"
                                alt="Tampilan konsep aplikasi akademi sepak bola"
                                loading="lazy"
                                width="600"
                                height="400"
                            >
                        </div>

                        <div class="portofolio-detail">
                            <p class="portofolio-kategori">
                                Football Academy System
                            </p>

                            <h3>Sistem Akademi Sepak Bola</h3>

                            <p class="portofolio-deskripsi">
                                Konsep sistem manajemen akademi untuk mengelola
                                atlet, pelatih, pengurus klub, serta kompetisi
                                dan turnamen secara digital.
                            </p>

                            <div class="portofolio-tag">
                                <span>Sports</span>
                                <span>Academy</span>
                                <span>Athlete</span>
                                <span>Tournament</span>
                            </div>
                        </div>

                    </article>

                    <!-- PROYEK 3 -->
                    <!-- <article class="portofolio-kartu">

                        <div class="portofolio-gambar">
                            <img
                                src="{{ asset('images/portofolio/sekolah.png') }}"
                                alt="Tampilan konsep website sekolah"
                                loading="lazy"
                                width="600"
                                height="400"
                            >
                        </div>

                        <div class="portofolio-detail">
                            <p class="portofolio-kategori">
                                School Information System
                            </p>

                            <h3>Website Informasi Sekolah</h3>

                            <p class="portofolio-deskripsi">
                                Konsep website sekolah dengan informasi
                                akademik, kegiatan, dan absensi siswa
                                untuk mendukung komunikasi sekolah.
                            </p>

                            <div class="portofolio-tag">
                                <span>Education</span>
                                <span>Website</span>
                                <span>Attendance</span>
                                <span>School</span>
                            </div>
                        </div>

                    </article> -->

                </div>
            </div>
        </section>

        <!-- 5. KONTAK -->
        <section class="kontak" id="kontak">
            <div class="container kontak-isi">

                <!-- Penjelasan di kiri -->
                <div class="kontak-teks">
                    <span class="kontak-label">HUBUNGI KAMI</span>

                    <h2>Punya Ide?<br>Mari Wujudkan Bersama.</h2>

                    <p>
                        Ceritakan kebutuhan website atau aplikasi Anda.
                        Kami siap membantu menemukan solusi
                        yang sesuai dengan bisnis Anda.
                    </p>

                    <div class="kontak-info">
                        <h3>Email</h3>
                        <a
                            href="https://mail.google.com/mail/?view=cm&fs=1&to=dimsary00@gmail.com"
                            target="_blank"
                            rel="noopener noreferrer"
                        >
                            dimsary00@gmail.com
                        </a>

                        <h3>Lokasi</h3>
                        <p>Sidoarjo, Jawa Timur</p>
                    </div>
                </div>

                <!-- Form di kanan -->
                <form class="kontak-form" id="form-kontak">
                    <h3>Ceritakan Project Anda</h3>

                    <label for="nama">Nama lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama Anda"
                        autocomplete="name"
                        maxlength="100"
                        required
                    >

                    <label for="layanan-pilihan">Layanan yang dibutuhkan</label>
                    <select id="layanan-pilihan" name="layanan" required>
                        <option value="">Pilih layanan</option>
                        <option>Website Landing Page</option>
                        <option>Website Company Profile</option>
                        <option>Website Sekolah</option>
                        <option>Web Application</option>
                        <option>Ingin konsultasi terlebih dahulu</option>
                    </select>

                    <label for="pesan">Kebutuhan project</label>
                    <textarea
                        id="pesan"
                        name="pesan"
                        rows="5"
                        placeholder="Ceritakan website atau aplikasi yang ingin dibuat..."
                        maxlength="2000"
                        required
                    ></textarea>

                    <p class="kontak-catatan">
                        Isian akan dibuka di WhatsApp.
                        Anda bisa memeriksanya sebelum mengirim pesan.
                    </p>

                    <button class="tombol tombol-kuning" type="submit">
                        Lanjut ke WhatsApp
                    </button>

                    <p id="status-kontak" role="status" aria-live="polite"></p>
                </form>

            </div>
        </section>

    </main>

    <!-- 6. FOOTER -->
<footer class="footer">
    <div class="container footer-isi">
        <a class="logo" href="#home">
            <img
                class="logo-gambar"
                src="{{ asset('image/logo.png') }}"
                alt=""
                width="44"
                height="44"
            >

            <span class="logo-nama">
                Nusa<span>Host</span>
            </span>
        </a>

        <p>
            &copy; {{ date('Y') }} NusaHost
            Semua hak dilindungi.
        </p>

        <a class="footer-atas" href="#home">
            Kembali ke atas ↑
        </a>
    </div>
</footer>

<!-- TOMBOL WHATSAPP MENGAMBANG -->
<!-- Nomor tujuan diambil dari script.js -->
<a
    class="whatsapp-mengambang"
    id="whatsapp-mengambang"
    href="#kontak"
    aria-label="Konsultasi melalui WhatsApp"
    hidden
>
    <svg viewBox="0 0 24 24" aria-hidden="true">
        <path
            d="M20.5 11.5a8.5 8.5 0 0 1-12.6 7.4L3 20l1.1-4.9A8.5 8.5 0 1 1 20.5 11.5Z"
        />
        <path
            d="M8.2 7.5c-.6 0-1.2.7-1.2 1.5 0 2.8 3.2 6 6 6 .8 0 1.5-.6 1.5-1.2l-2-1-1 1c-1.2-.5-2.3-1.6-2.8-2.8l1-1-1-2Z"
        />
    </svg>

    <span>Chat WhatsApp</span>
</a>

<!-- POPUP UNTUK MEMPERBESAR GAMBAR PORTOFOLIO -->
<dialog
    class="preview-dialog"
    id="preview-dialog"
    aria-labelledby="preview-judul"
>
    <div class="preview-toolbar">
        <h2 id="preview-judul">Preview Project</h2>

        <button
            class="preview-tutup"
            id="preview-tutup"
            type="button"
            aria-label="Tutup preview"
        >
            ×
        </button>
    </div>

    <img id="preview-gambar" alt="">
</dialog>

<script src="{{ asset('js/script.js') }}" defer></script>
<script src="{{ asset('js/animasi.js') }}" defer></script>

</body>
</html>