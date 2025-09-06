<?php
// Ambil data dari form
$nama = trim($_POST['nama']);
$harga = trim($_POST['harga']);
$deskripsi = trim($_POST['deskripsi']);

// Validasi sederhana: pastikan tidak kosong
if (empty($nama) || empty($harga) || empty($deskripsi)) {
    echo "Semua field harus diisi!";
    echo "<a href='tambah_produk.html'><button>Kembali</button></a>";
    exit; // hentikan eksekusi agar tidak lanjut ke query
} else {
    echo "Produk berhasil disimpan.<br>";
    echo "Nama: $nama <br>";
    echo "Harga: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "Deskripsi: $deskripsi <br>";
    echo "<a href='tambah_produk.html'><button>Kembali</button></a>";
}
?>