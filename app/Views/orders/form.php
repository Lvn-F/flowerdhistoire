<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<?php
$baris = $items ?: [['product_id' => '', 'qty' => 1]];
if (old('product_id') !== null) {
    $lamaQty = (array) old('qty', [], false);
    $baris   = [];
    foreach ((array) old('product_id', [], false) as $i => $pid) {
        $baris[] = ['product_id' => $pid, 'qty' => $lamaQty[$i] ?? 1];
    }
}
$pilihPelanggan = old('customer_id', $o['customer_id'] ?? '', false);
?>
<h1><?= esc($judul) ?></h1>
<?= form_open($o ? 'pesanan/' . $o['id'] : 'pesanan', ['class' => 'kartu', 'id' => 'form-pesanan']) ?>
    <label>Pelanggan
        <select name="customer_id" required>
            <option value="">— pilih —</option>
            <?php foreach ($pelanggan as $c): ?>
                <option value="<?= (int) $c['id'] ?>" <?= (string) $pilihPelanggan === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['nama']) ?> · <?= esc($c['no_wa']) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <p><a href="<?= site_url('pelanggan/baru') ?>">Pelanggan belum ada?</a></p>

    <label>Item pesanan</label>
    <div id="daftar-item">
        <?php foreach ($baris as $b): ?>
            <div class="baris-item">
                <select name="product_id[]">
                    <option value="">— pilih produk —</option>
                    <?php foreach ($produk as $p): ?>
                        <option value="<?= (int) $p['id'] ?>" data-harga="<?= (int) $p['harga'] ?>" <?= (string) $b['product_id'] === (string) $p['id'] ? 'selected' : '' ?>>
                            <?= esc($p['nama']) ?> — <?= rupiah($p['harga']) ?> (stok <?= (int) $p['stok'] ?>)
                        </option>
                    <?php endforeach ?>
                </select>
                <input name="qty[]" type="number" min="1" max="999" value="<?= esc($b['qty'], 'attr') ?>" aria-label="Jumlah">
                <button type="button" class="tombol kecil bahaya hapus-item" aria-label="Hapus item">×</button>
            </div>
        <?php endforeach ?>
    </div>
    <p><button type="button" class="tombol kecil garis" id="tambah-item">+ Tambah item</button></p>
    <p>Perkiraan total: <b id="total">Rp0</b> <span class="redup">(total resmi dihitung server)</span></p>
    <label>Catatan <textarea name="catatan" maxlength="300" rows="2"><?= esc(old('catatan', $o['catatan'] ?? '', false)) ?></textarea></label>
    <button class="tombol">Simpan pesanan</button>
    <a href="<?= site_url('pesanan') ?>">Batal</a>
</form>
<?= $this->endSection() ?>

<?= $this->section('skrip') ?>
<script src="<?= base_url('assets/js/pesanan.js') ?>"></script>
<?= $this->endSection() ?>
