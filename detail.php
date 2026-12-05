<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

include "config/koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;


if (isset($_POST['like_komentar'])) {
    $id_komentar_like = (int) $_POST['id_komentar_like'];


    if (empty($_SESSION['liked_komentar'][$id_komentar_like])) {


        mysqli_query(
            $koneksi,
            "UPDATE komentar SET jumlah_like = jumlah_like + 1 WHERE id='$id_komentar_like' AND artikel_id='$id'"
        );


        $_SESSION['liked_komentar'][$id_komentar_like] = true;
    }

    header("Location: " . base_url("detail.php?id=" . $id) . "#komentar-" . $id_komentar_like);
    exit;
}

include "includes/header.php";
include "includes/navbar.php";

$query = mysqli_query(
    $koneksi,
    "SELECT artikel.*,
kategori.nama_kategori,
users.nama
FROM artikel
LEFT JOIN kategori ON artikel.kategori_id = kategori.id
LEFT JOIN users ON artikel.user_id = users.id
WHERE artikel.id='$id'"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<div class='container mt-5'>";
    echo "<div class='alert alert-danger'>Artikel tidak ditemukan!</div>";
    echo "<a href='" . htmlspecialchars(base_url('index.php'), ENT_QUOTES, 'UTF-8') . "' class='btn btn-outline-dark'>Kembali ke Beranda</a>";
    echo "</div>";
    include "includes/footer.php";
    exit;
}

