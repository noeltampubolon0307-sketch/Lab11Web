<?php
// Definisi form dipakai bersama oleh form_input.php (menampilkan) dan terima.php (memvalidasi).
require_once __DIR__ . '/class/Form.php';

function opsiForm()
{
    return [
        "jenis_kelamin" => ["L" => "Laki-laki", "P" => "Perempuan"],
        "agama" => [
            "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
            "Hindu" => "Hindu", "Budha" => "Budha",
        ],
        "hobi" => ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"],
    ];
}

function buatForm(array $values = [], array $errors = [])
{
    $opsi = opsiForm();
    $form = new Form("terima.php", "Simpan Data");

    $form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "placeholder" => "Nama sesuai KTM"]);
    $form->addField("email", "Email", "email", [], ["required" => true]);
    $form->addField("pass", "Password", "password", [], ["required" => true, "placeholder" => "Minimal 6 karakter"]);
    // (1) field tanggal lahir dengan input type date
    $form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
    $form->addField("jenis_kelamin", "Jenis Kelamin", "radio", $opsi["jenis_kelamin"], ["required" => true]);
    // (3) nilai default pada select, checkbox, dan textarea
    $form->addField("agama", "Agama", "select", $opsi["agama"], ["required" => true, "default" => "Islam"]);
    $form->addField("hobi", "Hobi", "checkbox", $opsi["hobi"], ["default" => ["Coding"]]);
    $form->addField("alamat", "Alamat Lengkap", "textarea", [], ["required" => true, "default" => "Jakarta, Indonesia"]);

    if ($values) {
        $form->setValues($values);
    }
    if ($errors) {
        $form->setErrors($errors);
    }
    return $form;
}
