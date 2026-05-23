<?php
// pages/profil.php
session_start();
require_once __DIR__ . '/../config/db.php';

$is_logged_in = isset($_SESSION['anggota_id']);
$anggota_nama = $_SESSION['anggota_nama'] ?? '';
$root         = '../';
$current_file = 'profil.php';
$current_dir  = 'pages';

if (!$is_logged_in) {
    header('Location: ../auth/login.php');
    exit;
}

$id_anggota = $_SESSION['anggota_id'];

$stmt = $conn->prepare("SELECT * FROM anggota WHERE id_anggota=?");
$stmt->bind_param("i", $id_anggota);
$stmt->execute();
$anggota = $stmt->get_result()->fetch_assoc();

$success = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profil') {
        $nama  = trim($_POST['nama'] ?? '');
        $no_hp = trim($_POST['no_hp'] ?? '');
        $alamat= trim($_POST['alamat'] ?? '');

        if (!$nama) $errors[] = 'Nama wajib diisi.';

        if (empty($errors)) {
            $upd = $conn->prepare("UPDATE anggota SET nama=?, no_hp=?, alamat=? WHERE id_anggota=?");
            $upd->bind_param("sssi", $nama, $no_hp, $alamat, $id_anggota);
            $upd->execute();
            $_SESSION['anggota_nama'] = $nama;
            $anggota['nama']  = $nama;
            $anggota['no_hp'] = $no_hp;
            $anggota['alamat']= $alamat;
            $anggota_nama     = $nama;
            $success = 'profil';
        }
    }

    if ($action === 'ganti_password') {
        $pw_lama    = $_POST['pw_lama'] ?? '';
        $pw_baru    = $_POST['pw_baru'] ?? '';
        $pw_konfirm = $_POST['pw_konfirm'] ?? '';

        // NOTE: DB plaintext. Ganti ke password_verify jika sudah di-hash.
        if ($anggota['password'] !== $pw_lama) {
            $errors[] = 'Password lama tidak sesuai.';
        } elseif (strlen($pw_baru) < 4) {
            $errors[] = 'Password baru minimal 4 karakter.';
        } elseif ($pw_baru !== $pw_konfirm) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        if (empty($errors)) {
            $upd = $conn->prepare("UPDATE anggota SET password=? WHERE id_anggota=?");
            $upd->bind_param("si", $pw_baru, $id_anggota);
            $upd->execute();
            $anggota['password'] = $pw_baru;
            $success = 'password';
        }
    }
}

$page_title = 'Profil Saya — SiPerpu';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="breadcrumb-lib">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Profil Saya</li>
            </ol>
        </nav>
        <h2><i class="bi bi-person-circle me-2"></i>Profil Saya</h2>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- Sidebar Profil -->
            <div class="col-md-4">
                <div class="card card-lib p-4 text-center">
                    <div style="width:90px;height:90px;background:linear-gradient(135deg,var(--navy-dark),var(--navy-light));
                                border-radius:50%;display:flex;align-items:center;justify-content:center;
                                margin:0 auto 1rem;font-size:2.5rem;color:var(--gold);font-weight:800;">
                        <?= strtoupper(substr($anggota['nama'], 0, 1)) ?>
                    </div>
                    <h5 class="fw-800 mb-0"><?= htmlspecialchars($anggota['nama']) ?></h5>
                    <div class="text-muted small mt-1"><?= htmlspecialchars($anggota['email']) ?></div>
                    <div class="mt-2">
                        <span class="badge <?= $anggota['status_akun']==='Aktif' ? 'bg-success' : 'bg-danger' ?>">
                            <?= $anggota['status_akun'] ?>
                        </span>
                    </div>
                    <hr>
                    <div class="text-start small">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">No. Identitas</span>
                            <span class="fw-semibold"><?= htmlspecialchars($anggota['no_identitas']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">No. HP</span>
                            <span class="fw-semibold"><?= htmlspecialchars($anggota['no_hp'] ?: '-') ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Bergabung</span>
                            <span class="fw-semibold"><?= tgl_indo($anggota['tanggal_registrasi']) ?></span>
                        </div>
                    </div>
                    <a href="riwayat.php" class="btn btn-navy w-100 mt-3">
                        <i class="bi bi-clock-history me-1"></i> Lihat Riwayat
                    </a>
                </div>
            </div>

            <!-- Form Edit -->
            <div class="col-md-8">

                <?php if ($success === 'profil'): ?>
                    <div class="alert alert-success alert-lib alert-dismissible fade show">
                        <i class="bi bi-check-circle me-1"></i> Profil berhasil diperbarui!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif ($success === 'password'): ?>
                    <div class="alert alert-success alert-lib alert-dismissible fade show">
                        <i class="bi bi-check-circle me-1"></i> Password berhasil diubah!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($errors): ?>
                    <div class="alert alert-danger alert-lib">
                        <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
                    </div>
                <?php endif; ?>

                <!-- Edit Profil -->
                <div class="card card-lib p-4 mb-4">
                    <h6 class="fw-700 mb-4" style="color:var(--navy);">
                        <i class="bi bi-pencil me-1"></i> Edit Informasi Profil
                    </h6>
                    <form method="POST">
                        <input type="hidden" name="action" value="update_profil">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($anggota['nama']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">No. HP</label>
                            <input type="text" name="no_hp" class="form-control"
                                   value="<?= htmlspecialchars($anggota['no_hp'] ?? '') ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($anggota['alamat'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($anggota['email']) ?>" disabled>
                            <div class="form-text">Email tidak dapat diubah.</div>
                        </div>
                        <button type="submit" class="btn btn-navy">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
