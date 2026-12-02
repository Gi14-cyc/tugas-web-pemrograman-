<?php
date_default_timezone_set('Asia/Jakarta');

include "config/koneksi.php";
include "includes/header.php";
include "includes/navbar.php";

$id_kategori = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$kategori = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT * FROM kategori WHERE id='$id_kategori'"
    )
);

$nama_kategori_tampil = $kategori ? $kategori['nama_kategori'] : 'Tidak Ditemukan';

$keyword = '';
if (isset($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
}
$keyword_sql = mysqli_real_escape_string($koneksi, $keyword);

$limit = 6;

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$total_data = mysqli_num_rows(
    mysqli_query(
        $koneksi,
        "SELECT id FROM artikel
    WHERE kategori_id='$id_kategori'
    AND judul LIKE '%$keyword_sql%'"
    )
);

$total_page = ceil($total_data / $limit);

$artikel = mysqli_query(
    $koneksi,
    "SELECT artikel.*,
kategori.nama_kategori,
users.nama
FROM artikel
LEFT JOIN kategori ON artikel.kategori_id = kategori.id
LEFT JOIN users ON artikel.user_id = users.id
WHERE artikel.kategori_id='$id_kategori'
AND artikel.judul LIKE '%$keyword_sql%'
ORDER BY artikel.id DESC
LIMIT $offset, $limit"
);
?>

<div class="container mt-5">
    <h2 class="mb-3">
        Kategori : <?= htmlspecialchars($nama_kategori_tampil); ?>
    </h2>
    <hr class="mb-4">

    <form method="GET" action="<?= base_url('kategori.php'); ?>">
        <input type="hidden" name="id" value="<?= $id_kategori; ?>">
        <div class="input-group mb-4">
            <input type="text" name="keyword" class="form-control" placeholder="Cari artikel..."
                value="<?= htmlspecialchars($keyword); ?>">
            <button class="btn btn-dark px-4">Cari</button>
        </div>
    </form>

    <div class="row">
        <?php if (mysqli_num_rows($artikel) == 0): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    Tidak ada artikel yang ditemukan.
                </div>
            </div>
        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($artikel)): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= upload_url($row['thumbnail']); ?>" class="card-img-top"
                            style="height:220px; object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <div>
                                <span class="badge bg-warning text-dark">
                                    <?= htmlspecialchars($row['nama_kategori']); ?>
                                </span>
                                <h5 class="mt-2"><?= htmlspecialchars($row['judul']); ?></h5>
                                <small class="text-muted">
                                    <?= htmlspecialchars($row['nama']); ?>
                                </small>
                                <p class="mt-2 text-secondary">
                                    <?= substr(strip_tags($row['isi_berita']), 0, 100); ?>...
                                </p>
                            </div>
                            <div class="mt-auto pt-2">
                                <a href="<?= base_url('detail.php?id=' . (int) $row['id']); ?>" class="btn btn-outline-dark btn-sm px-3">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

    <?php if ($total_page > 1): ?>
        <nav class="mt-2">
            <ul class="pagination justify-content-center">

                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link"
                            href="<?= base_url('kategori.php?id=' . $id_kategori . '&keyword=' . urlencode($keyword) . '&page=' . ($page - 1)); ?>">
                            Previous
                        </a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_page; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link"
                            href="<?= base_url('kategori.php?id=' . $id_kategori . '&keyword=' . urlencode($keyword) . '&page=' . $i); ?>">
                            <?= $i; ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $total_page): ?>
                    <li class="page-item">
                        <a class="page-link"
                            href="<?= base_url('kategori.php?id=' . $id_kategori . '&keyword=' . urlencode($keyword) . '&page=' . ($page + 1)); ?>">
                            Next
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </nav>
    <?php endif; ?>

    <div class="mt-4 mb-5">
        <a href="<?= base_url('index.php'); ?>" class="btn btn-outline-dark">
            ← Kembali ke Beranda
        </a>
    </div>
</div>

<?php include "includes/footer.php"; ?>