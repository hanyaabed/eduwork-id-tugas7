<?php
// Ambil data dari form
$nama = $_POST['nama'];
$harga = $_POST['harga'];
$deskripsi = $_POST['deskripsi'];

// Tampilkan hasil input
echo "<h2>Produk Baru Ditambahkan</h2>";
echo "Nama Produk: " . $nama . "<br>";
echo "Harga: Rp " . number_format($harga, 0, ',', '.') . "<br>";
echo "Deskripsi: " . $deskripsi . "<br>";

// Contoh logika sederhana pakai if-else
if ($harga > 100000) {
    echo "Kategori: Produk Premium";
} else {
    echo "Kategori: Produk Ekonomis";
}
?>

<br><a href="tambah_produk.html"><button>Kembali</button></a>