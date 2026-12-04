// ==============================
// 1. NOMOR WHATSAPP TUJUAN
// ==============================

// Isi nomor milikmu dengan format 628...
// Tanpa tanda +, spasi, atau tanda hubung.
const nomorWhatsApp = "6287750833023";


// ==============================
// 2. FORM KONSULTASI
// ==============================

const formKontak = document.getElementById("form-kontak");
const statusKontak = document.getElementById("status-kontak");

if (formKontak) {
    formKontak.addEventListener("submit", function (event) {
        // Mencegah halaman reload ketika form dikirim.
        event.preventDefault();

        // Pastikan nomor tujuan sudah diisi dengan benar.
        if (!/^628\d{6,12}$/.test(nomorWhatsApp)) {
            statusKontak.textContent =
                "WhatsApp belum tersedia. Silakan hubungi melalui email.";

            return;
        }

        // Mengambil tulisan dari form.
        const nama = document.getElementById("nama").value.trim();

        const layanan =
            document.getElementById("layanan-pilihan").value;

        const pesan = document.getElementById("pesan").value.trim();

        if (!nama || !pesan) {
            statusKontak.textContent =
                "Silakan isi nama dan kebutuhan project Anda.";

            return;
        }

        // Menyusun pesan WhatsApp.
        const teksPesan = [
            "Halo, saya ingin konsultasi project.",
            "",
            "Nama: " + nama,
            "Layanan: " + layanan,
            "",
            "Kebutuhan:",
            pesan
        ].join("\n");

        // Membuka WhatsApp dengan pesan yang sudah terisi.
        const alamatWhatsApp =
            "https://wa.me/" +
            nomorWhatsApp +
            "?text=" +
            encodeURIComponent(teksPesan);

        window.location.href = alamatWhatsApp;
    });
}

// ==============================
// 3. NAVBAR SAAT SCROLL
// ==============================

const navbar = document.querySelector(".navbar");

if (navbar) {
    function perbaruiNavbar() {
        navbar.classList.toggle(
            "navbar-scroll",
            window.scrollY > 20
        );
    }

    function ukurNavbar() {
        document.documentElement.style.setProperty(
            "--tinggi-navbar",
            navbar.offsetHeight + "px"
        );
    }

    perbaruiNavbar();
    ukurNavbar();

    window.addEventListener("scroll", perbaruiNavbar, {
        passive: true
    });

    window.addEventListener("resize", ukurNavbar);

    if ("ResizeObserver" in window) {
        const pengamatNavbar = new ResizeObserver(ukurNavbar);
        pengamatNavbar.observe(navbar);
    }
}


// ==============================
// 4. ANIMASI MUNCUL SAAT SCROLL
// ==============================

const preferensiGerakan = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
);

// Bagian Tentang Kami tidak dimasukkan.
const elemenAnimasi = document.querySelectorAll(
    ".layanan-judul, " +
    ".layanan-grid, " +
    ".portofolio-judul, " +
    ".portofolio-grid, " +
    ".kontak-teks, " +
    ".kontak-form"
);

if (
    !preferensiGerakan.matches &&
    "IntersectionObserver" in window
) {
    const pengamatScroll = new IntersectionObserver(
        function (daftarElemen) {
            daftarElemen.forEach(function (item) {
                if (item.isIntersecting) {
                    item.target.classList.add("sudah-terlihat");
                    pengamatScroll.unobserve(item.target);
                }
            });
        },
        {
            threshold: 0,
            rootMargin: "0px 0px -30px 0px"
        }
    );

    elemenAnimasi.forEach(function (elemen) {
        const posisi = elemen.getBoundingClientRect();

        // Jangan sembunyikan bagian yang sudah terlihat.
        // Termasuk ketika halaman dibuka melalui #kontak.
        if (posisi.top < window.innerHeight) {
            return;
        }

        elemen.classList.add("muncul-scroll");
        pengamatScroll.observe(elemen);
    });

    // Tetap tampilkan konten jika pengunjung langsung
    // memindahkan fokus ke dalamnya dengan keyboard.
    document.addEventListener("focusin", function (event) {
        const bagian = event.target.closest(".muncul-scroll");

        if (bagian) {
            bagian.classList.add("sudah-terlihat");
            pengamatScroll.unobserve(bagian);
        }
    });

    preferensiGerakan.addEventListener("change", function (event) {
        if (event.matches) {
            elemenAnimasi.forEach(function (elemen) {
                elemen.classList.add("sudah-terlihat");
            });

            pengamatScroll.disconnect();
        }
    });
}


