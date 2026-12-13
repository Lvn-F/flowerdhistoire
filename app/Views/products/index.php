<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1>Produk</h1>
<?php if (adalah_admin()): ?>
    <p class="aksi"><a class="tombol" href="<?= site_url('produk/baru') ?>">+ Tambah produk</a>
    <a class="tombol garis" href="<?= site_url('ekspor/produk') ?>">Ekspor CSV</a></p>
<?php endif ?>
<div class="katalog">
    <?php foreach ($produk as $p): ?>
        <article class="produk <?= $p['aktif'] ? '' : 'mati' ?>">
            <?php if ($p['foto']): ?>
                <img class="foto" src="<?= base_url('uploads/produk/' . esc($p['foto'], 'url')) ?>" alt="<?= esc($p['nama'], 'attr') ?>">
            <?php else: ?>
                <svg class="foto" viewBox="0 0 120 90" role="img" aria-label="Belum ada foto">
                    <g fill="#f4bfd0"><circle cx="60" cy="31" r="11"/><circle cx="73" cy="41" r="11"/><circle cx="68" cy="56" r="11"/><circle cx="52" cy="56" r="11"/><circle cx="47" cy="41" r="11"/></g>
                    <circle cx="60" cy="45" r="9" fill="#e0a021"/>
                </svg>
            <?php endif ?>
            <div class="isi">
                <h2><?= esc($p['nama']) ?></h2>
                <p class="redup"><?= esc($p['deskripsi']) ?></p>
                <p class="harga"><?= rupiah($p['harga']) ?></p>
                <p>Stok <?= (int) $p['stok'] ?><?= $p['aktif'] ? '' : ', disembunyikan' ?></p>
                <?php if (adalah_admin()): ?>
                    <div class="aksi">
                        <a class="tombol kecil garis" href="<?= site_url('produk/' . $p['id'] . '/ubah') ?>">Ubah</a>
                        <?= form_open('produk/' . $p['id'] . '/hapus', ['data-konfirmasi' => 'Hapus produk ini?']) ?><button class="tombol kecil bahaya">Hapus</button></form>
                    </div>
                <?php endif ?>
            </div>
        </article>
    <?php endforeach ?>
    <?php if (! $produk): ?><p class="redup">Belum ada produk.</p><?php endif ?>
</div>
<?= $this->endSection() ?>
