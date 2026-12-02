<?php
session_start();
require_once "../../config/koneksi.php";
if(!isset($_SESSION['role'])){
    redirect("auth/login.php");
}

$query = mysqli_query($koneksi,
"SELECT artikel.*,
kategori.nama_kategori,
users.nama
FROM artikel
LEFT JOIN kategori
ON artikel.kategori_id = kategori.id
LEFT JOIN users
ON artikel.user_id = users.id
ORDER BY artikel.id DESC");

include "../header.php";
include "../sidebar.php";
?>

<div class="container-fluid">
    <h2 class="dashboard-judul">ARTIKEL</h2>
    <hr class="dashboard-hr">
    <a href="<?= base_url('admin/artikel/tambah.php'); ?>" class="btn btn-3d-glossy btn-3d-coklat mb-3">
        Tambah Artikel
    </a>

    <div class="card kelola-card">
        <div class="card-body">
            <table class="table table-bordered table-striped kelola-table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Thumbnail</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)) :
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td>
                            <img src="<?= upload_url($row['thumbnail']); ?>"
                                 width="100"
                                 class="thumb-artikel">
                        </td>
                        <td><?= $row['judul']; ?></td>
                        <td><?= $row['nama_kategori']; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['tanggal']; ?></td>
                        <td>
                            <!-- Tombol Edit -->
                            <a href="<?= base_url('admin/artikel/edit.php?id=' . (int) $row['id']); ?>"
                               class="btn btn-3d-glossy btn-3d-edit btn-sm">
                                Edit
                            </a>
                            
                            <!-- Tombol Hapus -->
                            <a href="<?= base_url('admin/artikel/hapus.php?id=' . (int) $row['id']); ?>"
                               class="btn btn-3d-glossy btn-3d-hapus btn-sm"
                               onclick="return confirm('Yakin hapus artikel?')">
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