<h2>Daftar Pengguna</h2>
<?php
$users = [];
$galat = "";
try {
    $db    = new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $galat = "Data tidak dapat diambil dari database. Periksa config.php dan pastikan MySQL berjalan.";
}
?>
<?php if ($galat): ?><div class="alert alert-error"><?= Helper::e($galat) ?></div><?php endif; ?>

<?php if (Auth::check()): ?>
<a class="btn" href="<?= Helper::e(Helper::url("user/tambah")) ?>">+ Tambah Pengguna</a>
<?php else: ?>
<p><em>Login untuk menambah, mengubah, atau menghapus pengguna.</em></p>
<?php endif; ?>

<table>
    <tr><th>No</th><th>Nama</th><th>Email</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?></tr>
    <?php if (!$users): ?><tr><td colspan="4">Belum ada data.</td></tr><?php endif; ?>
    <?php foreach ($users as $i => $u): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= Helper::e($u["nama"]) ?></td>
        <td><?= Helper::e($u["email"]) ?></td>
        <?php if (Auth::check()): ?>
        <td>
            <a href="<?= Helper::e(Helper::url("user/ubah", ["id" => $u["id"]])) ?>">Ubah</a>
            <form method="post" action="<?= Helper::e(Helper::url("user/hapus")) ?>" class="inline"
                  onsubmit="return confirm('Hapus pengguna ini?');">
                <?= Helper::csrfField() ?>
                <input type="hidden" name="id" value="<?= (int) $u["id"] ?>">
                <button type="submit" class="btn-danger">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
