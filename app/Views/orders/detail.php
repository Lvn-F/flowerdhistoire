<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1><?= esc($o['kode']) ?> <span class="status <?= esc($o['status'], 'attr') ?>"><?= esc($o['status']) ?></span></h1>
<p><b><?= esc($o['pelanggan']) ?></b> · <?= esc($o['no_wa']) ?><br><?= esc($o['alamat']) ?><br>
<span class="redup">Dibuat <?= esc(date('d/m/Y H:i', strtotime($o['created_at']))) ?> oleh <?= esc($o['pembuat']) ?></span></p>
<?php if ($o['catatan']): ?><p>Catatan: <?= esc($o['catatan']) ?></p><?php endif ?>

<div class="gulung"><table>
    <tr><th>Produk</th><th class="kanan">Harga</th><th class="kanan">Jumlah</th><th class="kanan">Subtotal</th></tr>
    <?php foreach ($items as $i): ?>
        <tr><td><?= esc($i['nama_produk']) ?></td><td class="kanan"><?= rupiah($i['harga_satuan']) ?></td><td class="kanan"><?= (int) $i['qty'] ?></td><td class="kanan"><?= rupiah($i['subtotal']) ?></td></tr>
    <?php endforeach ?>
    <tr><td colspan="3" class="kanan"><b>Total</b></td><td class="kanan"><b><?= rupiah($o['total']) ?></b></td></tr>
</table></div>

<p class="aksi">
    <a class="tombol wa" href="<?= esc($linkWa, 'attr') ?>" target="_blank" rel="noopener noreferrer">Kirim ke WA</a>
    <?php foreach (\App\Models\OrderModel::TRANSISI[$o['status']] as $s): ?>
        <?= form_open('pesanan/' . $o['id'] . '/status', $s === 'batal' ? ['data-konfirmasi' => 'Batalkan pesanan?'] : []) ?>
            <input type="hidden" name="status" value="<?= esc($s, 'attr') ?>">
            <button class="tombol <?= $s === 'batal' ? 'bahaya' : '' ?>">Tandai <?= esc($s) ?></button>
        </form>
    <?php endforeach ?>
    <?php if ($o['status'] === 'baru'): ?><a class="tombol garis" href="<?= site_url('pesanan/' . $o['id'] . '/ubah') ?>">Ubah isi</a><?php endif ?>
    <?php if (adalah_admin()): ?>
        <?= form_open('pesanan/' . $o['id'] . '/hapus', ['data-konfirmasi' => 'Hapus pesanan ini secara permanen?']) ?><button class="tombol bahaya">Hapus</button></form>
    <?php endif ?>
</p>

<h2>Jejak status</h2>
<ul class="log">
    <?php foreach ($logs as $l): ?>
        <li><?= esc(date('d/m/Y H:i', strtotime($l['created_at']))) ?> — <?= esc($l['status_lama'] ?? 'dibuat') ?> → <?= esc($l['status_baru']) ?> (<?= esc($l['nama']) ?>)</li>
    <?php endforeach ?>
</ul>
<?= $this->endSection() ?>
