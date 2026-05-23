<?php
// pages/reservasi.php
session_start();
require_once __DIR__ . '/../config/db.php';

$is_logged_in = isset($_SESSION['anggota_id']);
$anggota_nama = $_SESSION['anggota_nama'] ?? '';
$root         = '../';
$current_file = 'reservasi.php';
$current_dir  = 'pages';

// Wajib login
if (!$is_logged_in) {
    header('Location: ../auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$id_buku    = (int)($_GET['id_buku'] ?? $_POST['id_buku'] ?? 0);
$id_anggota = $_SESSION['anggota_id'];

if (!$id_buku) { header('Location: katalog.php'); exit; }

// Ambil data buku
$stmt = $conn->prepare("SELECT b.*, k.nama_kategori FROM buku b LEFT JOIN kategori k ON b.id_kategori=k.id_kategori WHERE b.id_buku=?");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();
if (!$buku || $buku['stok'] <= 0) { header('Location: katalog.php?msg=stok_habis'); exit; }

// Cek reservasi aktif
$cek = $conn->prepare("SELECT id_peminjaman FROM peminjaman WHERE id_anggota=? AND id_buku=? AND status IN ('Reservasi','Dipinjam')");
$cek->bind_param("ii", $id_anggota, $id_buku);
$cek->execute();
if ($cek->get_result()->num_rows > 0) { header('Location: detail_buku.php?id=' . $id_buku . '&msg=sudah_reservasi'); exit; }

// Ambil data anggota
$stmtA = $conn->prepare("SELECT * FROM anggota WHERE id_anggota=?");
$stmtA->bind_param("i", $id_anggota);
$stmtA->execute();
$anggota = $stmtA->get_result()->fetch_assoc();

$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Insert reservasi — tanggal_pinjam & batas_kembali NULL (diisi admin saat buku diambil)
    $ins = $conn->prepare("
        INSERT INTO peminjaman (id_anggota, id_buku, id_admin, tanggal_pinjam, batas_kembali, status)
        VALUES (?, ?, NULL, NULL, NULL, 'Reservasi')
    ");
    $ins->bind_param("ii", $id_anggota, $id_buku);

    if ($ins->execute()) {
        $success = true;
    } else {
        $error = 'Gagal membuat reservasi. Silakan coba lagi.';
    }
}

$page_title = 'Reservasi Buku — SiPerpu';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="breadcrumb-lib">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="katalog.php">Katalog</a></li>
                <li class="breadcrumb-item"><a href="detail_buku.php?id=<?= $id_buku ?>">Detail Buku</a></li>
                <li class="breadcrumb-item active">Reservasi</li>
            </ol>
        </nav>
        <h2><i class="bi bi-bookmark-plus me-2"></i>Reservasi Buku</h2>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">

                <?php if ($success): ?>
                <!-- Sukses -->
                <div class="card card-lib p-5 text-center">
                    <div style="width:80px;height:80px;background:#dcfce7;border-radius:50%;
                                display:flex;align-items:center;justify-content:center;
                                font-size:2.5rem;color:#16a34a;margin:0 auto 1.5rem;">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <h4 class="fw-800" style="color:var(--navy-dark);">Reservasi Berhasil!</h4>
                    <p class="text-muted mt-2 mb-4">
                        Buku <strong><?= htmlspecialchars($buku['judul']) ?></strong> telah berhasil direservasi.
                        Silakan datang ke perpustakaan untuk mengambil buku dan pustakawan akan mengonfirmasi peminjaman.
                    </p>
                    <div class="alert alert-lib text-start" style="background:var(--gold-pale);border:1px solid rgba(232,160,32,.3);">
                        <div class="fw-semibold mb-2" style="color:var(--navy);"><i class="bi bi-info-circle me-1"></i>Informasi:</div>
                        <ul class="mb-0 small">
                            <li>Status peminjaman: <strong>Reservasi</strong></li>
                            <li>Tanggal pinjam & batas kembali akan dikonfirmasi pustakawan</li>
                            <li>Buku akan disiapkan untuk Anda</li>
                        </ul>
                    </div>
                    <div class="d-flex gap-3 justify-content-center mt-3">
                        <a href="riwayat.php" class="btn btn-navy">
                            <i class="bi bi-clock-history me-1"></i> Lihat Riwayat
                        </a>
                        <a href="katalog.php" class="btn btn-outline-secondary">Kembali ke Katalog</a>
                    </div>
                </div>

                <?php else: ?>
                <!-- Form Konfirmasi -->
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-lib"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="card card-lib p-4">
                    <h5 class="fw-700 mb-4" style="color:var(--navy);">Konfirmasi Reservasi</h5>

                    <!-- Info Buku -->
                    <div class="d-flex gap-3 p-3 rounded-3 mb-4" style="background:#f8fafc;border:1px solid #e8edf2;">
                        <div style="background:linear-gradient(135deg,var(--navy-dark),var(--navy));
                                    border-radius:10px;width:60px;height:80px;flex-shrink:0;
                                    display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-book" style="color:rgba(255,255,255,.5);font-size:1.5rem;"></i>
                        </div>
                        <div>
                            <div class="fw-700" style="color:var(--navy-dark);"><?= htmlspecialchars($buku['judul']) ?></div>
                            <div class="text-muted small">oleh <?= htmlspecialchars($buku['pengarang']) ?></div>
                            <div class="mt-1">
                                <span class="book-category"><?= htmlspecialchars($buku['nama_kategori'] ?? 'Umum') ?></span>
                                <span class="badge bg-success ms-1" style="font-size:.72rem;">Stok: <?= $buku['stok'] ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Info Peminjam -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-muted text-uppercase">Data Peminjam</label>
                        <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e8edf2;">
                            <div class="row g-2 small">
                                <div class="col-6">
                                    <div class="text-muted">Nama</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($anggota['nama']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">No. Identitas</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($anggota['no_identitas']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">Email</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($anggota['email']) ?></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted">No. HP</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($anggota['no_hp'] ?: '-') ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="alert alert-lib mb-4" style="background:var(--gold-pale);border:1px solid rgba(232,160,32,.3);">
                        <i class="bi bi-info-circle me-1" style="color:var(--gold);"></i>
                        <strong>Perhatian:</strong> Reservasi ini akan diproses oleh pustakawan.
                        Tanggal peminjaman dan batas kembali akan dikonfirmasi saat Anda mengambil buku.
                        Denda keterlambatan: <strong><?= rupiah(DENDA_PER_HARI) ?>/hari</strong>.
                    </div>

                    <form method="POST">
                        <input type="hidden" name="id_buku" value="<?= $id_buku ?>">
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-gold flex-fill py-2 fw-bold">
                                <i class="bi bi-bookmark-check me-1"></i> Konfirmasi Reservasi
                            </button>
                            <a href="detail_buku.php?id=<?= $id_buku ?>" class="btn btn-outline-secondary px-4">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
