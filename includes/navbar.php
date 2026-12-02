<nav class="navbar navbar-expand-lg navbar-dark shadow-sm"
    style="background-color: var(--warna-utama, #18181b); border-bottom: 2px solid var(--warna-aksen, #b45309);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('index.php'); ?>"
            style="font-family: 'Playfair Display', Georgia, serif; letter-spacing: 0.5px;">
            NEWS <span style="color: var(--aksen-lembut, #fef3c7);">PORTAL</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('index.php'); ?>">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Kategori
                    </a>
                    <ul class="dropdown-menu shadow border-0">
                        <?php
                        $menuKategori = mysqli_query(
                            $koneksi,
                            "SELECT * FROM kategori ORDER BY nama_kategori ASC"
                        );
                        while ($menu = mysqli_fetch_assoc($menuKategori)):
                            ?>
                            <li>
                                <a class="dropdown-item" href="<?= base_url('kategori.php?id=' . (int) $menu['id']); ?>">
                                    <?= $menu['nama_kategori']; ?>
                                </a>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('tentang.php'); ?>">Tentang</a>
                </li>

                <li class="nav-item mt-2 mt-lg-0">
                    <a class="nav-link btn btn-warning text-dark fw-semibold ms-lg-2 px-3 py-1"
                        href="<?= base_url('auth/login.php'); ?>">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>