<?php
require_once "../../config/koneksi.php";
$id = $_GET['id'];
mysqli_query(
    $koneksi,
    "DELETE FROM kategori WHERE id='$id'"
);
redirect("admin/kategori/index.php");
?>