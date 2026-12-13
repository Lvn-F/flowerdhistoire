<button type="button" class="tombol chat-tombol" id="chat-buka">💬 Chat CS</button>
<section class="chat" id="chat" hidden data-riwayat="<?= site_url('chat') ?>" data-kirim="<?= site_url('chat') ?>">
    <header><b>Customer Service</b><button type="button" id="chat-tutup" aria-label="Tutup">×</button></header>
    <div class="chat-isi" id="chat-isi"></div>
    <form id="chat-form">
        <input id="chat-input" maxlength="500" placeholder="Tulis pesan…" autocomplete="off" required>
        <button class="tombol">Kirim</button>
    </form>
</section>
