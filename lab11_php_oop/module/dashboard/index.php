<?php $user = Auth::user(); ?>
<h2>Dashboard</h2>
<p>Selamat datang, <?= Helper::e($user["nama"]) ?>.</p>
<table class="info">
    <tr><th>Email</th><td><?= Helper::e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= Helper::e($user["role"]) ?></td></tr>
</table>
<p>
    <a class="btn" href="<?= Helper::e(Helper::url("dashboard/profil")) ?>">Lihat Profil</a>
    <a class="btn" href="<?= Helper::e(Helper::url("user/index")) ?>">Kelola Pengguna</a>
    <?php if (Auth::hasRole("admin")): ?>
        <a class="btn" href="<?= Helper::e(Helper::url("admin/kelola")) ?>">Halaman Admin</a>
    <?php endif; ?>
</p>
<form method="post" action="<?= Helper::e(Helper::url("auth/logout")) ?>" class="inline">
    <?= Helper::csrfField() ?>
    <button type="submit" class="btn-danger">Logout</button>
</form>
