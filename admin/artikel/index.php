<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "../../config/koneksi.php";
if (!isset($_SESSION['role'])) {
    redirect("auth/login.php");
}

$query = mysqli_query(
    $koneksi,
    "SELECT artikel.*,
    kategori.nama_kategori,
    users.nama
    FROM artikel
    LEFT JOIN kategori
    ON artikel.kategori_id = kategori.id
    LEFT JOIN users
    ON artikel.user_id = users.id
    ORDER BY artikel.id DESC"
);

include "../header.php";
include "../sidebar.php";
?>

<style>
    @media (max-width: 576px) {

        .kelola-table th,
        .kelola-table td {
            font-size: 0.85rem;
            padding: 0.5rem;
            vertical-align: middle;
        }

        .kelola-table .thumb-artikel {
            width: 68px !important;
            height: auto;
            object-fit: cover;
        }
    }
</style>

<div class="container-fluid">
    <h2 class="dashboard-judul">ARTIKEL</h2>
    <hr class="dashboard-hr">
    <a href="<?= htmlspecialchars(base_url('admin/artikel/tambah.php'), ENT_QUOTES, 'UTF-8'); ?>"
        class="btn btn-3d-glossy btn-3d-coklat mb-3">
        Tambah Artikel
    </a>

    <div class="card kelola-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped kelola-table mb-0 align-middle">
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
                        while ($row = mysqli_fetch_assoc($query)):
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <img src="<?= htmlspecialchars(upload_url($row['thumbnail']), ENT_QUOTES, 'UTF-8'); ?>"
                                        alt="<?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8'); ?>" width="100"
                                        class="thumb-artikel rounded">
                                </td>
                                <td style="min-width: 160px; overflow-wrap: break-word;">
                                    <?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td><?= htmlspecialchars($row['nama_kategori'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?= htmlspecialchars($row['nama'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="text-nowrap"><?= htmlspecialchars($row['tanggal'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">

                                        <a href="<?= htmlspecialchars(base_url('admin/artikel/edit.php?id=' . (int) $row['id']), ENT_QUOTES, 'UTF-8'); ?>"
                                            class="btn btn-3d-glossy btn-3d-edit btn-sm">
                                            Edit
                                        </a>


                                        <a href="<?= htmlspecialchars(base_url('admin/artikel/hapus.php?id=' . (int) $row['id']), ENT_QUOTES, 'UTF-8'); ?>"
                                            class="btn btn-3d-glossy btn-3d-hapus btn-sm"
                                            onclick="return confirm('Yakin hapus artikel?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>