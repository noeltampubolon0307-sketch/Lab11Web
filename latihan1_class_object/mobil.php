<?php
// Praktik 2.2 - class Mobil
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Class Mobil</title><link rel="stylesheet" href="style.css"></head>
<body><div class="wrap">
<h2>Praktik Class Mobil</h2>
<h3>Mobil pertama</h3>
<div class="kartu"><?php $mobilA->tampilkanInfo(); ?></div>
<?php $mobilA->gantiWarna("Merah"); ?>
<h3>Mobil pertama setelah ganti warna</h3>
<div class="kartu"><?php $mobilA->tampilkanInfo(); ?></div>
<h3>Mobil kedua (tidak ikut berubah)</h3>
<div class="kartu"><?php $mobilB->tampilkanInfo(); ?></div>
</div></body>
</html>
