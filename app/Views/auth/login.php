<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login · flowerdhistoire.ktb</title><link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>"></head>
<body class="polos">
<main class="masuk">
    <div class="masuk-hias">
        <p>Setiap buket punya cerita. Catat pesanannya di sini.</p>
        <svg viewBox="0 0 300 280" aria-hidden="true"><g stroke="#7fae8e" stroke-width="4" fill="none" stroke-linecap="round"><path d="M150 262Q130 180 90 110"/><path d="M150 262Q152 160 158 70"/><path d="M150 262Q175 190 220 125"/></g><g fill="#5f9474"><path d="M128 190q-42 0-54-30q36-6 54 30z"/><path d="M172 196q40-2 54-34q-38-4-54 34z"/></g><g transform="translate(88 104)" fill="#f4bfd0"><ellipse cy="-26" rx="18" ry="26" transform="rotate(0)"/><ellipse cy="-26" rx="18" ry="26" transform="rotate(60)"/><ellipse cy="-26" rx="18" ry="26" transform="rotate(120)"/><ellipse cy="-26" rx="18" ry="26" transform="rotate(180)"/><ellipse cy="-26" rx="18" ry="26" transform="rotate(240)"/><ellipse cy="-26" rx="18" ry="26" transform="rotate(300)"/><circle r="16" fill="#e0a021"/></g><g transform="translate(160 64)" fill="#d9547f"><ellipse cy="-30" rx="20" ry="30" transform="rotate(0)"/><ellipse cy="-30" rx="20" ry="30" transform="rotate(60)"/><ellipse cy="-30" rx="20" ry="30" transform="rotate(120)"/><ellipse cy="-30" rx="20" ry="30" transform="rotate(180)"/><ellipse cy="-30" rx="20" ry="30" transform="rotate(240)"/><ellipse cy="-30" rx="20" ry="30" transform="rotate(300)"/><circle r="18" fill="#f9dce6"/></g><g transform="translate(222 120)" fill="#ffffff"><ellipse cy="-22" rx="15" ry="22" transform="rotate(0)"/><ellipse cy="-22" rx="15" ry="22" transform="rotate(60)"/><ellipse cy="-22" rx="15" ry="22" transform="rotate(120)"/><ellipse cy="-22" rx="15" ry="22" transform="rotate(180)"/><ellipse cy="-22" rx="15" ry="22" transform="rotate(240)"/><ellipse cy="-22" rx="15" ry="22" transform="rotate(300)"/><circle r="13" fill="#e0a021"/></g><path d="M118 234h64l-10 38h-44z" fill="#dde8df"/></svg>
    </div>
    <div class="masuk-form">
    <h1 class="merek">flowerdhistoire<span>.ktb</span></h1>
    <p class="redup">Masuk untuk mengelola pesanan.</p>
    <?php if ($sisa > 0): ?>
        <p class="pesan gagal">Terlalu banyak login gagal. Coba lagi dalam <b id="hitung-mundur" data-sisa="<?= $sisa ?>"><?= sprintf('%02d:%02d', intdiv($sisa, 60), $sisa % 60) ?></b>.</p>
    <?php elseif ($p = session('error')): ?>
        <p class="pesan gagal"><?= esc($p) ?></p>
    <?php endif ?>
    <?= form_open('login') ?>
        <fieldset <?= $sisa > 0 ? 'disabled' : '' ?>>
            <label>Username <input name="username" required maxlength="30" autocomplete="username" autofocus></label>
            <label>Password <input name="password" type="password" required maxlength="72" autocomplete="current-password"></label>
            <button class="tombol penuh">Masuk</button>
        </fieldset>
    </form>
    </div>
</main>
<script src="<?= base_url('assets/js/login.js') ?>"></script>
</body>
</html>
