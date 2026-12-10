<?php
require_once __DIR__ . '/class/Database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Uji Koneksi</title><link rel="stylesheet" href="style.css"></head>
<body><div class="wrap">
<h2>Uji Koneksi Database</h2>
<?php
try {
    $db = new Database();
    echo '<div class="alert alert-success">Koneksi database berhasil.</div>';
    $db->close();
} catch (RuntimeException $e) {
    echo '<div class="alert alert-error">' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>';
}
?>
<a class="btn" href="user.php">Lanjut ke CRUD user</a>
</div></body>
</html>
