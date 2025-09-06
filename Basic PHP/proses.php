<?php
// Ambil data dari form
$nama = $_POST['nama'];
$umur = $_POST['umur'];

// Tampilkan data
echo "Nama: " . $nama . "<br>";
echo "Umur: " . $umur . "<br>";

// Gunakan if-else untuk menentukan kategori umur
if ($umur >= 18) {
    echo "Status: Dewasa";
} else {
    echo "Status: Belum dewasa";
}

// Contoh operator (tambah)
$umur_next_year = $umur + 1;
echo "<br>Umur tahun depan: " . $umur_next_year;
?>

<br><a href="index.html">
    <button>Kembali</button>
</a>