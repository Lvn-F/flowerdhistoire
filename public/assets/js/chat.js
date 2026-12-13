const panel = document.getElementById('chat');
const isi = document.getElementById('chat-isi');
const input = document.getElementById('chat-input');
const tombolKirim = document.querySelector('#chat-form button');
let dimuat = false;

// textContent (bukan innerHTML): balasan bot tidak bisa menyisipkan HTML/skrip.
function gelembung(teks, peran) {
    const el = document.createElement('div');
    el.className = 'gelembung ' + peran;
    el.textContent = teks;
    isi.appendChild(el);
    isi.scrollTop = isi.scrollHeight;
    return el;
}

document.getElementById('chat-buka').addEventListener('click', async () => {
    panel.hidden = !panel.hidden;
    if (panel.hidden || dimuat) return;
    dimuat = true;
    const res = await fetch(panel.dataset.riwayat, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    const data = await res.json();
    gelembung('Halo! Ada yang bisa dibantu?', 'bot');
    (data.pesan || []).forEach((m) => gelembung(m.pesan, m.peran));
});
document.getElementById('chat-tutup').addEventListener('click', () => { panel.hidden = true; });

document.getElementById('chat-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const teks = input.value.trim();
    if (!teks) return;
    input.value = '';
    tombolKirim.disabled = true;
    gelembung(teks, 'user');
    const tunggu = gelembung('Sedang mengetik…', 'bot');
    try {
        const res = await fetch(panel.dataset.kirim, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf"]').content,
            },
            body: new URLSearchParams({ pesan: teks }),
        });
        const data = await res.json();
        tunggu.textContent = data.jawaban || data.error || 'Terjadi kesalahan.';
    } catch {
        tunggu.textContent = 'Koneksi bermasalah, coba lagi.';
    }
    tombolKirim.disabled = false;
});
