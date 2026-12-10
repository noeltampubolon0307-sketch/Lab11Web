<?php
// Login: ambil user berdasarkan email, lalu periksa password dengan password_verify().
if (Auth::check()) {
    Helper::redirect("dashboard/index");
}

$values = ["email" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $values   = ["email" => $email];

    if (!Helper::csrfValid()) {
        $errors["_umum"] = "Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.";
    } else {
        try {
            $db   = new Database();
            $user = $db->findUserByEmail($email);

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);          // cegah session fixation
                $_SESSION["user"] = [                  // jangan simpan password/hash ke session
                    "id"    => (int) $user["id"],
                    "nama"  => $user["nama"],
                    "email" => $user["email"],
                    "role"  => $user["role"],
                ];
                Helper::flash("success", "Login berhasil. Selamat datang, " . $user["nama"] . ".");
                Helper::redirect("dashboard/index");
            }
            // Pesan umum: tidak membocorkan apakah email tertentu terdaftar
            $errors["_umum"] = "Email atau password tidak sesuai.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors["_umum"] = "Terjadi kesalahan saat login.";
        }
    }
}

$form = new Form("", "Login");
$form->addHidden("csrf_token", Helper::csrfToken());
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("password", "Password", "password", [], ["required" => true]);
$form->setValues($values);
$form->setErrors($errors);
?>
<h2>Login</h2>
<?php $form->displayForm(); ?>
<p><a href="<?= Helper::e(Helper::url("auth/register")) ?>">Belum punya akun? Registrasi</a></p>
