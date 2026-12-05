<?php
date_default_timezone_set('Asia/Jakarta');

include "config/koneksi.php";
include "includes/header.php";
include "includes/navbar.php";

function waktu_lalu($datetime)
{
    $selisih = time() - strtotime($datetime);

    if ($selisih < 0) {
        return "Baru saja";
    }

    if ($selisih < 60) {
        return $selisih . " detik yang lalu";
    } elseif ($selisih < 3600) {
        return floor($selisih / 60) . " menit yang lalu";
    } elseif ($selisih < 86400) {
        return floor($selisih / 3600) . " jam yang lalu";
    } elseif ($selisih < 604800) {
        return floor($selisih / 86400) . " hari yang lalu";
    } elseif ($selisih < 2592000) {
        return floor($selisih / 604800) . " minggu yang lalu";
    } elseif ($selisih < 31536000) {
        return floor($selisih / 2592000) . " bulan yang lalu";
    } else {
        return floor($selisih / 31536000) . " tahun yang lalu";
    }
}

function cuplikan_teks($teks, $panjang)
{
    $bersih = trim(strip_tags((string) $teks));
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        return mb_strlen($bersih, 'UTF-8') > $panjang
            ? mb_substr($bersih, 0, $panjang, 'UTF-8') . '...'
            : $bersih . '...';
    }
    return substr($bersih, 0, $panjang) . '...';
}

$hero = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT artikel.*, kategori.nama_kategori
    FROM artikel
    LEFT JOIN kategori ON artikel.kategori_id = kategori.id
    ORDER BY artikel.id DESC
    LIMIT 1"
    )
);

$terbaru = mysqli_query(
    $koneksi,
    "SELECT artikel.*, kategori.nama_kategori, users.nama
FROM artikel
LEFT JOIN kategori ON artikel.kategori_id = kategori.id
LEFT JOIN users ON artikel.user_id = users.id
ORDER BY artikel.id DESC
LIMIT 6"
);

$kategori = mysqli_query(
    $koneksi,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);

$hero_slides = [];
$kategori_rows = [];
while ($kat_tmp = mysqli_fetch_assoc($kategori)) {
    $kategori_rows[] = $kat_tmp;
    $id_kat_tmp = (int) $kat_tmp['id'];
    $q_slide = mysqli_query(
        $koneksi,
        "SELECT artikel.*, kategori.nama_kategori
         FROM artikel
         LEFT JOIN kategori ON artikel.kategori_id = kategori.id
         WHERE artikel.kategori_id = '$id_kat_tmp'
         ORDER BY artikel.id DESC
         LIMIT 2"
    );
    while ($s_row = mysqli_fetch_assoc($q_slide)) {
        $hero_slides[] = [
            'id' => (int) $s_row['id'],
            'judul' => $s_row['judul'],
            'kategori' => $s_row['nama_kategori'] ?: $kat_tmp['nama_kategori'],
            'waktu' => waktu_lalu($s_row['tanggal']),
            'cuplikan' => cuplikan_teks($s_row['isi_berita'], 200),
            'gambar' => upload_url($s_row['thumbnail']),
            'link' => base_url('detail.php?id=' . (int) $s_row['id'])
        ];
    }
}
?>

<style>
    .index-hero-img {
        width: 100%;
        height: 230px;
        object-fit: cover;
        transition: opacity 0.25s ease;
    }

    .index-card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    @media (min-width: 768px) {
        .index-hero-img {
            height: 450px;
        }

        .index-card-img {
            height: 220px;
        }
    }
</style>

