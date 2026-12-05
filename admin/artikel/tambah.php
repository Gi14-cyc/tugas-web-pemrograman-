<?php
session_start();
require_once "../../config/koneksi.php";
if (!isset($_SESSION['role'])) {
    redirect("auth/login.php");
}


$kategori = mysqli_query(
    $koneksi,
    "SELECT * FROM kategori"
);

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $slug = strtolower(str_replace(" ", "-", $judul));
    $isi = $_POST['isi_berita'];
    $kategori_id = $_POST['kategori_id'];
    $user_id = $_SESSION['id'];


    $gambar = $_FILES['thumbnail']['name'];
    $tmp = $_FILES['thumbnail']['tmp_name'];
    move_uploaded_file($tmp, UPLOAD_PATH . $gambar);


    $simpan = mysqli_query(
        $koneksi,
        "INSERT INTO artikel
    (judul, slug, isi_berita, thumbnail, kategori_id, user_id)
    VALUES
    ('$judul', '$slug', '$isi', '$gambar', '$kategori_id', '$user_id')"
    );

    if ($simpan) {
        $urlIndexArtikel = base_url('admin/artikel/index.php');
        echo "
        <script>
        alert('Artikel berhasil ditambahkan');
        window.location='{$urlIndexArtikel}';
        </script>
        ";
    }
}

include "../header.php";
include "../sidebar.php";
?>

<div class="container-fluid">
    <div class="card kelola-card shadow">
        <div class="card-body">
            <h3>Tambah Artikel</h3>
            <hr>
            <form method="POST" enctype="multipart/form-data">


                <div class="mb-3">
                    <label>Judul Artikel</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>


                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?= $k['id']; ?>">
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>


                <div class="mb-3">
                    <label>Isi Berita</label>
                    <textarea name="isi_berita" id="editor" rows="10" class="form-control"></textarea>
                </div>


                <div class="mb-3">
                    <label>Thumbnail</label>
                    <input type="file" name="thumbnail" class="form-control" required>
                </div>


                <button type="submit" name="simpan" class="btn btn-3d-glossy btn-3d-coklat">
                    Simpan Artikel
                </button>
                <a href="<?= base_url('admin/artikel/index.php'); ?>" class="btn btn-3d-glossy btn-3d-edit">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>