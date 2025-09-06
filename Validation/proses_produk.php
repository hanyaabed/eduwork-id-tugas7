<?php
// Koneksi ke database (ubah sesuai konfigurasi kamu)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tokoonline";

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$nama = trim($_POST['nama']);
$harga = trim($_POST['harga']);
$deskripsi = trim($_POST['deskripsi']);

// Validasi sederhana: pastikan tidak kosong
if (empty($nama) || empty($harga) || empty($deskripsi)) {
    echo "Semua field harus diisi!";
    echo "<a href='tambah_produk.html'><button>Kembali</button></a>";
    exit; // hentikan eksekusi agar tidak lanjut ke query
}

// Siapkan query insert
$sql = "INSERT INTO produk (nama, harga, deskripsi) VALUES ('$nama', '$harga', '$deskripsi')";

// Jalankan query
if ($conn->query($sql) === TRUE) {
    echo "Produk berhasil disimpan.<br>";
    echo "Nama: $nama <br>";
    echo "Harga: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "Deskripsi: $deskripsi <br>";
} else {
    echo "Gagal menyimpan: " . $conn->error;
}

// Tutup koneksi
$conn->close();
?>

<a href="tambah_produk.html"><button>Kembali</button></a>