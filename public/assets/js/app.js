// Konfirmasi sebelum aksi berbahaya (tanpa skrip inline, sesuai CSP).
document.addEventListener('submit', (e) => {
    const teks = e.target.dataset.konfirmasi;
    if (teks && !confirm(teks)) e.preventDefault();
});
