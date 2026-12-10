<?php
require_once __DIR__ . '/form_definisi.php';
$form = buatForm();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h2>Form Input Mahasiswa</h2>
    <p>Tanda <span class="wajib">*</span> wajib diisi.</p>
    <?php $form->displayForm(); ?>
</div>
</body>
</html>
