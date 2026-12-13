<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<?php $nilai = static fn (string $k) => esc(old($k, $c[$k] ?? '', false), 'attr'); ?>
<h1><?= esc($judul) ?></h1>
<?= form_open($c ? 'pelanggan/' . $c['id'] : 'pelanggan', ['class' => 'kartu sedang']) ?>
    <label>Nama <input name="nama" required maxlength="100" value="<?= $nilai('nama') ?>"></label>
    <label>No. WhatsApp <input name="no_wa" required inputmode="tel" placeholder="08xxxxxxxxxx" value="<?= $nilai('no_wa') ?>"></label>
    <label>Alamat <textarea name="alamat" maxlength="300" rows="3"><?= esc(old('alamat', $c['alamat'] ?? '', false)) ?></textarea></label>
    <button class="tombol">Simpan</button>
    <a href="<?= site_url('pelanggan') ?>">Batal</a>
</form>
<?= $this->endSection() ?>
