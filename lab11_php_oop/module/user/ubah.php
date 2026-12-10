<?php
require_once __DIR__ . "/_form.php";

$id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if ($id === false || $id === null) {
    Helper::flash("error", "ID pengguna tidak valid.");
    Helper::redirect("user/index");
}

try {
    $db   = new Database();
    $user = $db->getUserById($id);
} catch (Throwable $e) {
    error_log($e->getMessage());
    Helper::flash("error", "Terjadi kesalahan saat mengambil data.");
    Helper::redirect("user/index");
}

if (!$user) {
    Helper::flash("error", "Pengguna tidak ditemukan.");
    Helper::redirect("user/index");
}

$values = ["nama" => $user["nama"], "email" => $user["email"]];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputUser();

    if (!Helper::csrfValid()) {
        $errors["_umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        $errors = validasiUser($values, false);
    }

    if (!$errors) {
        try {
            $db->updateUser($id, $values["nama"], $values["email"]);
            if ($values["password"] !== "") {
                $db->updateUserPassword($id, password_hash($values["password"], PASSWORD_DEFAULT));
            }
            // Jika yang diubah adalah akun yang sedang login, segarkan data session
            if (Auth::check() && (int) Auth::user()["id"] === (int) $id) {
                $_SESSION["user"]["nama"]  = $values["nama"];
                $_SESSION["user"]["email"] = $values["email"];
            }
            Helper::flash("success", "Data pengguna berhasil diperbarui.");
            Helper::redirect("user/index");
        } catch (Throwable $e) {
            if (Database::isDuplicate($e)) {
                $errors["email"] = "Email sudah dipakai pengguna lain.";
            } else {
                error_log($e->getMessage());
                $errors["_umum"] = "Terjadi kesalahan saat memperbarui data.";
            }
        }
    }
}
?>
<h2>Ubah Pengguna</h2>
<?php buatFormUser("Perbarui", $values, $errors, false)->displayForm(); ?>
<p><a href="<?= Helper::e(Helper::url("user/index")) ?>">&laquo; Kembali ke daftar</a></p>
