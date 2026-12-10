<?php
require_once __DIR__ . "/_form.php";

$values = ["nama" => "", "email" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = ambilInputUser();

    if (!Helper::csrfValid()) {
        $errors["_umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        $errors = validasiUser($values);
    }

    if (!$errors) {
        try {
            $db = new Database();
            $hash = password_hash($values["password"], PASSWORD_DEFAULT);
            $db->insertUser($values["nama"], $values["email"], $hash);
            Helper::flash("success", "Pengguna berhasil ditambahkan.");
            Helper::redirect("user/index");
        } catch (Throwable $e) {
            if (Database::isDuplicate($e)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors["_umum"] = "Terjadi kesalahan saat menyimpan data.";
            }
        }
    }
}
?>
<h2>Tambah Pengguna</h2>
<?php buatFormUser("Simpan", $values, $errors)->displayForm(); ?>
<p><a href="<?= Helper::e(Helper::url("user/index")) ?>">&laquo; Kembali ke daftar</a></p>
