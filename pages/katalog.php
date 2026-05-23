<?php
// pages/katalog.php
session_start();
require_once __DIR__ . '/../config/db.php';

$is_logged_in = isset($_SESSION['anggota_id']);
$anggota_nama = $_SESSION['anggota_nama'] ?? '';
$root         = '../';
$page_title   = 'Katalog Buku — SiPerpu';
$current_file = 'katalog.php';
$current_dir  = 'pages';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';

// Parameter filter
$q           = trim($_GET['q'] ?? '');
$id_kategori = (int)($_GET['kategori'] ?? 0);
$sort        = $_GET['sort'] ?? 'terbaru';
$per_page    = 12;
$page        = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($page - 1) * $per_page;

// Build query
$where = ['1=1'];
$params = [];
$types  = '';

if ($q) {
    $where[]  = "(b.judul LIKE ? OR b.pengarang LIKE ? OR b.penerbit LIKE ?)";
    $like     = "%$q%";
    $params   = array_merge($params, [$like, $like, $like]);
    $types   .= 'sss';
}
if ($id_kategori) {
    $where[]  = "b.id_kategori = ?";
    $params[] = $id_kategori;
    $types   .= 'i';
}

$order = match($sort) {
    'judul'    => 'b.judul ASC',
    'stok'     => 'b.stok DESC',
    'terlama'  => 'b.tahun_terbit ASC',
    default    => 'b.id_buku DESC'
};

$where_sql = implode(' AND ', $where);

// Hitung total
$count_sql = "SELECT COUNT(*) FROM buku b WHERE $where_sql";
$count_stmt = $conn->prepare($count_sql);
if ($types) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total_rows = $count_stmt->get_result()->fetch_row()[0];
$total_pages = ceil($total_rows / $per_page);

// Ambil data buku
$sql = "
    SELECT b.*, k.nama_kategori
    FROM buku b
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    WHERE $where_sql
    ORDER BY $order
    LIMIT ? OFFSET ?
";
$stmt = $conn->prepare($sql);
$all_params = array_merge($params, [$per_page, $offset]);
$all_types  = $types . 'ii';
$stmt->bind_param($all_types, ...$all_params);
$stmt->execute();
$buku_list = $stmt->get_result();

// Kategori
$kategori_all = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");

// Build URL helper
function buildUrl($overrides = []) {
    $params = array_merge(['q'=>$_GET['q']??'','kategori'=>$_GET['kategori']??'','sort'=>$_GET['sort']??'','page'=>$_GET['page']??1], $overrides);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== 0 && $v !== '0');
    return 'katalog.php?' . http_build_query($params);
}
?>

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="breadcrumb-lib">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Katalog Buku</li>
            </ol>
        </nav>
        <h2><i class="bi bi-journals me-2"></i>Katalog Buku</h2>
        <p>Temukan buku yang kamu cari dari koleksi lengkap kami.</p>
    </div>
</div>

<main class="py-4">
    <div class="container">
        <!-- Filter Bar -->
        <div class="card card-lib p-3 mb-4">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold mb-1">Cari Buku</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="q" class="form-control"
                               placeholder="Judul, pengarang, penerbit..."
                               value="<?= htmlspecialchars($q) ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php while ($k = $kategori_all->fetch_assoc()): ?>
                        <option value="<?= $k['id_kategori'] ?>"
                            <?= ($id_kategori == $k['id_kategori']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($k['nama_kategori']) ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="terbaru"  <?= $sort==='terbaru'  ?'selected':'' ?>>Terbaru</option>
                        <option value="judul"    <?= $sort==='judul'    ?'selected':'' ?>>Judul A-Z</option>
                        <option value="stok"     <?= $sort==='stok'     ?'selected':'' ?>>Stok Terbanyak</option>
                        <option value="terlama"  <?= $sort==='terlama'  ?'selected':'' ?>>Tahun Terlama</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-navy flex-fill">Cari</button>
                    <a href="katalog.php" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
                </div>
            </form>
        </div>

        <!-- Result Info -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted small">
                Menampilkan <strong><?= $buku_list->num_rows ?></strong> dari <strong><?= $total_rows ?></strong> buku
                <?php if ($q): ?> untuk "<strong><?= htmlspecialchars($q) ?></strong>"<?php endif; ?>
            </span>
        </div>

        <!-- Buku Grid -->
        <?php if ($total_rows === 0): ?>
            <div class="text-center py-5">
                <i class="bi bi-search" style="font-size:3rem;color:#cbd5e1;"></i>
                <h5 class="mt-3 text-muted">Buku tidak ditemukan</h5>
                <p class="text-muted small">Coba kata kunci lain atau hapus filter.</p>
                <a href="katalog.php" class="btn btn-navy mt-2">Lihat Semua Buku</a>
            </div>
        <?php else: ?>
        <div class="row g-4">
            <?php while ($b = $buku_list->fetch_assoc()): ?>
            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                <div class="book-card">
                    <div class="book-cover">
                        <i class="bi bi-book"></i>
                        <span class="badge stok-badge <?= $b['stok'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                            <?= $b['stok'] > 0 ? "Stok: {$b['stok']}" : 'Habis' ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="book-title"><?= htmlspecialchars($b['judul']) ?></div>
                        <div class="book-author"><?= htmlspecialchars($b['pengarang']) ?></div>
                        <span class="book-category"><?= htmlspecialchars($b['nama_kategori'] ?? 'Umum') ?></span>
                        <a href="detail_buku.php?id=<?= $b['id_buku'] ?>" class="btn-detail">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav class="mt-5 d-flex justify-content-center">
            <ul class="pagination">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= buildUrl(['page' => $page-1]) ?>">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
                <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= buildUrl(['page' => $i]) ?>"><?= $i ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= buildUrl(['page' => $page+1]) ?>">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
