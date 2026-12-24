// Interaksi kecil tanpa pustaka tambahan: menu ponsel, panel notifikasi, konfirmasi aksi.
document.addEventListener('click', (e) => {
    const toggle = e.target.closest('[data-toggle]');
    if (toggle) {
        const target = document.getElementById(toggle.dataset.toggle);
        if (target) {
            const open = target.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        return;
    }

    // Tutup panel yang terbuka saat klik di luar
    document.querySelectorAll('[data-panel]:not(.hidden)').forEach((panel) => {
        if (!panel.contains(e.target)) {
            panel.classList.add('hidden');
        }
    });
});

document.addEventListener('submit', (e) => {
    const form = e.target;
    if (form.dataset.konfirmasi && !window.confirm(form.dataset.konfirmasi)) {
        e.preventDefault();
    }
});
