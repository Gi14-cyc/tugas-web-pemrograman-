<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/koneksi.php';

$roleSidebar = isset($_SESSION['role']) ? strtolower(trim((string) $_SESSION['role'])) : '';
?>
<style>
    .admin-sidebar {
        width: 100%;
        min-height: auto;
    }

    .admin-content-area {
        min-width: 0;
        overflow-x: hidden;
    }

    @media (min-width: 768px) {
        .admin-sidebar {
            width: 250px;
            flex-shrink: 0;
            min-height: 100vh;
        }
    }
</style>

<div class="d-flex flex-column flex-md-row">

    <div class="sidebar-coklat-muda admin-sidebar p-3">
        <h3 class="mb-4 sidebar-judul">
            NEWS PORTAL
        </h3>
        <ul class="nav flex-column">


            <?php if ($roleSidebar === 'ketua') { ?>
                <li class="nav-item mb-2">
                    <a href="<?= htmlspecialchars(base_url('admin/user.php'), ENT_QUOTES, 'UTF-8'); ?>"
                        class="nav-link sidebar-link">
                        KELOLA USER
                    </a>
                </li>
            <?php } ?>


            <?php if ($roleSidebar === 'ketua' || $roleSidebar === 'admin') { ?>
                <li class="nav-item mb-2">
                    <a href="<?= htmlspecialchars(base_url('admin/kategori/index.php'), ENT_QUOTES, 'UTF-8'); ?>"
                        class="nav-link sidebar-link">
                        KATEGORI
                    </a>
                </li>
            <?php } ?>


            <?php if (in_array($roleSidebar, ['ketua', 'admin', 'penulis'], true)) { ?>
                <li class="nav-item mb-2">
                    <?php if ($roleSidebar === 'ketua') { ?>
                        <a href="<?= htmlspecialchars(base_url('admin/dashboard.php'), ENT_QUOTES, 'UTF-8'); ?>"
                            class="nav-link sidebar-link">
                            DASHBOARD
                        </a>
                    <?php } else { ?>
                        <a href="<?= htmlspecialchars(base_url('admin/index.php'), ENT_QUOTES, 'UTF-8'); ?>"
                            class="nav-link sidebar-link">
                            DASHBOARD
                        </a>
                    <?php } ?>
                </li>
            <?php } ?>


            <li class="nav-item mb-2">
                <a href="<?= htmlspecialchars(base_url('admin/artikel/index.php'), ENT_QUOTES, 'UTF-8'); ?>"
                    class="nav-link sidebar-link">
                    ARTIKEL
                </a>
            </li>


            <li class="nav-item mb-2">
                <a href="<?= htmlspecialchars(base_url('admin/logout.php'), ENT_QUOTES, 'UTF-8'); ?>"
                    class="nav-link sidebar-logout">
                    LOGOUT
                </a>
            </li>

        </ul>
    </div>


    <div class="p-3 p-md-4 flex-grow-1 admin-content-area">