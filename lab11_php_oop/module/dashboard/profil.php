<?php $user = Auth::user(); ?>
<h2>Profil Saya</h2>
<table class="info">
    <tr><th>ID</th><td><?= (int) $user["id"] ?></td></tr>
    <tr><th>Nama</th><td><?= Helper::e($user["nama"]) ?></td></tr>
    <tr><th>Email</th><td><?= Helper::e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= Helper::e($user["role"]) ?></td></tr>
</table>
<p>Data di atas dibaca dari session. Password tidak pernah disimpan di session.</p>
<p><a href="<?= Helper::e(Helper::url("dashboard/index")) ?>">&laquo; Kembali ke dashboard</a></p>
