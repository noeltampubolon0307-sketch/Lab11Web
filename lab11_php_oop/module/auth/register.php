<?php
// Registrasi publik: nama, email, password, konfirmasi. Password di-hash sebelum disimpan.
// Role TIDAK ada di form; registerUser() selalu menyimpan role "user".
if (Auth::check()) {
    Helper::redirect("dashboard/index");
}

$values = ["nama" => "", "email" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama       = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
    $email      = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $password   = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $konfirmasi = is_string($_POST["konfirmasi"] ?? null) ? $_POST["konfirmasi"] : "";
    $values     = ["nama" => $nama, "email" => $email];

    if (!Helper::csrfValid()) {
        $errors["_umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } elseif ($nama === "" || mb_strlen($nama) > 100) {
        $errors["nama"] = "Nama wajib diisi (maksimal 100 karakter).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) {
        $errors["email"] = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $errors["password"] = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $errors["konfirmasi"] = "Konfirmasi password tidak sama.";
    } else {
        try {
            $db = new Database();
            if ($db->findUserByEmail($email)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($nama, $email, $hash)) {
                    Helper::flash("success", "Registrasi berhasil. Silakan login.");
                    Helper::redirect("auth/login");
                }
                $errors["_umum"] = "Registrasi gagal.";
            }
        } catch (Throwable $e) {
            if (Database::isDuplicate($e)) {
                $errors["email"] = "Email sudah terdaftar.";
            } else {
                error_log($e->getMessage());
                $errors["_umum"] = "Terjadi kesalahan pada proses registrasi.";
            }
        }
    }
}

$form = new Form("", "Daftar");
$form->addHidden("csrf_token", Helper::csrfToken());
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true, "placeholder" => "Minimal 8 karakter"]);
$form->addField("konfirmasi", "Konfirmasi Password", "password", [], ["required" => true]);
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Registrasi Pengguna</h2>
<?php $form->displayForm(); ?>
<p><a href="<?= Helper::e(Helper::url("auth/login")) ?>">Sudah punya akun? Login</a></p>
