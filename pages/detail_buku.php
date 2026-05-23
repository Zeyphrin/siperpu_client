<?php
// pages/detail_buku.php
session_start();
require_once __DIR__ . '/../config/db.php';

$is_logged_in = isset($_SESSION['anggota_id']);
$anggota_nama = $_SESSION['anggota_nama'] ?? '';
$root         = '../';
$current_file = 'detail_buku.php';
$current_dir  = 'pages';

$id_buku = (int)($_GET['id'] ?? 0);
if (!$id_buku) { header('Location: katalog.php'); exit; }

$stmt = $conn->prepare("
    SELECT b.*, k.nama_kategori
    FROM buku b
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    WHERE b.id_buku = ?
");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();
if (!$buku) { header('Location: katalog.php'); exit; }

// Cek apakah anggota ini sudah punya reservasi/pinjam aktif untuk buku ini
$sudah_reservasi = false;
if ($is_logged_in) {
    $cek = $conn->prepare("
        SELECT id_peminjaman FROM peminjaman
        WHERE id_anggota = ? AND id_buku = ? AND status IN ('Reservasi', 'Dipinjam')
    ");
    $cek->bind_param("ii", $_SESSION['anggota_id'], $id_buku);
    $cek->execute();
    $sudah_reservasi = $cek->get_result()->num_rows > 0;
}

$page_title = htmlspecialchars($buku['judul']) . ' — SiPerpu';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="breadcrumb-lib">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="katalog.php">Katalog</a></li>
                <li class="breadcrumb-item active">Detail Buku</li>
            </ol>
        </nav>
        <h2><i class="bi bi-book me-2"></i>Detail Buku</h2>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Cover Buku -->
            <div class="col-md-3">
                <div style="background:linear-gradient(135deg,var(--navy-dark),var(--navy-light));
                            border-radius:16px;padding:3rem 2rem;text-align:center;
                            box-shadow:0 8px 24px rgba(26,58,92,.2);">
                    <i class="bi bi-book" style="font-size:6rem;color:rgba(255,255,255,.5);"></i>
                    <div style="margin-top:1rem;">
                        <?php if ($buku['stok'] > 0): ?>
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="bi bi-check-circle me-1"></i> Tersedia
                            </span>
                        <?php else: ?>
                            <span class="badge bg-danger fs-6 px-3 py-2">
                                <i class="bi bi-x-circle me-1"></i> Stok Habis
                            </span>
                        <?php endif; ?>
                    </div>
                    <div style="color:rgba(255,255,255,.5);font-size:.8rem;margin-top:.5rem;">
                        Stok: <?= $buku['stok'] ?> eksemplar
                    </div>
                </div>

                <!-- Aksi -->
                <div class="mt-3 d-grid gap-2">
                    <?php if (!$is_logged_in): ?>
                        <a href="../auth/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>"
                           class="btn btn-gold py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login untuk Reservasi
                        </a>
                    <?php elseif ($sudah_reservasi): ?>
                        <button class="btn btn-secondary py-2" disabled>
                            <i class="bi bi-clock me-1"></i> Sudah Direservasi
                        </button>
                    <?php elseif ($buku['stok'] <= 0): ?>
                        <button class="btn btn-secondary py-2" disabled>
                            <i class="bi bi-x-circle me-1"></i> Stok Habis
                        </button>
                    <?php else: ?>
                        <a href="reservasi.php?id_buku=<?= $buku['id_buku'] ?>"
                           class="btn btn-gold py-2 fw-bold">
                            <i class="bi bi-bookmark-plus me-1"></i> Reservasi Buku Ini
                        </a>
                    <?php endif; ?>
                    <a href="katalog.php" class="btn btn-outline-secondary py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                    </a>
                </div>
            </div>

            <!-- Info Buku -->
            <div class="col-md-9">
                <div class="card card-lib p-4">
                    <span class="book-category d-inline-block mb-2">
                        <?= htmlspecialchars($buku['nama_kategori'] ?? 'Umum') ?>
                    </span>
                    <h3 class="fw-800" style="color:var(--navy-dark);"><?= htmlspecialchars($buku['judul']) ?></h3>
                    <p class="text-muted mb-4" style="font-size:.95rem;">oleh <strong><?= htmlspecialchars($buku['pengarang']) ?></strong></p>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e8edf2;">
                                <div class="text-muted small mb-1"><i class="bi bi-building me-1"></i>Penerbit</div>
                                <div class="fw-semibold"><?= htmlspecialchars($buku['penerbit']) ?></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e8edf2;">
                                <div class="text-muted small mb-1"><i class="bi bi-calendar me-1"></i>Tahun Terbit</div>
                                <div class="fw-semibold"><?= $buku['tahun_terbit'] ?? '-' ?></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e8edf2;">
                                <div class="text-muted small mb-1"><i class="bi bi-geo me-1"></i>Lokasi Rak</div>
                                <div class="fw-semibold"><?= htmlspecialchars($buku['lokasi_rak'] ?? '-') ?></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e8edf2;">
                                <div class="text-muted small mb-1"><i class="bi bi-stack me-1"></i>Jumlah Stok</div>
                                <div class="fw-semibold <?= $buku['stok'] <= 2 ? 'text-danger' : 'text-success' ?>">
                                    <?= $buku['stok'] ?> eksemplar
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if (!$is_logged_in): ?>
                    <div class="alert alert-lib mt-4" style="background:var(--gold-pale);border:1px solid rgba(232,160,32,.3);">
                        <i class="bi bi-info-circle me-1" style="color:var(--gold);"></i>
                        <a href="../auth/login.php" style="color:var(--navy);font-weight:600;">Login</a> atau
                        <a href="../auth/register.php" style="color:var(--navy);font-weight:600;">daftar</a>
                        untuk melakukan reservasi buku ini.
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Info Peminjaman -->
                <div class="card card-lib p-4 mt-3">
                    <h6 class="fw-700 mb-3" style="color:var(--navy);">
                        <i class="bi bi-info-circle me-1"></i> Informasi Peminjaman
                    </h6>
                    <div class="row g-2 small text-muted">
                        <div class="col-md-6 d-flex gap-2">
                            <i class="bi bi-calendar-check text-success mt-1"></i>
                            <span>Durasi peminjaman: <strong>7 hari</strong> per transaksi</span>
                        </div>
                        <div class="col-md-6 d-flex gap-2">
                            <i class="bi bi-cash text-warning mt-1"></i>
                            <span>Denda keterlambatan: <strong><?= rupiah(DENDA_PER_HARI) ?>/hari</strong></span>
                        </div>
                        <div class="col-md-6 d-flex gap-2">
                            <i class="bi bi-bookmark text-primary mt-1"></i>
                            <span>Reservasi diproses oleh pustakawan</span>
                        </div>
                        <div class="col-md-6 d-flex gap-2">
                            <i class="bi bi-arrow-repeat text-info mt-1"></i>
                            <span>Pengambilan di perpustakaan langsung</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
