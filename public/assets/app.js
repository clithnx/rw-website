document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#navigation');
  const closeMenu = () => {nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-label', 'Buka menu');};
  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
  });
  nav.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));
  document.addEventListener('keydown', e => {if (e.key === 'Escape' && nav.classList.contains('is-open')) {closeMenu(); toggle.focus();}});
  const form = document.querySelector('#contact-form');
  if (!form) return;
  const service = new URLSearchParams(window.location.search).get('layanan');
  if ([...form.elements.service.options].some(option => option.value === service)) form.elements.service.value = service;
  form.addEventListener('submit', event => {
    event.preventDefault();
    const status = document.querySelector('#form-status');
    const number = document.body.dataset.whatsapp;
    if (!/^\d{8,15}$/.test(number || '')) {
      status.textContent = 'Konsultasi WhatsApp belum tersedia. Silakan hubungi email yang tercantum.';
      return;
    }
    const data = new FormData(form);
    const text = `Halo, saya ingin konsultasi project.\n\nNama: ${String(data.get('name')).trim()}\nBisnis: ${String(data.get('company')).trim() || '-'}\nEmail: ${data.get('email')}\nLayanan: ${data.get('service')}\n\nKebutuhan:\n${String(data.get('message')).trim()}`;
    window.location.assign(`https://wa.me/${number}?text=${encodeURIComponent(text)}`);
  });
});
