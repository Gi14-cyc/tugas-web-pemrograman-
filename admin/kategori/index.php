<?php
session_start();
if(!isset($_SESSION['role'])){
    header("Location: ../../auth/login.php");
    exit;
}
require_once "../../config/koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM kategori");
include "../header.php";
include "../sidebar.php";
?>

<div class="container-fluid">
    <h2 class="dashboard-judul">Data Kategori</h2>
    <hr class="dashboard-hr">
    <a href="tambah.php" class="btn btn-3d-glossy btn-3d-coklat mb-3">
        Tambah Kategori
    </a>

    <div class="card kelola-card">
        <div class="card-body">
            <table class="table table-bordered table-striped kelola-table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th width="200">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($data)) :
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama_kategori']; ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['id']; ?>"
                               class="btn btn-3d-glossy btn-3d-edit btn-sm">
                                Edit
                            </a>
                            <a href="hapus.php?id=<?= $row['id']; ?>"
                               class="btn btn-3d-glossy btn-3d-hapus btn-sm"
                               onclick="return confirm('Yakin hapus data?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>