<div class="container mt-4">
    <?php if ($hero): ?>
        <div id="hero-portal-utama" class="card shadow border-0">
            <img id="hero-img" src="<?= htmlspecialchars(upload_url($hero['thumbnail']), ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?= htmlspecialchars($hero['judul'], ENT_QUOTES, 'UTF-8'); ?>" class="card-img-top index-hero-img">
            <div class="card-body p-4 p-md-5">
                <div class="mb-2">
                    <span id="hero-kategori" class="badge bg-dark text-warning px-3 py-2">
                        <?= htmlspecialchars($hero['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                    <small id="hero-waktu" class="text-muted ms-2">
                        <?= htmlspecialchars(waktu_lalu($hero['tanggal']), ENT_QUOTES, 'UTF-8'); ?>
                    </small>
                </div>
                <h2 id="hero-judul" class="mt-3"><?= htmlspecialchars($hero['judul'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p id="hero-cuplikan" class="text-secondary">
                    <?= htmlspecialchars(cuplikan_teks($hero['isi_berita'], 200), ENT_QUOTES, 'UTF-8'); ?></p>
                <a id="hero-link"
                    href="<?= htmlspecialchars(base_url('detail.php?id=' . (int) $hero['id']), ENT_QUOTES, 'UTF-8'); ?>"
                    class="btn btn-dark px-4">
                    Baca Selengkapnya
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="container mt-5">
    <h2 class="mb-4 pb-2 border-bottom">Berita Terbaru</h2>
    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($terbaru)): ?>
            <div class="col-12 col-sm-6 col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= htmlspecialchars(upload_url($row['thumbnail']), ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                        class="card-img-top index-card-img">
                    <div class="card-body d-flex flex-column">
                        <div>
                            <span class="badge bg-warning text-dark mb-1">
                                <?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                            <h5 class="mt-2"><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8'); ?></h5>
                            <small class="text-muted">
                                <?= htmlspecialchars($row['nama'], ENT_QUOTES, 'UTF-8'); ?> &nbsp; | &nbsp;
                                <?= htmlspecialchars(waktu_lalu($row['tanggal']), ENT_QUOTES, 'UTF-8'); ?>
                            </small>
                            <p class="mt-2 text-secondary">
                                <?= htmlspecialchars(cuplikan_teks($row['isi_berita'], 100), ENT_QUOTES, 'UTF-8'); ?>
                            </p>
                        </div>
                        <div class="mt-auto pt-2">
                            <a href="<?= htmlspecialchars(base_url('detail.php?id=' . (int) $row['id']), ENT_QUOTES, 'UTF-8'); ?>"
                                class="btn btn-outline-dark btn-sm px-3">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php foreach ($kategori_rows as $kat):
    $id_kategori = (int) $kat['id'];
    $artikel_kategori = mysqli_query(
        $koneksi,
        "SELECT artikel.*, users.nama
    FROM artikel
    LEFT JOIN users ON artikel.user_id = users.id
    WHERE kategori_id='$id_kategori'
    ORDER BY artikel.id DESC
    LIMIT 3"
    );

    if (mysqli_num_rows($artikel_kategori) == 0) {
        continue;
    }
    ?>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <h2 class="mb-0"><?= htmlspecialchars($kat['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <a href="<?= htmlspecialchars(base_url('kategori.php?id=' . (int) $kat['id']), ENT_QUOTES, 'UTF-8'); ?>"
                class="btn btn-sm btn-outline-dark px-3">
                Lihat Semua
            </a>
        </div>
        <div class="row">
            <?php while ($a = mysqli_fetch_assoc($artikel_kategori)): ?>
                <div class="col-12 col-sm-6 col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?= htmlspecialchars(upload_url($a['thumbnail']), ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?= htmlspecialchars($a['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                            class="card-img-top index-card-img">
                        <div class="card-body d-flex flex-column">
                            <div>
                                <h5><?= htmlspecialchars($a['judul'], ENT_QUOTES, 'UTF-8'); ?></h5>
                                <small class="text-muted">
                                    <?= htmlspecialchars($a['nama'], ENT_QUOTES, 'UTF-8'); ?> &nbsp; | &nbsp;
                                    <?= htmlspecialchars(waktu_lalu($a['tanggal']), ENT_QUOTES, 'UTF-8'); ?>
                                </small>
                                <p class="mt-2 text-secondary">
                                    <?= htmlspecialchars(cuplikan_teks($a['isi_berita'], 80), ENT_QUOTES, 'UTF-8'); ?>
                                </p>
                            </div>
                            <div class="mt-auto pt-2">
                                <a href="<?= htmlspecialchars(base_url('detail.php?id=' . (int) $a['id']), ENT_QUOTES, 'UTF-8'); ?>"
                                    class="btn btn-dark btn-sm px-3">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
<?php endforeach; ?>

<script>
    (function () {
        const heroCard = document.getElementById('hero-portal-utama');
        const slides = <?= json_encode($hero_slides, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG); ?>;
        if (!heroCard || !Array.isArray(slides) || slides.length === 0) return;

        const imgEl = document.getElementById('hero-img');
        const katEl = document.getElementById('hero-kategori');
        const waktuEl = document.getElementById('hero-waktu');
        const judulEl = document.getElementById('hero-judul');
        const cuplikanEl = document.getElementById('hero-cuplikan');
        const linkEl = document.getElementById('hero-link');

        let idx = 0;
        let timer = null;

        function tampilkanSlide(index) {
            const item = slides[index];
            if (!item) return;

            if (imgEl) {
                imgEl.style.opacity = '0.35';
                setTimeout(() => {
                    imgEl.src = item.gambar;
                    imgEl.alt = item.judul;
                    imgEl.style.opacity = '1';
                }, 130);
            }
            if (katEl) katEl.textContent = item.kategori;
            if (waktuEl) waktuEl.textContent = item.waktu;
            if (judulEl) judulEl.textContent = item.judul;
            if (cuplikanEl) cuplikanEl.textContent = item.cuplikan;
            if (linkEl) linkEl.href = item.link;
        }

        function mulaiPutar() {
            if (timer) clearInterval(timer);
            timer = setInterval(() => {
                idx = (idx + 1) % slides.length;
                tampilkanSlide(idx);
            }, 3000);
        }

        function hentikanPutar() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        heroCard.addEventListener('mouseenter', mulaiPutar);
        heroCard.addEventListener('mouseleave', hentikanPutar);
    })();
</script>

<?php include "includes/footer.php"; ?>