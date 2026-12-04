// INTERAKSI WEBSITE
// 01. Menu HP
// 02. Pilihan layanan otomatis dari halaman detail
// 03. Form konsultasi menuju WhatsApp

document.addEventListener('DOMContentLoaded', () => {
    // 01. MENU HP
    const tombolMenu = document.querySelector('.menu-toggle');
    const navigasi = document.querySelector('#navigation');

    function tutupMenu() {
        navigasi.classList.remove('is-open');
        tombolMenu.setAttribute('aria-expanded', 'false');
        tombolMenu.setAttribute('aria-label', 'Buka menu');
    }

    tombolMenu.addEventListener('click', () => {
        const terbuka = navigasi.classList.toggle('is-open');

        tombolMenu.setAttribute('aria-expanded', String(terbuka));
        tombolMenu.setAttribute('aria-label', terbuka ? 'Tutup menu' : 'Buka menu');
    });

    navigasi.querySelectorAll('a').forEach((tautan) => {
        tautan.addEventListener('click', tutupMenu);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigasi.classList.contains('is-open')) {
            tutupMenu();
            tombolMenu.focus();
        }
    });

    // Form hanya ada di halaman beranda.
    const formulir = document.querySelector('#contact-form');

    if (!formulir) {
        return;
    }

    // 02. PILIH LAYANAN OTOMATIS
    // Contoh: /?layanan=Landing%20Page#contact
    const parameterUrl = new URLSearchParams(window.location.search);
    const layananDariUrl = parameterUrl.get('layanan');
    const pilihanLayanan = [...formulir.elements.service.options];
    const layananTersedia = pilihanLayanan.some((pilihan) => {
        return pilihan.value === layananDariUrl;
    });

    if (layananTersedia) {
        formulir.elements.service.value = layananDariUrl;
    }

    // 03. FORM WHATSAPP
    // Form tidak menyimpan ke database dan tidak mengirim pesan otomatis.
    formulir.addEventListener('submit', (event) => {
        event.preventDefault();

        const statusForm = document.querySelector('#form-status');
        const nomorWhatsApp = document.body.dataset.whatsapp;
        const nomorValid = /^\d{8,15}$/.test(nomorWhatsApp || '');

        if (!nomorValid) {
            statusForm.textContent = 'Konsultasi WhatsApp belum tersedia. Silakan hubungi email yang tercantum.';
            return;
        }

        const data = new FormData(formulir);
        const nama = String(data.get('name')).trim();
        const bisnis = String(data.get('company')).trim() || '-';
        const email = data.get('email');
        const layanan = data.get('service');
        const kebutuhan = String(data.get('message')).trim();

        const pesan = [
            'Halo, saya ingin konsultasi project.',
            '',
            `Nama: ${nama}`,
            `Bisnis: ${bisnis}`,
            `Email: ${email}`,
            `Layanan: ${layanan}`,
            '',
            'Kebutuhan:',
            kebutuhan,
        ].join('\n');

        const alamatWhatsApp = `https://wa.me/${nomorWhatsApp}?text=${encodeURIComponent(pesan)}`;

        window.location.assign(alamatWhatsApp);
    });
});
