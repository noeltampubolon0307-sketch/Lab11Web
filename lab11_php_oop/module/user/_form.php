<?php
// Fungsi bersama untuk form tambah dan ubah (memakai class Form).

function ambilInputUser()
{
    $nama  = $_POST["nama"] ?? "";
    $email = $_POST["email"] ?? "";
    $pass  = $_POST["password"] ?? "";
    return [
        "nama"     => is_string($nama) ? trim($nama) : "",
        "email"    => is_string($email) ? trim($email) : "",
        "password" => is_string($pass) ? $pass : "",   // tidak di-trim dan tidak pernah diisi ulang ke form
    ];
}

// $passwordWajib: true pada Tambah (password wajib), false pada Ubah (kosong = tidak diganti).
function validasiUser(array $v, $passwordWajib = true)
{
    $err = [];
    if ($v["nama"] === "" || mb_strlen($v["nama"]) > 100) {
        $err["nama"] = "Nama wajib diisi (maksimal 100 karakter).";
    }
    if (!filter_var($v["email"], FILTER_VALIDATE_EMAIL) || mb_strlen($v["email"]) > 120) {
        $err["email"] = "Format email tidak valid.";
    }
    $pass = $v["password"] ?? "";
    if (($passwordWajib || $pass !== "") && strlen($pass) < 8) {
        $err["password"] = "Password minimal 8 karakter.";
    }
    return $err;
}

function buatFormUser($submit, array $values, array $errors, $passwordWajib = true)
{
    $form = new Form("", $submit);   // action kosong = kirim ke URL yang sedang dibuka
    $form->addHidden("csrf_token", Helper::csrfToken());
    $form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
    $form->addField("email", "Email", "email", [], ["required" => true]);
    $form->addField("password", $passwordWajib ? "Password" : "Password Baru", "password", [], [
        "required"    => $passwordWajib,
        "placeholder" => $passwordWajib ? "Minimal 8 karakter" : "Kosongkan jika tidak diganti",
    ]);
    unset($values["password"]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}
