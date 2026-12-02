<?php
session_start();
require_once "../config/koneksi.php";
if (!isset($_SESSION['role'])) {
    redirect("auth/login.php");
}
if ($_SESSION['role'] != 'ketua') {
    redirect("admin/index.php");
}

/* HITUNG TOTAL ARTIKEL */
$artikel = mysqli_query($koneksi, "SELECT COUNT(*) as total_artikel FROM artikel");
$total_artikel = mysqli_fetch_assoc($artikel);

/* HITUNG TOTAL KATEGORI */
$kategori = mysqli_query($koneksi, "SELECT COUNT(*) as total_kategori FROM kategori");
$total_kategori = mysqli_fetch_assoc($kategori);

/* HITUNG TOTAL KOMENTAR */
$totalKomentar = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM komentar")
);

/* HITUNG TOTAL USER */
$totalUser = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM users")
);

include "header.php";
include "sidebar.php";
?>

<h2 class="dashboard-judul">DASHBOARD KETUA</h2>
<hr class="dashboard-hr">
<div class="row g-4">

    <!-- TOTAL ARTIKEL -->
    <div class="col-md-3">
        <div class="card card-3d-coklat border-0">
            <div class="card-body">
                <h5>Total Artikel</h5>
                <h2><?= $total_artikel['total_artikel']; ?></h2>
            </div>
        </div>
    </div>

    <!-- TOTAL KATEGORI -->
    <div class="col-md-3">
        <div class="card card-3d-coklat border-0">
            <div class="card-body">
                <h5>Total Kategori</h5>
                <h2><?= $total_kategori['total_kategori']; ?></h2>
            </div>
        </div>
    </div>

    <!-- TOTAL KOMENTAR -->
    <div class="col-md-3">
        <div class="card card-3d-coklat border-0">
            <div class="card-body">
                <h5>Total Komentar</h5>
                <h2><?= $totalKomentar; ?></h2>
            </div>
        </div>
    </div>

    <!-- TOTAL USER -->
    <div class="col-md-3">
        <div class="card card-3d-coklat border-0">
            <div class="card-body">
                <h5>Total User</h5>
                <h2><?= $totalUser; ?></h2>
            </div>
        </div>
    </div>

</div>

<?php include "footer.php"; ?>