<?php
// Latihan 3 - menguji class Database: read, insert, dan delete (prepared statement)
require_once __DIR__ . '/class/Database.php';

function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

$pesan = '';
$tipe  = '';
$old   = ['nama' => '', 'email' => ''];

try {
    $db = new Database();
} catch (RuntimeException $ex) {
    $db    = null;
    $pesan = $ex->getMessage();
    $tipe  = 'error';
}

if ($db && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = is_string($_POST['aksi'] ?? null) ? $_POST['aksi'] : '';

    if ($aksi === 'tambah') {
        $old['nama']  = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
        $old['email'] = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';

        if ($old['nama'] === '' || !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $pesan = 'Nama wajib diisi dan email harus valid.';
            $tipe  = 'error';
        } else {
            try {
                $db->insertUser($old['nama'], $old['email']);
                $pesan = 'Data berhasil disimpan.';
                $tipe  = 'success';
                $old   = ['nama' => '', 'email' => ''];
            } catch (mysqli_sql_exception $ex) {
                if (Database::isDuplicate($ex)) {
                    $pesan = 'Data gagal disimpan: email sudah terdaftar.';
                } else {
                    error_log($ex->getMessage());
                    $pesan = 'Data gagal disimpan.';
                }
                $tipe = 'error';
            }
        }
    } elseif ($aksi === 'hapus') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false || $id === null) {
            $pesan = 'ID tidak valid.';
            $tipe  = 'error';
        } elseif ($db->deleteUser($id)) {
            $pesan = 'Data berhasil dihapus.';
            $tipe  = 'success';
        } else {
            $pesan = 'Data gagal dihapus (tidak ditemukan).';
            $tipe  = 'error';
        }
    }
}

$users = $db ? $db->getAllUsers() : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan 3 - CRUD dengan class Database</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h2>Latihan 3 - Class Database</h2>

    <?php if ($pesan): ?>
        <div class="alert alert-<?= e($tipe) ?>"><?= e($pesan) ?></div>
    <?php endif; ?>

    <h3>Tambah user</h3>
    <form method="post" action="">
        <input type="hidden" name="aksi" value="tambah">
        <table class="form-table">
            <tr><td class="label">Nama</td><td><input type="text" name="nama" value="<?= e($old['nama']) ?>" required></td></tr>
            <tr><td class="label">Email</td><td><input type="email" name="email" value="<?= e($old['email']) ?>" required></td></tr>
            <tr><td colspan="2"><button type="submit">Simpan</button></td></tr>
        </table>
    </form>
    <p>Uji juga dengan nama yang mengandung tanda kutip, misalnya <code>Budi O'Connor</code>.</p>

    <h3>Data user</h3>
    <table>
        <tr><th>No</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
        <?php if (!$users): ?><tr><td colspan="4">Belum ada data.</td></tr><?php endif; ?>
        <?php foreach ($users as $i => $u): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($u['nama']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td>
                <form method="post" action="" class="inline" onsubmit="return confirm('Hapus data ini?');">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3>Mengapa input tidak boleh digabung langsung ke string SQL?</h3>
    <p>Jika input digabung ke SQL, penyerang dapat menyisipkan perintah SQL sendiri (<strong>SQL injection</strong>).</p>
    <pre><?= e('// RENTAN
$sql = "SELECT * FROM users WHERE email = \'" . $_POST[\'email\'] . "\'";
// Input:  x\' OR \'1\'=\'1   =>  WHERE email = \'x\' OR \'1\'=\'1\'  (seluruh data terbaca)

// AMAN: prepared statement
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);') ?></pre>
    <p>Pada prepared statement, struktur SQL dikirim terpisah dari data. Input selalu diperlakukan sebagai
    <em>nilai</em>, bukan bagian perintah SQL, sehingga tanda kutip dan karakter khusus tidak dapat mengubah query.</p>
</div>
</body>
</html>
