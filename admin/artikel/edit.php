<?php
session_start();
require_once "../../config/koneksi.php";
if(!isset($_SESSION['role'])){
    redirect("auth/login.php");
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    redirect("admin/artikel/index.php");
}

$query = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='<?= base_url('admin/artikel/index.php'); ?>';</script>";
    exit;
}

$query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

if (isset($_POST['update'])) {
    $judul        = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $slug         = mysqli_real_escape_string($koneksi, $_POST['slug']);
    $kategori_id  = mysqli_real_escape_string($koneksi, $_POST['kategori_id']);
    $isi_berita   = mysqli_real_escape_string($koneksi, $_POST['isi_berita']);
    
    if ($_FILES['thumbnail']['name'] != "") {
        $thumbnail_name = $_FILES['thumbnail']['name'];
        $thumbnail_tmp  = $_FILES['thumbnail']['tmp_name'];
        
        $ekstensi_diperbolehkan = array('png','jpg','jpeg');
        $x = explode('.', $thumbnail_name);
        $ekstensi = strtolower(end($x));
        $nama_file_baru = uniqid() . '.' . $ekstensi;
        
        if (in_array($ekstensi, $ekstensi_diperbolehkan) === true) {
            move_uploaded_file($thumbnail_tmp, UPLOAD_PATH . $nama_file_baru);
            
            if (file_exists(UPLOAD_PATH . $data['thumbnail'])) {
                unlink(UPLOAD_PATH . $data['thumbnail']);
            }
            
            $stmt = mysqli_prepare($koneksi, "UPDATE artikel SET judul=?, slug=?, kategori_id=?, isi_berita=?, thumbnail=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssissi", $judul, $slug, $kategori_id, $isi_berita, $nama_file_baru, $id);
        } else {
            echo "<script>alert('Ekstensi file tidak diperbolehkan!');</script>";
        }
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE artikel SET judul=?, slug=?, kategori_id=?, isi_berita=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssisi", $judul, $slug, $kategori_id, $isi_berita, $id);
    }
    
    if (isset($stmt) && mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Artikel berhasil diupdate!'); window.location='<?= base_url('admin/artikel/index.php'); ?>';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate artikel.');</script>";
    }
}

include "../header.php";
include "../sidebar.php";
?>

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-body">
            <h3>Edit Artikel</h3>
            <hr>
            <form action="" method="POST" enctype="multipart/form-data">
                
                <!-- JUDUL -->
                <div class="mb-3">
                    <label>Judul Artikel</label>
                    <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']); ?>" required>
                </div>

                <!-- SLUG (Opsional, dibiarkan sesuai kode asli kamu) -->
                <div class="mb-3">
                    <label>Slug</label>
                    <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($data['slug']); ?>" required>
                </div>
                
                <!-- KATEGORI -->
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php while($kat = mysqli_fetch_assoc($query_kategori)) : ?>
                            <option value="<?= $kat['id']; ?>" <?= ($kat['id'] == $data['kategori_id']) ? 'selected' : ''; ?>>
                                <?= $kat['nama_kategori']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <!-- ISI BERITA (DISAMAKAN DENGAN TAMBAH.PHP) -->
                <div class="mb-3">
                    <label>Isi Berita</label>
                    <textarea name="isi_berita"
                              id="editor"
                              rows="10"
                              class="form-control"><?= $data['isi_berita']; ?></textarea>
                </div>
                
                <!-- THUMBNAIL -->
                <div class="mb-3">
                    <label>Thumbnail Saat Ini</label><br>
                    <img src="<?= upload_url($data['thumbnail']); ?>" width="150" class="mb-2 img-thumbnail">
                    <input type="file" name="thumbnail" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                </div>
                
                <!-- BUTTON -->
                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= base_url('admin/artikel/index.php'); ?>" class="btn btn-secondary">Batal</a>
                
            </form>
        </div>
    </div>
</div>

<?php include "../footer.php"; ?>