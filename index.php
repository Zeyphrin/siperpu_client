<?php
// index.php
session_start();
require_once __DIR__ . '/config/db.php';

$is_logged_in = isset($_SESSION['anggota_id']);
$anggota_nama = $_SESSION['anggota_nama'] ?? '';
$root         = '';
$page_title   = 'SiPerpu — Sistem Perpustakaan Digital';
$current_file = 'index.php';
$current_dir  = '';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

// Statistik
$total_buku    = $conn->query("SELECT COUNT(*) FROM buku")->fetch_row()[0];
$total_anggota = $conn->query("SELECT COUNT(*) FROM anggota")->fetch_row()[0];
$total_kategori= $conn->query("SELECT COUNT(*) FROM kategori")->fetch_row()[0];

// Buku terbaru (berdasarkan id terbesar)
$buku_terbaru = $conn->query("
    SELECT b.*, k.nama_kategori
    FROM buku b
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    ORDER BY b.id_buku DESC
    LIMIT 6
");

// Kategori untuk filter cepat
$kategori_list = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
?>

<main>
<!-- ── HERO ─────────────────────────────────────── -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="badge-hero"><i class="bi bi-stars me-1"></i> Perpustakaan Digital #1 Di Semarang</div>
                <h1>Temukan Buku <span>Favoritmu</span> di Sini</h1>
                <p>Akses ribuan koleksi buku pilihan, buat reservasi online, dan kelola peminjaman dengan mudah dari mana saja.</p>

                <!-- Search Bar -->
                <div class="hero-search-box">
                    <form action="pages/katalog.php" method="GET">
                        <div class="input-group">
                            <input type="text" name="q" class="form-control"
                                   placeholder="Cari judul buku, pengarang, atau penerbit...">
                            <button type="submit" class="btn btn-search">
                                <i class="bi bi-search me-1"></i> Cari
                            </button>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            <?php
                            $kategori_list->data_seek(0);
                            while ($k = $kategori_list->fetch_assoc()):
                            ?>
                            <a href="pages/katalog.php?kategori=<?= $k['id_kategori'] ?>"
                               style="font-size:.75rem;color:rgba(255,255,255,.7);text-decoration:none;
                                      background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);
                                      border-radius:50px;padding:.2rem .7rem;">
                                <?= htmlspecialchars($k['nama_kategori']) ?>
                            </a>
                            <?php endwhile; ?>
                        </div>
                    </form>
                </div>

                <!-- Stats -->
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <div class="num"><?= $total_buku ?>+</div>
                        <div class="lbl">Koleksi Buku</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="num"><?= $total_anggota ?>+</div>
                        <div class="lbl">Anggota Aktif</div>
                    </div>
                    <div class="hero-stat-item">
                        <div class="num"><?= $total_kategori ?></div>
                        <div class="lbl">Kategori</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-illustration">
                    <div class="book-stack">
                        <i class="bi bi-book-half"></i>
                        <div style="color:rgba(255,255,255,.5);margin-top:1rem;font-size:.9rem;">
                            Koleksi Lengkap & Terkurasi
                        </div>
                        <div style="display:flex;justify-content:center;gap:.5rem;margin-top:1rem;flex-wrap:wrap;">
                            <?php
                            $kategori_list->data_seek(0);
                            while ($k = $kategori_list->fetch_assoc()):
                            ?>
                            <span style="background:rgba(232,160,32,.15);border:1px solid rgba(232,160,32,.3);
                                         color:var(--gold-light);font-size:.72rem;border-radius:6px;padding:.2rem .6rem;">
                                <?= htmlspecialchars($k['nama_kategori']) ?>
                            </span>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── FITUR ─────────────────────────────────────── -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-title">Layanan <span>Kami</span></div>
            <div class="section-divider mx-auto"></div>
            <p class="section-subtitle">Kemudahan akses perpustakaan di ujung jari Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background:#dbeafe;color:#1d4ed8;">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5 class="fw-700 mb-2">Cari Buku</h5>
                    <p class="text-muted small mb-0">Temukan buku yang kamu butuhkan dari ribuan koleksi dengan fitur pencarian canggih berdasarkan judul, pengarang, atau kategori.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background:#fef9c3;color:#92400e;">
                        <i class="bi bi-bookmark-check"></i>
                    </div>
                    <h5 class="fw-700 mb-2">Reservasi Online</h5>
                    <p class="text-muted small mb-0">Buat reservasi buku secara online kapan saja. Buku akan disiapkan oleh pustakawan dan tinggal diambil saat kamu datang.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto" style="background:#dcfce7;color:#166534;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5 class="fw-700 mb-2">Pantau Peminjaman</h5>
                    <p class="text-muted small mb-0">Cek status peminjaman, batas pengembalian, dan riwayat lengkap transaksimu kapan saja melalui dashboard pribadi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── KOLEKSI TERBARU ────────────────────────────── -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="section-title">Koleksi <span>Terbaru</span></div>
                <div class="section-divider"></div>
                <p class="section-subtitle">Buku-buku terbaru yang tersedia di perpustakaan</p>
            </div>
            <a href="pages/katalog.php" class="btn btn-navy d-none d-md-inline-flex align-items-center gap-2">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php while ($b = $buku_terbaru->fetch_assoc()): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="book-card">
                    <div class="book-cover">
                        <i class="bi bi-book"></i>
                        <span class="badge stok-badge <?= $b['stok'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                            <?= $b['stok'] > 0 ? 'Tersedia' : 'Habis' ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="book-title"><?= htmlspecialchars($b['judul']) ?></div>
                        <div class="book-author"><?= htmlspecialchars($b['pengarang']) ?></div>
                        <span class="book-category"><?= htmlspecialchars($b['nama_kategori'] ?? 'Umum') ?></span>
                        <a href="pages/detail_buku.php?id=<?= $b['id_buku'] ?>" class="btn-detail">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="text-center mt-4 d-md-none">
            <a href="pages/katalog.php" class="btn btn-navy">Lihat Semua Buku</a>
        </div>
    </div>
</section>

<!-- ── CTA ───────────────────────────────────────── -->
<?php if (!$is_logged_in): ?>
<section class="py-5" style="background:linear-gradient(135deg,var(--navy-dark),var(--navy))">
    <div class="container text-center text-white">
        <h3 class="fw-800 mb-2">Bergabung Sekarang, <span style="color:var(--gold)">Gratis!</span></h3>
        <p class="opacity-75 mb-4">Daftarkan diri sebagai anggota dan nikmati akses penuh ke semua layanan perpustakaan digital kami.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="auth/register.php" class="btn btn-gold px-4 py-2">
                <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
            </a>
            <a href="auth/login.php" class="btn btn-outline-light px-4 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Sudah Punya Akun
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
