<?php
session_start();
require_once "../../config/koneksi.php";
if (!isset($_SESSION['role'])) {
    redirect("auth/login.php");
}
$data = mysqli_query($koneksi, "SELECT * FROM kategori");
include "../header.php";
include "../sidebar.php";
?>

<div class="container-fluid">
    <h2 class="dashboard-judul">KATEGORI</h2>
    <hr class="dashboard-hr">
    <a href="<?= base_url('admin/kategori/tambah.php'); ?>" class="btn btn-3d-glossy btn-3d-coklat mb-3">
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
                    while ($row = mysqli_fetch_assoc($data)):
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['nama_kategori']; ?></td>
                            <td>
                                <a href="<?= base_url('admin/kategori/edit.php?id=' . (int) $row['id']); ?>"
                                    class="btn btn-3d-glossy btn-3d-edit btn-sm">
                                    Edit
                                </a>
                                <a href="<?= base_url('admin/kategori/hapus.php?id=' . (int) $row['id']); ?>"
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