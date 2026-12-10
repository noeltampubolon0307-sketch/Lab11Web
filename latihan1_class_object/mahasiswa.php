<?php
// Latihan 1 - Class dan Object

class Mahasiswa
{
    // private: hanya bisa diubah lewat method milik class
    private $nim;
    private $nama;
    private $programStudi;

    // Constructor: dipanggil otomatis saat object dibuat dengan "new"
    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim          = $nim;
        $this->nama         = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi, ENT_QUOTES, 'UTF-8');
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

// Tiga object dari class yang sama dengan data berbeda
$mhs1 = new Mahasiswa("312510419", "Noel Marihot Tampubolon", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510420", "Rina Pratama", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510421", "Budi Santoso", "Teknik Elektro");

$semua = ["Mahasiswa 1" => $mhs1, "Mahasiswa 2" => $mhs2, "Mahasiswa 3" => $mhs3];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 1 - Class dan Object</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h2>Latihan 1 - Class Mahasiswa</h2>

    <h3>Kondisi awal</h3>
    <?php foreach ($semua as $judul => $mhs): ?>
        <div class="kartu"><strong><?= $judul ?></strong><br><?php $mhs->tampilkanData(); ?></div>
    <?php endforeach; ?>

    <?php $mhs1->ubahProgramStudi("Rekayasa Perangkat Lunak"); ?>

    <h3>Setelah <code>$mhs1->ubahProgramStudi("Rekayasa Perangkat Lunak")</code></h3>
    <?php foreach ($semua as $judul => $mhs): ?>
        <div class="kartu"><strong><?= $judul ?></strong><br><?php $mhs->tampilkanData(); ?></div>
    <?php endforeach; ?>

    <p><strong>Kesimpulan:</strong> hanya Mahasiswa 1 yang berubah. Mahasiswa 2 dan 3 tetap sama, sehingga
    terbukti setiap object bersifat independen (memiliki salinan property sendiri).</p>
</div>
</body>
</html>
