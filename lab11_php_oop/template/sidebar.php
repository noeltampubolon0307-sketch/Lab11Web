<nav class="sidebar">
<?php if (Auth::check()): ?>
    <a href="<?= Helper::e(Helper::url("dashboard/index")) ?>"  class="<?= ($routeKey ?? "") === "dashboard/index" ? "active" : "" ?>">Dashboard</a>
    <a href="<?= Helper::e(Helper::url("dashboard/profil")) ?>" class="<?= ($routeKey ?? "") === "dashboard/profil" ? "active" : "" ?>">Profil</a>
    <a href="<?= Helper::e(Helper::url("user/index")) ?>"       class="<?= ($routeKey ?? "") === "user/index" ? "active" : "" ?>">Daftar Pengguna</a>
    <a href="<?= Helper::e(Helper::url("user/tambah")) ?>"      class="<?= ($routeKey ?? "") === "user/tambah" ? "active" : "" ?>">Tambah Pengguna</a>
    <?php if (Auth::hasRole("admin")): ?>
    <a href="<?= Helper::e(Helper::url("admin/kelola")) ?>"     class="<?= ($routeKey ?? "") === "admin/kelola" ? "active" : "" ?>">Kelola (Admin)</a>
    <?php endif; ?>
    <a href="<?= Helper::e(Helper::url("auth/logout")) ?>"      class="<?= ($routeKey ?? "") === "auth/logout" ? "active" : "" ?>">Logout</a>
<?php else: ?>
    <a href="<?= Helper::e(Helper::url("user/index")) ?>"     class="<?= ($routeKey ?? "") === "user/index" ? "active" : "" ?>">Daftar Pengguna</a>
    <a href="<?= Helper::e(Helper::url("auth/login")) ?>"     class="<?= ($routeKey ?? "") === "auth/login" ? "active" : "" ?>">Login</a>
    <a href="<?= Helper::e(Helper::url("auth/register")) ?>"  class="<?= ($routeKey ?? "") === "auth/register" ? "active" : "" ?>">Registrasi</a>
<?php endif; ?>
</nav>
