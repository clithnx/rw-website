// ==============================
// 7. ANIMASI JARINGAN DIGITAL HERO
// ==============================

(function () {
    const hero = document.querySelector(".hero");
    const canvas = document.getElementById("hero-network");

    if (!hero || !canvas) {
        return;
    }

    const ctx = canvas.getContext("2d");

    if (!ctx) {
        return;
    }

    const reducedMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    );

    // PENGATURAN ANIMASI
    const jarakGaris = 145;
    const jarakKursor = 180;
    const kecepatan = 12; // Piksel per detik

    let lebar = 0;
    let tinggi = 0;
    let titik = [];
    let frameId = null;
    let waktuSebelumnya = 0;
    let heroTerlihat = true;

    const kursor = {
        x: 0,
        y: 0,
        aktif: false
    };

    // Menyesuaikan canvas dengan ukuran hero.
    function aturUkuran() {
        const batas = hero.getBoundingClientRect();

        lebar = batas.width;
        tinggi = batas.height;

        const rasioLayar = Math.min(
            window.devicePixelRatio || 1,
            2
        );

        canvas.width = Math.round(lebar * rasioLayar);
        canvas.height = Math.round(tinggi * rasioLayar);

        ctx.setTransform(
            rasioLayar, 0,
            0, rasioLayar,
            0, 0
        );

        // Lebih sedikit titik pada layar HP.
        const jumlahTitik = lebar < 600 ? 28 : 60;

        titik = Array.from(
            { length: jumlahTitik },
            function () {
                const sudut = Math.random() * Math.PI * 2;
                const laju = kecepatan * (0.5 + Math.random());

                return {
                    x: Math.random() * lebar,
                    y: Math.random() * tinggi,
                    vx: Math.cos(sudut) * laju,
                    vy: Math.sin(sudut) * laju,
                    ukuran: 1 + Math.random() * 1.5
                };
            }
        );

        gambarJaringan();
    }

    function gambarGaris(x1, y1, x2, y2, transparansi) {
        ctx.beginPath();
        ctx.moveTo(x1, y1);
        ctx.lineTo(x2, y2);
        ctx.strokeStyle = `rgba(75, 185, 255, ${transparansi})`;
        ctx.lineWidth = 0.8;
        ctx.stroke();
    }

    function gambarJaringan() {
        ctx.clearRect(0, 0, lebar, tinggi);

        // Menghubungkan titik yang berdekatan.
        for (let i = 0; i < titik.length; i++) {
            const pertama = titik[i];

            for (let j = i + 1; j < titik.length; j++) {
                const kedua = titik[j];

                const jarak = Math.hypot(
                    pertama.x - kedua.x,
                    pertama.y - kedua.y
                );

                if (jarak < jarakGaris) {
                    gambarGaris(
                        pertama.x,
                        pertama.y,
                        kedua.x,
                        kedua.y,
                        (1 - jarak / jarakGaris) * 0.28
                    );
                }
            }

            // Menghubungkan titik dengan posisi kursor.
            if (kursor.aktif && !reducedMotion.matches) {
                const jarak = Math.hypot(
                    pertama.x - kursor.x,
                    pertama.y - kursor.y
                );

                if (jarak < jarakKursor) {
                    gambarGaris(
                        pertama.x,
                        pertama.y,
                        kursor.x,
                        kursor.y,
                        (1 - jarak / jarakKursor) * 0.45
                    );
                }
            }
        }

        // Menggambar titik bercahaya.
        titik.forEach(function (item) {
            ctx.beginPath();
            ctx.arc(
                item.x,
                item.y,
                item.ukuran,
                0,
                Math.PI * 2
            );

            ctx.fillStyle = "rgba(135, 220, 255, 0.85)";
            ctx.shadowBlur = 10;
            ctx.shadowColor = "#38bdf8";
            ctx.fill();
        });

        ctx.shadowBlur = 0;
    }

    function animasi(waktu) {
        frameId = null;

        if (
            reducedMotion.matches ||
            document.hidden ||
            !heroTerlihat
        ) {
            return;
        }

        const selisih = waktuSebelumnya
            ? Math.min((waktu - waktuSebelumnya) / 1000, 0.05)
            : 0;

        waktuSebelumnya = waktu;

        titik.forEach(function (item) {
            item.x += item.vx * selisih;
            item.y += item.vy * selisih;

            // Memantul ketika mencapai tepi hero.
            if (item.x < 0 || item.x > lebar) {
                item.vx *= -1;
                item.x = Math.max(0, Math.min(lebar, item.x));
            }

            if (item.y < 0 || item.y > tinggi) {
                item.vy *= -1;
                item.y = Math.max(0, Math.min(tinggi, item.y));
            }
        });

        gambarJaringan();
        frameId = requestAnimationFrame(animasi);
    }

    function perbaruiAnimasi() {
        if (frameId !== null) {
            cancelAnimationFrame(frameId);
            frameId = null;
        }

        waktuSebelumnya = 0;

        if (
            reducedMotion.matches ||
            document.hidden ||
            !heroTerlihat
        ) {
            gambarJaringan();
            return;
        }

        frameId = requestAnimationFrame(animasi);
    }

    hero.addEventListener("pointermove", function (event) {
        // Efek kursor hanya untuk mouse.
        if (event.pointerType !== "mouse") {
            return;
        }

        const batas = hero.getBoundingClientRect();

        kursor.x = event.clientX - batas.left;
        kursor.y = event.clientY - batas.top;
        kursor.aktif = true;
    });

    hero.addEventListener("pointerleave", function () {
        kursor.aktif = false;
    });

    // Berhenti bergerak saat tab browser tidak aktif.
    document.addEventListener(
        "visibilitychange",
        perbaruiAnimasi
    );

    reducedMotion.addEventListener(
        "change",
        perbaruiAnimasi
    );

    // Menyesuaikan ukuran ketika layout berubah.
    if ("ResizeObserver" in window) {
        const pengamatUkuran = new ResizeObserver(aturUkuran);
        pengamatUkuran.observe(hero);
    } else {
        window.addEventListener("resize", aturUkuran);
    }

    // Berhenti bergerak jika hero sudah di luar layar.
    if ("IntersectionObserver" in window) {
        const pengamatHero = new IntersectionObserver(
            function (daftar) {
                heroTerlihat = daftar[0].isIntersecting;
                perbaruiAnimasi();
            }
        );

        pengamatHero.observe(hero);
    }

    aturUkuran();
    perbaruiAnimasi();
})();