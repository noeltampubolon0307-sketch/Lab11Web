<?php
// Halaman penerima POST: validasi di server, lalu tampilkan data dengan escaping HTML.
require_once __DIR__ . '/form_definisi.php';

function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

/** Mengambil input string; jika dimanipulasi menjadi array, dianggap kosong. */
function ambil($key)
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_input.php');
    exit;
}

$opsi = opsiForm();

$hobi = $_POST['hobi'] ?? [];
$hobi = is_array($hobi) ? array_values(array_filter($hobi, 'is_string')) : [];

$data = [
    'nama'          => ambil('nama'),
    'email'         => ambil('email'),
    'tgl_lahir'     => ambil('tgl_lahir'),
    'jenis_kelamin' => ambil('jenis_kelamin'),
    'agama'         => ambil('agama'),
    'hobi'          => $hobi,   // selalu ada di array agar form tidak kembali ke nilai default
    'alamat'        => ambil('alamat'),
];
$pass = ambil('pass');

$errors = [];
if ($data['nama'] === '') {
    $errors['nama'] = 'Nama wajib diisi.';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Format email tidak valid.';
}
if (strlen($pass) < 6) {
    $errors['pass'] = 'Password minimal 6 karakter (isi kembali password Anda).';
}
$tgl = DateTime::createFromFormat('Y-m-d', $data['tgl_lahir']);
if (!$tgl || $tgl->format('Y-m-d') !== $data['tgl_lahir'] || $data['tgl_lahir'] > date('Y-m-d')) {
    $errors['tgl_lahir'] = 'Tanggal lahir tidak valid.';
}
if (!array_key_exists($data['jenis_kelamin'], $opsi['jenis_kelamin'])) {
    $errors['jenis_kelamin'] = 'Pilih jenis kelamin.';
}
if (!array_key_exists($data['agama'], $opsi['agama'])) {
    $errors['agama'] = 'Pilihan agama tidak valid.';
}
if (count($data['hobi']) === 0) {
    $errors['hobi'] = 'Pilih minimal satu hobi.';
} elseif (array_diff($data['hobi'], array_keys($opsi['hobi']))) {
    $errors['hobi'] = 'Terdapat pilihan hobi yang tidak valid.';
}
if ($data['alamat'] === '') {
    $errors['alamat'] = 'Alamat wajib diisi.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Input</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
<?php if ($errors): ?>
    <h2>Data belum valid</h2>
    <div class="alert alert-error">Periksa kembali isian Anda. Data yang sudah diisi tetap dipertahankan.</div>
    <?php buatForm($data, $errors)->displayForm(); ?>
<?php else: ?>
    <h2>Data berhasil diterima</h2>
    <table>
        <tr><th>Nama</th><td><?= e($data['nama']) ?></td></tr>
        <tr><th>Email</th><td><?= e($data['email']) ?></td></tr>
        <tr><th>Password</th><td>******** (tidak ditampilkan)</td></tr>
        <tr><th>Tanggal Lahir</th><td><?= e($tgl->format('d-m-Y')) ?></td></tr>
        <tr><th>Jenis Kelamin</th><td><?= e($opsi['jenis_kelamin'][$data['jenis_kelamin']]) ?></td></tr>
        <tr><th>Agama</th><td><?= e($data['agama']) ?></td></tr>
        <tr><th>Hobi</th><td><?= e(implode(', ', $data['hobi'])) ?></td></tr>
        <tr><th>Alamat</th><td><?= nl2br(e($data['alamat'])) ?></td></tr>
    </table>
    <a class="btn" href="form_input.php">Isi form lagi</a>
<?php endif; ?>
</div>
</body>
</html>
