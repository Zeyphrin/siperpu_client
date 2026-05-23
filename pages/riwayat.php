<?php
// pages/riwayat.php
session_start();
require_once __DIR__ . '/../config/db.php';

$is_logged_in = isset($_SESSION['anggota_id']);
$anggota_nama = $_SESSION['anggota_nama'] ?? '';
$root         = '../';
$current_file = 'riwayat.php';
$current_dir  = 'pages';

if (!$is_logged_in) {
    header('Location: ../auth/login.php?redirect=riwayat.php');
    exit;
}

$id_anggota = $_SESSION['anggota_id'];

// --- LOGIKA PEMBATALAN RESERVASI ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['batal_reservasi'])) {
    $id_batal = (int)$_POST['id_peminjaman'];
    
    // Pastikan data peminjaman milik user ini dan statusnya masih Reservasi
    $cek = $conn->prepare("SELECT id_peminjaman FROM peminjaman WHERE id_peminjaman = ? AND id_anggota = ? AND status = 'Reservasi'");
    $cek->bind_param("ii", $id_batal, $id_anggota);
    $cek->execute();
    
    if ($cek->get_result()->num_rows > 0) {
        $upd = $conn->prepare("UPDATE peminjaman SET status = 'Batal' WHERE id_peminjaman = ?");
        $upd->bind_param("i", $id_batal);
        $upd->execute();
        header("Location: riwayat.php?msg=batal_sukses");
        exit;
    } else {
        header("Location: riwayat.php?msg=batal_gagal");
        exit;
    }
}
// -----------------------------------

// Notifikasi
$msg = $_GET['msg'] ?? '';

// Filter status
$filter_status = $_GET['status'] ?? '';
$valid_statuses = ['Reservasi','Dipinjam','Dikembalikan','Batal'];
if (!in_array($filter_status, $valid_statuses)) $filter_status = '';

// Query peminjaman beserta pengembalian
$where = "p.id_anggota = ?";
$params = [$id_anggota];
$types  = 'i';
if ($filter_status) {
    $where   .= " AND p.status = ?";
    $params[] = $filter_status;
    $types   .= 's';
}

