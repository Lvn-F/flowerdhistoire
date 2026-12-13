<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<div class="sapa">
    <h1>Halo, <?= esc(session('nama')) ?></h1>
    <a class="tombol" href="<?= site_url('pesanan/baru') ?>">Buat pesanan</a>
</div>

<ol class="alur" aria-label="Jumlah pesanan per tahap">
    <?php foreach ($alur as $status => $jumlah): ?>
        <li class="<?= $status === 'baru' && $jumlah > 0 ? 'aktif' : '' ?>">
            <a href="<?= site_url('riwayat') . '?status=' . $status ?>"><b><?= $jumlah ?></b><?= ucfirst($status) ?></a>
        </li>
    <?php endforeach ?>
</ol>
<p class="omzet">Omzet dari pesanan selesai: <b><?= rupiah($omzet) ?></b></p>

<div class="dua">
    <section>
        <h2>Pesanan terbaru</h2>
        <div class="gulung"><table>
            <tr><th>Kode</th><th>Pelanggan</th><th>Status</th><th class="kanan">Total</th></tr>
            <?php foreach ($terbaru as $o): ?>
                <tr>
                    <td><a href="<?= site_url('pesanan/' . $o['id']) ?>"><?= esc($o['kode']) ?></a></td>
                    <td><?= esc($o['pelanggan']) ?></td>
                    <td><span class="status <?= esc($o['status'], 'attr') ?>"><?= esc($o['status']) ?></span></td>
                    <td class="kanan"><?= rupiah($o['total']) ?></td>
                </tr>
            <?php endforeach ?>
            <?php if (! $terbaru): ?><tr><td colspan="4" class="redup">Belum ada pesanan. Buat pesanan pertama Anda.</td></tr><?php endif ?>
        </table></div>
    </section>
    <section>
        <h2>Stok menipis</h2>
        <div class="gulung"><ul class="stok">
            <?php foreach ($stokMenipis as $p): ?><li><?= esc($p['nama']) ?> <b>sisa <?= (int) $p['stok'] ?></b></li><?php endforeach ?>
            <?php if (! $stokMenipis): ?><li class="redup">Semua stok masih aman.</li><?php endif ?>
        </ul></div>
    </section>
</div>
<?= view('chat/widget') ?>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script src="<?= base_url('assets/js/chat.js') ?>"></script>
<?= $this->endSection() ?>
