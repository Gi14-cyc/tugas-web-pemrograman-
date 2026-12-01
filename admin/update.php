<?php
require_once "../config/koneksi.php";

$id    = $_POST['id'];
$nama  = $_POST['nama'];
$email = $_POST['email'];
$role  = $_POST['role'];

$password = $_POST['password'] ?? '';

// Jika field password diisi, ikut update password
if($password !== ''){

    if(strlen($password) < 6){
        echo "<script>alert('Password minimal 6 karakter'); window.history.back();</script>";
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($koneksi,
    "UPDATE users
    SET
    nama='$nama',
    email='$email',
    role='$role',
    password='$hash'
    WHERE id='$id'");

} else {
    // Password tidak diisi -> biarkan password lama
    mysqli_query($koneksi,
    "UPDATE users
    SET
    nama='$nama',
    email='$email',
    role='$role'
    WHERE id='$id'");
}

header("Location:user.php?pesan=edit");
?>