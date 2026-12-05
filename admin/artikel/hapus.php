<?php
require_once "../../config/koneksi.php";
$id = $_GET['id'];
mysqli_query(
    $koneksi,
    "DELETE FROM artikel WHERE id='$id'"
);
redirect("admin/artikel/index.php");
?>