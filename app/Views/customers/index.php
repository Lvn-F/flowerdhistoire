<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1>Pelanggan</h1>
<p><a class="tombol" href="<?= site_url('pelanggan/baru') ?>">+ Tambah pelanggan</a></p>
<div class="gulung"><table>
    <tr><th>Nama</th><th>No. WA</th><th>Alamat</th><th></th></tr>
    <?php foreach ($pelanggan as $c): ?>
        <tr>
            <td><?= esc($c['nama']) ?></td><td><?= esc($c['no_wa']) ?></td><td><?= esc($c['alamat']) ?></td>
            <td><div class="aksi">
                <a class="tombol kecil garis" href="<?= site_url('pelanggan/' . $c['id'] . '/ubah') ?>">Ubah</a>
                <?php if (adalah_admin()): ?>
                    <?= form_open('pelanggan/' . $c['id'] . '/hapus', ['data-konfirmasi' => 'Hapus pelanggan ini?']) ?><button class="tombol kecil bahaya">Hapus</button></form>
                <?php endif ?>
            </div></td>
        </tr>
    <?php endforeach ?>
</table></div>
<?= $this->endSection() ?>
