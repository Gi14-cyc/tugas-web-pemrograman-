<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION['role'])) {
    redirect("auth/login.php");
}

if ($_SESSION['role'] != 'ketua') {
    redirect("admin/index.php");
}

include "header.php";
include "sidebar.php";

$user = mysqli_query(
    $koneksi,
    "SELECT * FROM users
ORDER BY id DESC"
);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="dashboard-judul mb-0">KELOLA USER</h2>
    <button class="btn btn-3d-glossy btn-3d-coklat" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah User
    </button>
</div>
<hr class="dashboard-hr">

<!-- Pesan Notifikasi -->
<?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-success">
        Data user berhasil <?= htmlspecialchars($_GET['pesan']); ?>
    </div>
<?php endif; ?>

<!-- Tabel User -->
<div class="card kelola-card border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped kelola-table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($u = mysqli_fetch_assoc($user)):
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($u['nama']); ?></td>
                            <td><?= htmlspecialchars($u['email']); ?></td>
                            <td>
                                <?php if ($u['role'] == 'ketua') { ?>
                                    <!-- KETUA: Coklat Tua -->
                                    <span class="badge" style="background-color: #4b2613; color: #fffaf5;">Ketua</span>
                                <?php } elseif ($u['role'] == 'admin') { ?>
                                    <!-- ADMIN: Coklat Medium -->
                                    <span class="badge" style="background-color: #8b5a2b; color: #ffffff;">Admin</span>
                                <?php } else { ?>
                                    <!-- PENULIS: Coklat Susu Muda -->
                                    <span class="badge" style="background-color: #e7d3be; color: #4b2613; border: 1px solid #4b2613;">Penulis</span>
                                <?php } ?>
                            </td>
                            <td>
                                <button class="btn btn-3d-glossy btn-3d-edit btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#edit<?= $u['id']; ?>">
                                    Edit
                                </button>
                                <a href="<?= base_url('admin/hapus.php?id=' . (int) $u['id']); ?>" class="btn btn-3d-glossy btn-3d-hapus btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus user ini?')">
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

<!-- ======================================================= -->
<!-- MODAL EDIT (DI LUAR TABEL)                              -->
<!-- ======================================================= -->
<?php 
mysqli_data_seek($user, 0); 
while ($u = mysqli_fetch_assoc($user)): 
?>
    <div class="modal fade" id="edit<?= $u['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('admin/update.php'); ?>" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">EDIT USER</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" value="<?= $u['id']; ?>">

                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="nama" value="<?= htmlspecialchars($u['nama']); ?>"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($u['email']); ?>"
                                class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" class="form-select">
                                <option value="admin" <?= ($u['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                <option value="ketua" <?= ($u['role'] == 'ketua') ? 'selected' : ''; ?>>Ketua</option>
                                <option value="penulis" <?= ($u['role'] == 'penulis') ? 'selected' : ''; ?>>Penulis</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Password Baru</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Kosongkan jika tidak ingin mengganti password">
                            <small class="text-muted">
                                Minimal 6 karakter.
                                Kosongkan jika tidak ingin mengganti password.
                            </small>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-3d-glossy btn-3d-coklat">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endwhile; ?>

<!-- MODAL TAMBAH USER -->
<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('admin/simpan.php'); ?>" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">TAMBAH USER</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-select">
                            <option value="admin">Admin</option>
                            <option value="ketua">Ketua</option>
                            <option value="penulis">Penulis</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-3d-glossy btn-3d-coklat">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "footer.php"; ?> 