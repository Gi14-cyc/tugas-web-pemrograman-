<?php
require_once __DIR__ . '/config.php';

// Deteksi otomatis: localhost = XAMPP/Laragon, selain itu = hosting
$server_name = $_SERVER['SERVER_NAME'] ?? 'localhost';
$is_local = in_array($server_name, ['localhost', '127.0.0.1', '::1'], true);

if ($is_local) {
    // ===== LOCALHOST =====
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "tugasportalberita_db";
} else {
    // ===== INFINITYFREE =====
    // Lihat di: Client Area > Hosting Account > MySQL Databases
    $host = "sql301.infinityfree.com";   // MySQL Hostname
    $user = "if0_43583641";              // MySQL Username
    $pass = "Yu5t1k49911";     // Password akun hosting (vPanel)
    $db = "if0_43583641_tugasportalberita";   // MySQL DB Name (lengkap dengan prefix)
}

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal : " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");
