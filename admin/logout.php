<?php
session_start();
require_once "../config/koneksi.php";
session_destroy();
redirect("auth/login.php");
?>