if (isset($_POST['kirim'])) {
    $nama = htmlspecialchars(trim($_POST['nama']), ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8');
    $isiKomentar = htmlspecialchars(trim($_POST['komentar']), ENT_QUOTES, 'UTF-8');
    $parent_id = (!empty($_POST['parent_id'])) ? (int) $_POST['parent_id'] : null;

    if ($parent_id !== null) {
        mysqli_query(
            $koneksi,
            "INSERT INTO komentar
            (artikel_id, parent_id, nama, email, komentar)
            VALUES
            ('$id', '$parent_id', '$nama', '$email', '$isiKomentar')"
        );
    } else {
        mysqli_query(
            $koneksi,
            "INSERT INTO komentar
            (artikel_id, nama, email, komentar)
            VALUES
            ('$id', '$nama', '$email', '$isiKomentar')"
        );
    }

    echo "
    <div class='container mt-3'>
        <div class='alert alert-success'>
            Komentar berhasil dikirim
        </div>
    </div>
    ";
}

$komentar = mysqli_query(
    $koneksi,
    "SELECT * FROM komentar
WHERE artikel_id='$id' AND parent_id IS NULL
ORDER BY id DESC"
);

$balasan_per_induk = [];
$query_balasan = mysqli_query(
    $koneksi,
    "SELECT * FROM komentar
WHERE artikel_id='$id' AND parent_id IS NOT NULL
ORDER BY id ASC"
);

while ($b = mysqli_fetch_assoc($query_balasan)) {
    $balasan_per_induk[$b['parent_id']][] = $b;
}
?>

<style>
    .detail-thumb {
        width: 100%;
        height: 240px;
        object-fit: cover;
    }

    @media (min-width: 768px) {
        .detail-thumb {
            height: 500px;
        }
    }
</style>

<div class="container mt-5 mb-5">
    <h1 class="mb-3"><?= htmlspecialchars($data['judul'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <hr class="mb-4">

    <span class="badge bg-warning text-dark px-3 py-2">
        <?= htmlspecialchars($data['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
    </span>

    <p class="mt-2 text-muted">
        Oleh : <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8'); ?>
        |
        <?= htmlspecialchars(date('d M Y', strtotime($data['tanggal'])), ENT_QUOTES, 'UTF-8'); ?>
    </p>

    <img src="<?= htmlspecialchars(upload_url($data['thumbnail']), ENT_QUOTES, 'UTF-8'); ?>"
        alt="<?= htmlspecialchars($data['judul'], ENT_QUOTES, 'UTF-8'); ?>"
        class="img-fluid rounded-3 shadow-sm detail-thumb">

    <div class="mt-4 fs-6" style="line-height: 1.8;">
        <?= nl2br(htmlspecialchars($data['isi_berita'], ENT_QUOTES, 'UTF-8')); ?>
    </div>

    <div class="mt-4">
        <a href="<?= htmlspecialchars(base_url('index.php'), ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-dark">
            ← Kembali ke Beranda
        </a>
    </div>

    <hr class="my-5">
    <h3 class="mb-3">Tulis Komentar</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Komentar</label>
            <textarea name="komentar" class="form-control" rows="4" required></textarea>
        </div>
        <button type="submit" name="kirim" class="btn btn-dark px-4">
            Kirim Komentar
        </button>
    </form>

    <hr class="my-5">
    <h3 class="mb-4">Komentar Pembaca</h3>

    <?php while ($k = mysqli_fetch_assoc($komentar)): ?>
        <div class="card mb-3 shadow-sm" id="komentar-<?= (int) $k['id']; ?>">
            <div class="card-body">
                <h6 class="fw-bold mb-1"><?= htmlspecialchars($k['nama'], ENT_QUOTES, 'UTF-8'); ?></h6>
                <small class="text-muted">
                    <?= htmlspecialchars(date('d F Y H:i', strtotime($k['tanggal'])), ENT_QUOTES, 'UTF-8'); ?>
                </small>
                <p class="mt-2 mb-3"><?= nl2br(htmlspecialchars($k['komentar'], ENT_QUOTES, 'UTF-8')); ?></p>

                <div class="d-flex align-items-center gap-2">

                    <?php $sudah_like = !empty($_SESSION['liked_komentar'][$k['id']]); ?>

                    <form method="POST" class="d-inline">
                        <input type="hidden" name="id_komentar_like" value="<?= (int) $k['id']; ?>">

                        <button type="submit" name="like_komentar" <?= $sudah_like ? 'disabled' : ''; ?>
                            class="btn btn-sm btn-heart <?= $sudah_like ? 'is-liked' : ''; ?>">
                            <span><?= $sudah_like ? '♥' : '♡'; ?></span>
                            <span><?= (int) $k['jumlah_like']; ?></span>
                        </button>
                    </form>

                    <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="collapse"
                        data-bs-target="#form-balas-<?= (int) $k['id']; ?>">
                        Balas
                    </button>
                </div>

                <div class="collapse mt-3" id="form-balas-<?= (int) $k['id']; ?>">
                    <div class="border rounded-3 p-3 bg-light">
                        <form method="POST">
                            <input type="hidden" name="parent_id" value="<?= (int) $k['id']; ?>">
                            <div class="mb-2">
                                <label class="form-label small">Nama</label>
                                <input type="text" name="nama" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Email</label>
                                <input type="email" name="email" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Balasan</label>
                                <textarea name="komentar" class="form-control form-control-sm" rows="2" required></textarea>
                            </div>
                            <button type="submit" name="kirim" class="btn btn-dark btn-sm px-3">
                                Kirim Balasan
                            </button>
                        </form>
                    </div>
                </div>

                <?php if (!empty($balasan_per_induk[$k['id']])): ?>
                    <div class="mt-3 ms-2 ms-md-4 ps-2 ps-md-3 border-start border-2">
                        <?php foreach ($balasan_per_induk[$k['id']] as $b): ?>

                            <?php $sudah_like_balasan = !empty($_SESSION['liked_komentar'][$b['id']]); ?>

                            <div class="card mb-2 border-0 bg-light" id="komentar-<?= (int) $b['id']; ?>">
                                <div class="card-body py-2 px-3">
                                    <h6 class="fw-bold mb-0 small"><?= htmlspecialchars($b['nama'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                    <small class="text-muted" style="font-size: 0.78rem;">
                                        <?= htmlspecialchars(date('d F Y H:i', strtotime($b['tanggal'])), ENT_QUOTES, 'UTF-8'); ?>
                                    </small>
                                    <p class="mt-1 mb-2 small"><?= nl2br(htmlspecialchars($b['komentar'], ENT_QUOTES, 'UTF-8')); ?>
                                    </p>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id_komentar_like" value="<?= (int) $b['id']; ?>">
                                        <button type="submit" name="like_komentar" <?= $sudah_like_balasan ? 'disabled' : ''; ?>
                                            class="btn btn-sm btn-heart py-0 px-2 <?= $sudah_like_balasan ? 'is-liked' : ''; ?>"
                                            style="font-size: 0.78rem;">
                                            <span><?= $sudah_like_balasan ? '♥' : '♡'; ?></span>
                                            <span><?= (int) $b['jumlah_like']; ?></span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include "includes/footer.php"; ?>[cite: 1]