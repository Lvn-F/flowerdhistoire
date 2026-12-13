<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<?php $nilai = static fn (string $k) => esc(old($k, $p[$k] ?? '', false), 'attr'); ?>
<h1><?= esc($judul) ?></h1>
<?= form_open_multipart($p ? 'produk/' . $p['id'] : 'produk', ['class' => 'kartu sedang']) ?>
    <label>Nama <input name="nama" required maxlength="100" value="<?= $nilai('nama') ?>"></label>
    <label>Deskripsi <textarea name="deskripsi" maxlength="500" rows="3"><?= esc(old('deskripsi', $p['deskripsi'] ?? '', false)) ?></textarea></label>
    <label>Harga (Rp) <input name="harga" type="number" min="1" max="100000000" required value="<?= $nilai('harga') ?>"></label>
    <label>Stok <input name="stok" type="number" min="0" max="100000" required value="<?= $nilai('stok') ?>"></label>
    <label>Foto (JPG/PNG/WEBP, maks. 2 MB) <input name="foto" type="file" accept="image/jpeg,image/png,image/webp"></label>
    <label><input type="checkbox" name="aktif" value="1" class="centang" <?= ($p['aktif'] ?? 1) ? 'checked' : '' ?>> Dijual</label>
    <button class="tombol">Simpan</button>
    <a href="<?= site_url('produk') ?>">Batal</a>
</form>
<?= $this->endSection() ?>
