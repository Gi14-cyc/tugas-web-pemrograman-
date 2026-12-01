<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}
require_once "../config/koneksi.php";

/* HITUNG TOTAL ARTIKEL */
$artikel = mysqli_query($koneksi, "SELECT COUNT(*) as total_artikel FROM artikel");
$total_artikel = mysqli_fetch_assoc($artikel);

/* HITUNG TOTAL KATEGORI */
$kategori = mysqli_query($koneksi, "SELECT COUNT(*) as total_kategori FROM kategori");
$total_kategori = mysqli_fetch_assoc($kategori);

include "header.php";
include "sidebar.php";
?>

<h2 class="dashboard-judul">Dashboard Admin Portal Berita</h2>
<hr class="dashboard-hr">
<div class="row g-4">

    <div class="col-md-4">
        <div class="card card-3d-coklat border-0">
            <div class="card-body">
                <h5>Total Artikel</h5>
                <h2><?= $total_artikel['total_artikel']; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-3d-coklat border-0">
            <div class="card-body">
                <h5>Total Kategori</h5>
                <h2><?= $total_kategori['total_kategori']; ?></h2>
            </div>
        </div>
    </div>

</div>

<?php include "footer.php"; ?>