$stmt = $conn->prepare("
    SELECT p.*,
           b.judul, b.pengarang, b.lokasi_rak,
           k.nama_kategori,
           pen.tanggal_kembali, pen.denda, pen.status_denda, pen.kondisi_buku,
           adm.nama AS nama_admin
    FROM peminjaman p
    JOIN buku b ON p.id_buku = b.id_buku
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    LEFT JOIN pengembalian pen ON pen.id_peminjaman = p.id_peminjaman
    LEFT JOIN admins adm ON p.id_admin = adm.id_admin
    WHERE $where
    ORDER BY p.dibuat_pada DESC
");
$stmt->bind_param($types, ...$params);
$stmt->execute();
$riwayat = $stmt->get_result();

// Ringkasan
$sum = $conn->prepare("
    SELECT
        SUM(status='Reservasi')    AS reservasi,
        SUM(status='Dipinjam')     AS dipinjam,
        SUM(status='Dikembalikan') AS dikembalikan,
        SUM(status='Batal')        AS batal
    FROM peminjaman WHERE id_anggota=?
");
$sum->bind_param("i", $id_anggota);
$sum->execute();
$ringkasan = $sum->get_result()->fetch_assoc();

// Total denda belum bayar
$dendaQ = $conn->prepare("
    SELECT COALESCE(SUM(pen.denda),0) AS total_denda
    FROM pengembalian pen
    JOIN peminjaman p ON pen.id_peminjaman=p.id_peminjaman
    WHERE p.id_anggota=? AND pen.status_denda='Belum Dibayar'
");
$dendaQ->bind_param("i", $id_anggota);
$dendaQ->execute();
$total_denda_belum = $dendaQ->get_result()->fetch_row()[0];

$page_title = 'Riwayat Peminjaman — SiPerpu';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="breadcrumb-lib">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Riwayat Peminjaman</li>
            </ol>
        </nav>
        <h2><i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman</h2>
        <p>Pantau semua aktivitas peminjaman buku Anda.</p>
    </div>
</div>

<main class="py-4">
    <div class="container">

        <?php if ($msg === 'batal_sukses'): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle me-1"></i> Reservasi buku berhasil dibatalkan.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($msg === 'batal_gagal'): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <i class="bi bi-x-circle me-1"></i> Gagal membatalkan reservasi. Status mungkin sudah berubah.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card card-lib p-3 text-center">
                    <div class="fw-800 fs-3" style="color:var(--navy)"><?= $ringkasan['reservasi'] ?? 0 ?></div>
                    <div class="text-muted small">Reservasi</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-lib p-3 text-center">
                    <div class="fw-800 fs-3" style="color:#92400e"><?= $ringkasan['dipinjam'] ?? 0 ?></div>
                    <div class="text-muted small">Sedang Dipinjam</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-lib p-3 text-center">
                    <div class="fw-800 fs-3 text-success"><?= $ringkasan['dikembalikan'] ?? 0 ?></div>
                    <div class="text-muted small">Dikembalikan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-lib p-3 text-center">
                    <div class="fw-800 fs-3 <?= $total_denda_belum > 0 ? 'text-danger' : 'text-success' ?>">
                        <?= $total_denda_belum > 0 ? rupiah($total_denda_belum) : 'Rp 0' ?>
                    </div>
                    <div class="text-muted small">Denda Belum Bayar</div>
                </div>
            </div>
        </div>

        <?php if ($total_denda_belum > 0): ?>
        <div class="alert alert-danger alert-lib d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>
                Anda memiliki denda belum terbayar sebesar <strong><?= rupiah($total_denda_belum) ?></strong>.
                Segera selesaikan pembayaran di perpustakaan.
            </div>
        </div>
        <?php endif; ?>

        <div class="card card-lib p-3 mb-4">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <span class="small fw-semibold text-muted me-2">Filter:</span>
                <a href="riwayat.php" class="btn btn-sm <?= !$filter_status ? 'btn-navy' : 'btn-outline-secondary' ?>">Semua</a>
                <a href="riwayat.php?status=Reservasi"    class="btn btn-sm <?= $filter_status==='Reservasi'    ? 'btn-navy' : 'btn-outline-secondary' ?>">Reservasi</a>
                <a href="riwayat.php?status=Dipinjam"     class="btn btn-sm <?= $filter_status==='Dipinjam'     ? 'btn-navy' : 'btn-outline-secondary' ?>">Dipinjam</a>
                <a href="riwayat.php?status=Dikembalikan" class="btn btn-sm <?= $filter_status==='Dikembalikan' ? 'btn-navy' : 'btn-outline-secondary' ?>">Dikembalikan</a>
                <a href="riwayat.php?status=Batal"        class="btn btn-sm <?= $filter_status==='Batal'        ? 'btn-navy' : 'btn-outline-secondary' ?>">Batal</a>
            </div>
        </div>

        <?php if ($riwayat->num_rows === 0): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox" style="font-size:3rem;color:#cbd5e1;"></i>
            <h5 class="mt-3 text-muted">Belum ada riwayat peminjaman</h5>
            <a href="katalog.php" class="btn btn-navy mt-3">Jelajahi Katalog</a>
        </div>
        <?php else: ?>
        <div class="d-flex flex-column gap-3">
            <?php while ($r = $riwayat->fetch_assoc()):
                $badge_class = match($r['status']) {
                    'Reservasi'    => 'badge-reservasi',
                    'Dipinjam'     => 'badge-dipinjam',
                    'Dikembalikan' => 'badge-dikembalikan',
                    'Batal'        => 'badge-batal',
                    default        => 'bg-secondary'
                };
                $terlambat = ($r['status'] === 'Dipinjam' && $r['batas_kembali'] && $r['batas_kembali'] < date('Y-m-d'));
                $sisa_hari = $r['batas_kembali'] ? (int)ceil((strtotime($r['batas_kembali']) - time()) / 86400) : null;
            ?>
            <div class="card card-lib p-0 overflow-hidden <?= $terlambat ? 'border border-danger' : '' ?>">
                <?php if ($terlambat): ?>
                <div style="background:#fee2e2;color:#991b1b;font-size:.78rem;font-weight:600;padding:.4rem 1rem;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    Terlambat <?= abs($sisa_hari) ?> hari — Denda estimasi: <?= rupiah(hitungDenda($r['batas_kembali'])) ?>
                </div>
                <?php endif; ?>

                <div class="p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div class="d-flex gap-3 align-items-start">
                            <div style="background:linear-gradient(135deg,var(--navy-dark),var(--navy));
                                        border-radius:10px;width:50px;height:65px;flex-shrink:0;
                                        display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-book" style="color:rgba(255,255,255,.5);font-size:1.3rem;"></i>
                            </div>
                            <div>
                                <div class="fw-700" style="color:var(--navy-dark);"><?= htmlspecialchars($r['judul']) ?></div>
                                <div class="text-muted small">oleh <?= htmlspecialchars($r['pengarang']) ?></div>
                                <div class="mt-1 d-flex flex-wrap gap-2 align-items-center">
                                    <span class="badge <?= $badge_class ?>" style="font-size:.75rem;padding:.3em .7em;">
                                        <?= $r['status'] ?>
                                    </span>
                                    <?php if ($r['nama_kategori']): ?>
                                    <span class="book-category"><?= htmlspecialchars($r['nama_kategori']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="text-end small">
                            <div class="text-muted">Direservasi</div>
                            <div class="fw-semibold"><?= tgl_indo($r['dibuat_pada']) ?></div>
                        </div>
                    </div>

                    <div class="row g-3 mt-2 pt-3 border-top small">
                        <div class="col-6 col-md-3">
                            <div class="text-muted">Tgl Pinjam</div>
                            <div class="fw-semibold"><?= $r['tanggal_pinjam'] ? tgl_indo($r['tanggal_pinjam']) : '<span class="text-muted fst-italic">Belum dikonfirmasi</span>' ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted">Batas Kembali</div>
                            <div class="fw-semibold <?= $terlambat ? 'text-danger' : '' ?>">
                                <?= $r['batas_kembali'] ? tgl_indo($r['batas_kembali']) : '<span class="text-muted fst-italic">—</span>' ?>
                            </div>
                        </div>
                        <?php if ($r['status'] === 'Dipinjam' && $r['batas_kembali']): ?>
                        <div class="col-6 col-md-3">
                            <div class="text-muted">Sisa Waktu</div>
                            <div class="fw-semibold <?= $sisa_hari < 0 ? 'text-danger' : ($sisa_hari <= 2 ? 'text-warning' : 'text-success') ?>">
                                <?= $sisa_hari < 0 ? abs($sisa_hari).' hari lewat' : $sisa_hari.' hari lagi' ?>
                            </div>
                        </div>
                        <?php endif; ?>
                        <?php if ($r['status'] === 'Dikembalikan'): ?>
                        <div class="col-6 col-md-3">
                            <div class="text-muted">Tgl Kembali</div>
                            <div class="fw-semibold"><?= tgl_indo($r['tanggal_kembali']) ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted">Denda</div>
                            <div class="fw-semibold <?= $r['denda'] > 0 ? 'text-danger' : 'text-success' ?>">
                                <?= rupiah($r['denda'] ?? 0) ?>
                                <?php if ($r['denda'] > 0): ?>
                                <span class="badge <?= $r['status_denda']==='Lunas' ? 'bg-success' : 'bg-danger' ?> ms-1" style="font-size:.65rem;">
                                    <?= $r['status_denda'] ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted">Kondisi Buku</div>
                            <div class="fw-semibold"><?= htmlspecialchars($r['kondisi_buku'] ?? '-') ?></div>
                        </div>
                        <?php endif; ?>
                        <?php if ($r['nama_admin']): ?>
                        <div class="col-6 col-md-3">
                            <div class="text-muted">Diproses oleh</div>
                            <div class="fw-semibold"><?= htmlspecialchars($r['nama_admin']) ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($r['status'] === 'Reservasi'): ?>
                    <div class="mt-3 text-end border-top pt-3">
                        <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi buku ini?');">
                            <input type="hidden" name="id_peminjaman" value="<?= $r['id_peminjaman'] ?>">
                            <button type="submit" name="batal_reservasi" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-circle me-1"></i> Batalkan Reservasi
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>