// ==============================
// 5. PERBESAR GAMBAR PORTOFOLIO
// ==============================

const dialogPreview = document.getElementById("preview-dialog");
const gambarPreview = document.getElementById("preview-gambar");
const judulPreview = document.getElementById("preview-judul");
const tombolTutupPreview = document.getElementById("preview-tutup");

if (
    dialogPreview &&
    gambarPreview &&
    judulPreview &&
    tombolTutupPreview &&
    typeof dialogPreview.showModal === "function"
) {
    let tombolPembukaPreview = null;

    document.querySelectorAll(".portofolio-gambar img")
        .forEach(function (gambar) {
            // Jangan membuat tombol di dalam tautan/tombol lain.
            if (gambar.closest("a, button")) {
                return;
            }

            const kartu = gambar.closest(".portofolio-kartu");
            const judulKartu = kartu?.querySelector("h3");

            const namaProject =
                judulKartu?.textContent.trim() || "Project";

            // Membungkus gambar dengan tombol agar bisa
            // digunakan melalui mouse maupun keyboard.
            const tombol = document.createElement("button");

            tombol.type = "button";
            tombol.className = "portofolio-preview-tombol";
            tombol.setAttribute(
                "aria-label",
                "Perbesar gambar " + namaProject
            );
            tombol.setAttribute("aria-haspopup", "dialog");

            gambar.before(tombol);
            tombol.append(gambar);

            tombol.addEventListener("click", function () {
                tombolPembukaPreview = tombol;

                gambarPreview.src = gambar.currentSrc || gambar.src;
                gambarPreview.alt = gambar.alt || namaProject;
                judulPreview.textContent = namaProject;

                dialogPreview.showModal();
                document.body.classList.add("preview-terbuka");
                tombolTutupPreview.focus();
            });
        });

    tombolTutupPreview.addEventListener("click", function () {
        dialogPreview.close();
    });

    // Klik area gelap di luar popup untuk menutup.
    dialogPreview.addEventListener("click", function (event) {
        if (event.target !== dialogPreview) {
            return;
        }

        const batas = dialogPreview.getBoundingClientRect();

        const klikDiLuar =
            event.clientX < batas.left ||
            event.clientX > batas.right ||
            event.clientY < batas.top ||
            event.clientY > batas.bottom;

        if (klikDiLuar) {
            dialogPreview.close();
        }
    });

    // Escape juga menutup dialog secara bawaan.
    dialogPreview.addEventListener("close", function () {
        document.body.classList.remove("preview-terbuka");

        if (tombolPembukaPreview) {
            tombolPembukaPreview.focus({
                preventScroll: true
            });
        }
    });
}


// ==============================
// 6. WHATSAPP MENGAMBANG
// ==============================

const tombolWhatsAppMengambang = document.getElementById(
    "whatsapp-mengambang"
);

// Memakai variabel nomorWhatsApp dari kode form sebelumnya.
// Tidak perlu menulis nomor kedua kali.
if (
    tombolWhatsAppMengambang &&
    typeof nomorWhatsApp !== "undefined" &&
    /^628\d{6,12}$/.test(nomorWhatsApp)
) {
    const pesanAwal = encodeURIComponent(
        "Halo, saya ingin konsultasi tentang website atau aplikasi."
    );

    tombolWhatsAppMengambang.href =
        "https://wa.me/" +
        nomorWhatsApp +
        "?text=" +
        pesanAwal;

    tombolWhatsAppMengambang.target = "_blank";
    tombolWhatsAppMengambang.rel = "noopener noreferrer";
    tombolWhatsAppMengambang.hidden = false;
}