<?php
// Logout. Operasi yang mengubah state dilakukan lewat POST + token CSRF (tombol Logout).
// Jika route dibuka lewat GET (mis. mengetik URL), tampil halaman konfirmasi dengan tombol Logout.
if ($_SERVER["REQUEST_METHOD"] === "POST" && Helper::csrfValid()) {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(), "",
            time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();

    // Mulai session BARU (id baru) yang bersih hanya untuk membawa pesan flash
    session_id(session_create_id());
    session_start();
    Helper::flash("success", "Anda telah logout.");
    Helper::redirect("auth/login");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    Helper::flash("error", "Token keamanan tidak valid.");
}
?>
<h2>Logout</h2>
<?php if (Auth::check()): ?>
    <p>Keluar dari akun <strong><?= Helper::e(Auth::user()["email"]) ?></strong>?</p>
    <form method="post" action="<?= Helper::e(Helper::url("auth/logout")) ?>" class="inline">
        <?= Helper::csrfField() ?>
        <button type="submit">Logout</button>
    </form>
<?php else: ?>
    <p>Anda belum login.</p>
    <a class="btn" href="<?= Helper::e(Helper::url("auth/login")) ?>">Ke halaman login</a>
<?php endif; ?>
