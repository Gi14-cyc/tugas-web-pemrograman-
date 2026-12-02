<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/koneksi.php';
?>
<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar-coklat-muda p-3" style="width:250px; min-height:100vh;">
        <h3 class="mb-4 sidebar-judul">
            NEWS PORTAL
        </h3>
        <ul class="nav flex-column">

            <!-- DASHBOARD (HANYA KETUA & ADMIN) -->
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'ketua' || $_SESSION['role'] == 'admin')) { ?>
                <li class="nav-item mb-2">
                    <?php if($_SESSION['role'] == 'ketua'){ ?>
                        <a href="<?= base_url('admin/dashboard.php'); ?>"
                           class="nav-link sidebar-link">
                            DASHBOARD
                        </a>
                    <?php }else{ ?>
                        <a href="<?= base_url('admin/index.php'); ?>"
                           class="nav-link sidebar-link">
                            DASHBOARD
                        </a>
                    <?php } ?>
                </li>
            <?php } ?>

            <!-- KELOLA USER (KHUSUS KETUA) -->
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'ketua'){ ?>
            <li class="nav-item mb-2">
                <a href="<?= base_url('admin/user.php'); ?>"
                   class="nav-link sidebar-link">
                    KELOLA USER
                </a>
            </li>
            <?php } ?>

            <!-- KATEGORI (HANYA KETUA & ADMIN) -->
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'ketua' || $_SESSION['role'] == 'admin')) { ?>
                <li class="nav-item mb-2">
                    <a href="<?= base_url('admin/kategori/index.php'); ?>"
                       class="nav-link sidebar-link">
                        KATEGORI
                    </a>
                </li>
            <?php } ?>

            <!-- ARTIKEL (SEMUA ROLE BISA AKSES) -->
            <li class="nav-item mb-2">
                <a href="<?= base_url('admin/artikel/index.php'); ?>"
                   class="nav-link sidebar-link">
                    ARTIKEL
                </a>
            </li>

            <!-- LOGOUT (SEMUA ROLE BISA AKSES) -->
            <li class="nav-item mb-2">
                <a href="<?= base_url('admin/logout.php'); ?>"
                   class="nav-link sidebar-logout">
                    LOGOUT
                </a>
            </li>

        </ul>
    </div>

    <!-- CONTENT -->
     <div class="p-4 w-100 admin-content-area">