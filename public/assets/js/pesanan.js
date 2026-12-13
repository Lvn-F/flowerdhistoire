const daftar = document.getElementById('daftar-item');

function hitung() {
    let total = 0;
    daftar.querySelectorAll('.baris-item').forEach((baris) => {
        const opsi = baris.querySelector('select').selectedOptions[0];
        total += Number(opsi?.dataset.harga || 0) * Number(baris.querySelector('input').value || 0);
    });
    document.getElementById('total').textContent = 'Rp' + total.toLocaleString('id-ID');
}

document.getElementById('tambah-item').addEventListener('click', () => {
    const baru = daftar.firstElementChild.cloneNode(true);
    baru.querySelector('select').value = '';
    baru.querySelector('input').value = 1;
    daftar.appendChild(baru);
});

daftar.addEventListener('click', (e) => {
    if (e.target.classList.contains('hapus-item') && daftar.children.length > 1) {
        e.target.closest('.baris-item').remove();
        hitung();
    }
});
daftar.addEventListener('input', hitung);
hitung();
