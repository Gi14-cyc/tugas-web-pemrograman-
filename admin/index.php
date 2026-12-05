<?php
session_start();
require_once "../config/koneksi.php";
if (!isset($_SESSION['role'])) {
    redirect("auth/login.php");
}

$roleNormal = strtolower(trim((string) $_SESSION['role']));
$isPenulis = ($roleNormal === 'penulis');


function ambil_field($row, $kandidat, $default = '-')
{
    foreach ($kandidat as $k) {
        if (array_key_exists($k, $row) && $row[$k] !== null && trim((string) $row[$k]) !== '') {
            return trim((string) $row[$k]);
        }
    }
    return $default;
}


$dataArtikel = [];
$qArtikel = mysqli_query($koneksi, "SELECT * FROM artikel ORDER BY id DESC");
if ($qArtikel) {
    while ($row = mysqli_fetch_assoc($qArtikel)) {
        $dataArtikel[] = $row;
    }
}
$totalArtikel = count($dataArtikel);


$dataKategori = [];
$totalKategori = 0;
if (!$isPenulis) {
    $qKategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id DESC");
    if ($qKategori) {
        while ($row = mysqli_fetch_assoc($qKategori)) {
            $dataKategori[] = $row;
        }
    }
    $totalKategori = count($dataKategori);
}


$dataKomentar = [];
$totalKomentar = 0;
if ($isPenulis) {
    $qKomentar = mysqli_query($koneksi, "SELECT * FROM komentar ORDER BY id DESC");
    if ($qKomentar) {
        while ($row = mysqli_fetch_assoc($qKomentar)) {
            $dataKomentar[] = $row;
        }
    }
    $totalKomentar = count($dataKomentar);
}

include "header.php";
include "sidebar.php";
?>

