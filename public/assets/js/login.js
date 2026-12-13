// Hitung mundur saat login terkunci. Hanya tampilan: penguncian sebenarnya ada di server.
const el = document.getElementById('hitung-mundur');
if (el) {
    const selesai = Date.now() + Number(el.dataset.sisa) * 1000;
    const timer = setInterval(() => {
        const sisa = Math.max(0, Math.round((selesai - Date.now()) / 1000));
        el.textContent = String(Math.floor(sisa / 60)).padStart(2, '0') + ':' + String(sisa % 60).padStart(2, '0');
        if (sisa === 0) {
            clearInterval(timer);
            location.reload();
        }
    }, 1000);
}
