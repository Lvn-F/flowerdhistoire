<?= $this->extend('layouts/main') ?>

<?= $this->section('isi') ?>
<h1>Akun</h1>
<div class="gulung"><table>
    <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th></th></tr>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= esc($u['nama']) ?></td><td><?= esc($u['username']) ?></td><td><?= esc($u['role']) ?></td>
            <td><?= $u['aktif'] ? 'aktif' : 'nonaktif' ?></td>
            <td class="kanan">
                <?php if ((int) $u['id'] !== (int) session('user_id')): ?>
                    <?= form_open('users/' . $u['id'] . '/aktif') ?><button class="tombol kecil garis"><?= $u['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                <?php endif ?>
            </td>
        </tr>
    <?php endforeach ?>
</table></div>

<h2>Tambah akun</h2>
<?= form_open('users', ['class' => 'kartu sedang']) ?>
    <label>Nama <input name="nama" required maxlength="100" value="<?= esc(old('nama', '', false), 'attr') ?>"></label>
    <label>Username <input name="username" required maxlength="30" value="<?= esc(old('username', '', false), 'attr') ?>"></label>
    <label>Password (min. 8 karakter) <input name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label>
    <label>Peran <select name="role"><option value="staf">staf</option><option value="admin">admin</option></select></label>
    <button class="tombol">Simpan</button>
</form>
<?= $this->endSection() ?>
