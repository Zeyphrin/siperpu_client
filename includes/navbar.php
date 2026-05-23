<?php // includes/navbar.php ?>
<!-- Topbar -->
<div class="topbar-info d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex gap-3">
            <span><i class="bi bi-geo-alt me-1"></i> Jl. Student Park Street No.67, Semarang</span>
            <span><i class="bi bi-clock me-1"></i> Senin–Jumat: 08.00–16.00</span>
        </div>
        <div>
            <span><i class="bi bi-telephone me-1"></i> (024) 1234-5678</span>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-main navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= $root ?>index.php">
            <div class="brand-icon"><i class="bi bi-book-half"></i></div>
            <div>
                <div style="line-height:1.1">SiPerpu</div>
                <div style="font-size:.65rem;opacity:.6;font-weight:400">Perpustakaan Digital</div>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-3 gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_file === 'index.php' && $current_dir !== 'pages') ? 'active' : '' ?>"
                       href="<?= $root ?>index.php">
                        <i class="bi bi-house me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_file === 'katalog.php') ? 'active' : '' ?>"
                       href="<?= $root ?>pages/katalog.php">
                        <i class="bi bi-journals me-1"></i> Katalog Buku
                    </a>
                </li>
                <?php if ($is_logged_in): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_file === 'riwayat.php') ? 'active' : '' ?>"
                       href="<?= $root ?>pages/riwayat.php">
                        <i class="bi bi-clock-history me-1"></i> Riwayat
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav gap-2 align-items-center">
                <?php if ($is_logged_in): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                           data-bs-toggle="dropdown">
                            <div style="width:30px;height:30px;background:var(--gold);border-radius:50%;
                                        display:flex;align-items:center;justify-content:center;color:var(--navy-dark);font-weight:700;font-size:.8rem;">
                                <?= strtoupper(substr($anggota_nama, 0, 1)) ?>
                            </div>
                            <span style="font-size:.88rem;"><?= htmlspecialchars(explode(' ', $anggota_nama)[0]) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><span class="dropdown-header"><?= htmlspecialchars($anggota_nama) ?></span></li>
                            <li><a class="dropdown-item" href="<?= $root ?>pages/profil.php"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                            <li><a class="dropdown-item" href="<?= $root ?>pages/riwayat.php"><i class="bi bi-clock-history me-2"></i>Riwayat Pinjam</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $root ?>auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $root ?>auth/login.php">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-login-nav" href="<?= $root ?>auth/register.php">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
