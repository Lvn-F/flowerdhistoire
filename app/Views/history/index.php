<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1>Riwayat pesanan</h1>
<form method="get" action="<?= site_url('riwayat') ?>" class="filter kartu">
    <label>Dari <input type="date" name="dari" value="<?= esc($filter['dari'], 'attr') ?>"></label>
    <label>Sampai <input type="date" name="sampai" value="<?= esc($filter['sampai'], 'attr') ?>"></label>
    <label>Status <select name="status"><option value="">semua</option>
        <?php foreach (array_keys(\App\Models\OrderModel::TRANSISI) as $s): ?><option <?= $filter['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?>
    </select></label>
    <label>Urutkan <select name="urut">
        <?php foreach (['terbaru', 'terlama', 'termahal', 'termurah'] as $u): ?><option <?= $filter['urut'] === $u ? 'selected' : '' ?>><?= $u ?></option><?php endforeach ?>
    </select></label>
    <button class="tombol">Terapkan</button>
</form>
<p class="redup"><?= count($pesanan) ?> pesanan</p>
<?php foreach ($pesanan as $o): ?>
    <div class="kartu jarak">
        <b><a href="<?= site_url('pesanan/' . $o['id']) ?>"><?= esc($o['kode']) ?></a></b>
        <span class="status <?= esc($o['status'], 'attr') ?>"><?= esc($o['status']) ?></span> · <?= esc($o['pelanggan']) ?> · <?= rupiah($o['total']) ?>
        <ul class="log">
            <?php foreach ($logs[$o['id']] ?? [] as $l): ?>
                <li><?= esc(date('d/m/Y H:i', strtotime($l['created_at']))) ?> — <?= esc($l['status_baru']) ?> (<?= esc($l['nama']) ?>)</li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endforeach ?>
<?= $this->endSection() ?>
