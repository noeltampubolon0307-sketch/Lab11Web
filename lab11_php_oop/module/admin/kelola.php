<?php
// Hanya role "admin". Dijaga di router ($adminRoutes) dan sekali lagi di sini (pertahanan berlapis).
Auth::requireRole("admin");

$users = [];
$galat = "";
try {
    $db    = new Database();
    $users = $db->getAllUsersWithRole();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $galat = "Data tidak dapat diambil dari database.";
}
?>
<h2>Kelola Pengguna (Admin)</h2>
<?php if ($galat): ?><div class="alert alert-error"><?= Helper::e($galat) ?></div><?php endif; ?>
<p>Halaman ini hanya dapat dibuka oleh role <strong>admin</strong>. Role diatur lewat phpMyAdmin, bukan lewat form registrasi.</p>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int) $u["id"] ?></td>
        <td><?= Helper::e($u["nama"]) ?></td>
        <td><?= Helper::e($u["email"]) ?></td>
        <td><?= Helper::e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
