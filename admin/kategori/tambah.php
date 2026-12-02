<?php
session_start();
require_once "../../config/koneksi.php";
if(!isset($_SESSION['role'])){
    redirect("auth/login.php");
}

if(isset($_POST['simpan'])){
    $nama = $_POST['nama_kategori'];
    mysqli_query($koneksi,
    "INSERT INTO kategori(nama_kategori)
    VALUES('$nama')");
    redirect("admin/kategori/index.php");
}

include "../header.php";
include "../sidebar.php";
?>

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-body">
            <h3>Tambah Kategori</h3>
            <hr>
            <form method="POST">
                <div class="mb-3">
                    <label>Nama Kategori</label>
                    <input type="text"
                           name="nama_kategori"
                           class="form-control"
                           required>
                </div>
                <button type="submit"
                        name="simpan"
                        class="btn btn-primary">
                    Simpan
                </button>
                <a href="<?= base_url('admin/kategori/index.php'); ?>"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>