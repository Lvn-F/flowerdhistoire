<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1>Pesanan</h1>
<p class="aksi"><a class="tombol" href="<?= site_url('pesanan/baru') ?>">+ Buat pesanan</a>
<?php if (adalah_admin()): ?><a class="tombol garis" href="<?= site_url('ekspor/pesanan') ?>">Ekspor CSV</a><?php endif ?></p>
<div class="gulung"><table>
    <tr><th>Kode</th><th>Tanggal</th><th>Pelanggan</th><th>Dibuat oleh</th><th>Status</th><th class="kanan">Total</th></tr>
    <?php foreach ($pesanan as $o): ?>
        <tr>
            <td><a href="<?= site_url('pesanan/' . $o['id']) ?>"><?= esc($o['kode']) ?></a></td>
            <td><?= esc(date('d/m/Y H:i', strtotime($o['created_at']))) ?></td>
            <td><?= esc($o['pelanggan']) ?></td>
            <td><?= esc($o['pembuat']) ?></td>
            <td><span class="status <?= esc($o['status'], 'attr') ?>"><?= esc($o['status']) ?></span></td>
            <td class="kanan"><?= rupiah($o['total']) ?></td>
        </tr>
    <?php endforeach ?>
    <?php if (! $pesanan): ?><tr><td colspan="6" class="redup">Belum ada pesanan.</td></tr><?php endif ?>
</table></div>
<?= $this->endSection() ?>