<style>
    .dashboard-stat-card {
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .dashboard-stat-card.aktif {
        outline: 3px solid var(--warna-aksen, #b45309);
        transform: translateY(-2px);
    }

    .hasil-panel {
        display: none;
    }

    .hasil-panel.tampil {
        display: block;
    }
</style>

<?php if ($isPenulis): ?>
    <h2 class="dashboard-judul">DASHBOARD PENULIS</h2>
    <hr class="dashboard-hr">
    <div class="row g-4">


        <div class="col-sm-6 col-md-4">
            <div class="card card-3d-coklat border-0 h-100 dashboard-stat-card" data-target="panel-artikel">
                <div class="card-body">
                    <h5>Total Artikel</h5>
                    <h2 class="mb-0"><?= (int) $totalArtikel; ?></h2>
                    <small class="d-block mt-2 opacity-75">Klik untuk lihat daftar</small>
                </div>
            </div>
        </div>


        <div class="col-sm-6 col-md-4">
            <div class="card card-3d-coklat border-0 h-100 dashboard-stat-card" data-target="panel-komentar">
                <div class="card-body">
                    <h5>Total Komentar</h5>
                    <h2 class="mb-0"><?= (int) $totalKomentar; ?></h2>
                    <small class="d-block mt-2 opacity-75">Klik untuk lihat daftar</small>
                </div>
            </div>
        </div>

    </div>


    <div class="mt-4">


        <div id="panel-artikel" class="hasil-panel card border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong>Rincian Data Artikel (<?= (int) $totalArtikel; ?>)</strong>
                <div class="d-flex gap-2">
                    <a href="<?= htmlspecialchars(base_url('admin/artikel/index.php'), ENT_QUOTES, 'UTF-8'); ?>"
                        class="btn btn-sm btn-warning">Kelola Artikel</a>
                    <button type="button" class="btn btn-sm btn-outline-light tutup-panel">Tutup</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Judul Artikel</th>
                                <th>Status / Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataArtikel)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data artikel.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dataArtikel as $i => $row): ?>
                                    <tr>
                                        <td><?= $i + 1; ?></td>
                                        <td><?= htmlspecialchars(ambil_field($row, ['judul', 'title', 'nama_artikel']), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                        <td><?= htmlspecialchars(ambil_field($row, ['status', 'tanggal', 'created_at']), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div id="panel-komentar" class="hasil-panel card border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong>Rincian Data Komentar (<?= (int) $totalKomentar; ?>)</strong>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-light tutup-panel">Tutup</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama / Pengirim</th>
                                <th>Isi Komentar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataKomentar)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data komentar.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dataKomentar as $i => $row): ?>
                                    <tr>
                                        <td><?= $i + 1; ?></td>
                                        <td><?= htmlspecialchars(ambil_field($row, ['nama', 'nama_pengirim', 'pengirim', 'email']), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                        <td><?= htmlspecialchars(ambil_field($row, ['komentar', 'isi_komentar', 'isi', 'pesan']), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
<?php else: ?>
    <h2 class="dashboard-judul">DASHBOARD</h2>
    <hr class="dashboard-hr">
    <div class="row g-4">


        <div class="col-sm-6 col-md-4">
            <div class="card card-3d-coklat border-0 h-100 dashboard-stat-card" data-target="panel-artikel">
                <div class="card-body">
                    <h5>Total Artikel</h5>
                    <h2 class="mb-0"><?= (int) $totalArtikel; ?></h2>
                    <small class="d-block mt-2 opacity-75">Klik untuk lihat daftar</small>
                </div>
            </div>
        </div>


        <div class="col-sm-6 col-md-4">
            <div class="card card-3d-coklat border-0 h-100 dashboard-stat-card" data-target="panel-kategori">
                <div class="card-body">
                    <h5>Total Kategori</h5>
                    <h2 class="mb-0"><?= (int) $totalKategori; ?></h2>
                    <small class="d-block mt-2 opacity-75">Klik untuk lihat daftar</small>
                </div>
            </div>
        </div>

    </div>


    <div class="mt-4">


        <div id="panel-artikel" class="hasil-panel card border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong>Rincian Data Artikel (<?= (int) $totalArtikel; ?>)</strong>
                <div class="d-flex gap-2">
                    <a href="<?= htmlspecialchars(base_url('admin/artikel/index.php'), ENT_QUOTES, 'UTF-8'); ?>"
                        class="btn btn-sm btn-warning">Kelola Artikel</a>
                    <button type="button" class="btn btn-sm btn-outline-light tutup-panel">Tutup</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Judul Artikel</th>
                                <th>Status / Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataArtikel)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data artikel.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dataArtikel as $i => $row): ?>
                                    <tr>
                                        <td><?= $i + 1; ?></td>
                                        <td><?= htmlspecialchars(ambil_field($row, ['judul', 'title', 'nama_artikel']), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                        <td><?= htmlspecialchars(ambil_field($row, ['status', 'tanggal', 'created_at']), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div id="panel-kategori" class="hasil-panel card border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong>Rincian Data Kategori (<?= (int) $totalKategori; ?>)</strong>
                <div class="d-flex gap-2">
                    <a href="<?= htmlspecialchars(base_url('admin/kategori/index.php'), ENT_QUOTES, 'UTF-8'); ?>"
                        class="btn btn-sm btn-warning">Kelola Kategori</a>
                    <button type="button" class="btn btn-sm btn-outline-light tutup-panel">Tutup</button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($dataKategori)): ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted">Belum ada data kategori.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($dataKategori as $i => $row): ?>
                                    <tr>
                                        <td><?= $i + 1; ?></td>
                                        <td><?= htmlspecialchars(ambil_field($row, ['nama_kategori', 'kategori', 'nama', 'name']), ENT_QUOTES, 'UTF-8'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
<?php endif; ?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const cards = document.querySelectorAll(".dashboard-stat-card");
        const panels = document.querySelectorAll(".hasil-panel");
        const closeButtons = document.querySelectorAll(".tutup-panel");

        cards.forEach(function (card) {
            card.addEventListener("click", function () {
                const targetId = card.getAttribute("data-target");
                const targetPanel = document.getElementById(targetId);
                const sudahAktif = card.classList.contains("aktif");

                cards.forEach(function (c) { c.classList.remove("aktif"); });
                panels.forEach(function (p) { p.classList.remove("tampil"); });

                if (!sudahAktif && targetPanel) {
                    card.classList.add("aktif");
                    targetPanel.classList.add("tampil");
                    targetPanel.scrollIntoView({ behavior: "smooth", block: "nearest" });
                }
            });
        });

        closeButtons.forEach(function (btn) {
            btn.addEventListener("click", function () {
                cards.forEach(function (c) { c.classList.remove("aktif"); });
                panels.forEach(function (p) { p.classList.remove("tampil"); });
            });
        });
    });
</script>

<?php include "footer.php"; ?>