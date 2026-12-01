<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tugasportalberita_db";   // ← diperbaiki: titik jadi underscore
//$db   = "newsportal_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
?>

//<?php
$host = "localhost"; // Fungsi: Menyimpan alamat host server database; Tujuan: Menentukan lokasi server MySQL yang akan dihubungi (lokal)
$user = "root"; // Fungsi: Menyimpan nama pengguna database; Tujuan: Memberikan kredensial user untuk masuk ke MySQL
$pass = ""; // Fungsi: Menyimpan kata sandi database; Tujuan: Memberikan kredensial password (kosong pada konfigurasi default lokal)
$db   = "tugasportalberita_db";   // ← diperbaiki: titik jadi underscore // Fungsi: Menyimpan nama database aktif yang digunakan; Tujuan: Menentukan database tujuan koneksi portal berita
//$db   = "newsportal_db"; // Fungsi: Baris nama database lama yang dinonaktifkan; Tujuan: Menyimpan catatan nama database sebelumnya tanpa menjalankannya

$koneksi = mysqli_connect($host, $user, $pass, $db); // Fungsi: Membuka koneksi ke server dan database MySQL; Tujuan: Membuat objek koneksi ($koneksi) untuk menjalankan query di file lain
if (!$koneksi) { // Fungsi: Mengecek apakah proses koneksi ke database gagal; Tujuan: Menangani kondisi ketika MySQL tidak dapat terhubung
    die("Koneksi database gagal : " . mysqli_connect_error()); // Fungsi: Menghentikan eksekusi skrip dan mencetak pesan error koneksi; Tujuan: Memberi informasi penyebab kegagalan koneksi database
}
// Fungsi: Menutup blok logika koneksi PHP sebelum tag penutup; Tujuan: Memastikan tidak ada output atau komentar di luar tag penutup PHP
?>//