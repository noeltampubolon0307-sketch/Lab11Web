<?php
// Penghapusan hanya lewat POST + token CSRF (membuka URL ini lewat GET tidak menghapus apa pun).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    Helper::flash("error", "Penghapusan harus dilakukan melalui tombol Hapus.");
    Helper::redirect("user/index");
}
if (!Helper::csrfValid()) {
    Helper::flash("error", "Token keamanan tidak valid.");
    Helper::redirect("user/index");
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if ($id === false || $id === null) {
    Helper::flash("error", "ID pengguna tidak valid.");
    Helper::redirect("user/index");
}

// Akun yang sedang dipakai login tidak boleh dihapus sendiri
if (Auth::check() && (int) Auth::user()["id"] === (int) $id) {
    Helper::flash("error", "Anda tidak dapat menghapus akun yang sedang digunakan.");
    Helper::redirect("user/index");
}

try {
    $db = new Database();
    if ($db->deleteUser($id)) {
        Helper::flash("success", "Pengguna berhasil dihapus.");
    } else {
        Helper::flash("error", "Pengguna tidak ditemukan.");
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    Helper::flash("error", "Terjadi kesalahan saat menghapus data.");
}
Helper::redirect("user/index");
