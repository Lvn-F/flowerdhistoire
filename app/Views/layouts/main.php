<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf" content="<?= csrf_hash() ?>">
    <title><?= esc($judul ?? 'Dashboard') ?> · flowerdhistoire.ktb</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<header class="bar">
    <a class="merek" href="<?= site_url('/') ?>">flowerdhistoire<span>.ktb</span></a>
    <nav aria-label="Menu utama">
        <?php
        $menu = ['' => 'Dashboard', 'pesanan' => 'Pesanan', 'riwayat' => 'Riwayat', 'produk' => 'Produk', 'pelanggan' => 'Pelanggan'];
        if (adalah_admin()) {
            $menu['users'] = 'Akun';
        }
        ?>
        <?php foreach ($menu as $url => $label): ?>
            <a href="<?= site_url($url) ?>" <?= ($url === '' ? url_is('/') : url_is($url . '*')) ? 'aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach ?>
    </nav>
    <?= form_open('logout', ['class' => 'keluar']) ?>
        <span><?= esc(session('nama')) ?><small>Masuk sebagai <?= esc(session('role')) ?></small></span>
        <button class="tombol kecil garis">Logout</button>
    </form>
</header>
<main>
    <?php if ($p = session('sukses')): ?><p class="pesan sukses"><?= esc($p) ?></p><?php endif ?>
    <?php if ($p = session('error')): ?><p class="pesan gagal"><?= esc($p) ?></p><?php endif ?>
    <?php if ($daftar = session('errors')): ?>
        <ul class="pesan gagal"><?php foreach ($daftar as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
    <?php endif ?>
    <?= $this->renderSection('isi') ?>
</main>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('skrip') ?>
</body>
</html>
