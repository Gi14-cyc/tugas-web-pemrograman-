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
                        <a href="/newsportal/admin/dashboard.php"
                           class="nav-link sidebar-link">
                            Dashboard
                        </a>
                    <?php }else{ ?>
                        <a href="/newsportal/admin/index.php"
                           class="nav-link sidebar-link">
                            Dashboard
                        </a>
                    <?php } ?>
                </li>
            <?php } ?>

            <!-- KELOLA USER (KHUSUS KETUA) -->
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'ketua'){ ?>
            <li class="nav-item mb-2">
                <a href="/newsportal/admin/user.php"
                   class="nav-link sidebar-link">
                    Kelola User
                </a>
            </li>
            <?php } ?>

            <!-- KATEGORI (HANYA KETUA & ADMIN) -->
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'ketua' || $_SESSION['role'] == 'admin')) { ?>
                <li class="nav-item mb-2">
                    <a href="/newsportal/admin/kategori/index.php"
                       class="nav-link sidebar-link">
                        Kategori
                    </a>
                </li>
            <?php } ?>

            <!-- ARTIKEL (SEMUA ROLE BISA AKSES) -->
            <li class="nav-item mb-2">
                <a href="/newsportal/admin/artikel/index.php"
                   class="nav-link sidebar-link">
                    Artikel
                </a>
            </li>

            <!-- LOGOUT (SEMUA ROLE BISA AKSES) -->
            <li class="nav-item mb-2">
                <a href="/newsportal/admin/logout.php"
                   class="nav-link sidebar-logout">
                    Logout
                </a>
            </li>

        </ul>
    </div>

    <!-- CONTENT -->
    <div class="p-4 w-100">