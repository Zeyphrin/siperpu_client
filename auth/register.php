<?php
// auth/register.php
session_start();
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['anggota_id'])) {
    header('Location: ../pages/katalog.php');
    exit;
}

$errors = [];
$root   = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama         = trim($_POST['nama'] ?? '');
    $no_identitas = trim($_POST['no_identitas'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $no_hp        = trim($_POST['no_hp'] ?? '');
    $alamat       = trim($_POST['alamat'] ?? '');

    if (!$nama)         $errors[] = 'Nama lengkap wajib diisi.';
    if (!$no_identitas) $errors[] = 'No. Identitas wajib diisi.';
    if (!$email)        $errors[] = 'Email wajib diisi.';

    if (empty($errors)) {
        // Cek duplikat email
        $cek = $conn->prepare("SELECT id_anggota FROM anggota WHERE email=? OR no_identitas=?");
        $cek->bind_param("ss", $email, $no_identitas);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $errors[] = 'Email atau No. Identitas sudah terdaftar.';
        }
    }

    if (empty($errors)) {
        // Diubah: Kolom dan value password dihapus dari query INSERT
        $stmt = $conn->prepare("INSERT INTO anggota (nama, no_identitas, email, no_hp, alamat) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $nama, $no_identitas, $email, $no_hp, $alamat);
        $stmt->execute();
        header('Location: login.php?registered=1');
        exit;
    }
}

$is_logged_in = false;
$page_title   = 'Daftar Anggota — SiPerpu';
require_once __DIR__ . '/../includes/header.php';
$current_file = 'register.php';
$current_dir  = 'auth';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container">
        <h2><i class="bi bi-person-plus me-2"></i>Daftar Anggota Baru</h2>
        <p>Isi formulir di bawah untuk mendaftar sebagai anggota perpustakaan.</p>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card card-lib p-4">

                    <?php if ($errors): ?>
                        <div class="alert alert-danger alert-lib">
                            <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No. Identitas (NIM/KTP) <span class="text-danger">*</span></label>
                                <input type="text" name="no_identitas" class="form-control"
                                       value="<?= htmlspecialchars($_POST['no_identitas'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No. HP</label>
                                <input type="text" name="no_hp" class="form-control"
                                       value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 py-2">
                            <i class="bi bi-person-check me-1"></i> Daftar Sekarang
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center text-muted small mb-0">
                        Sudah punya akun?
                        <a href="login.php" class="fw-semibold" style="color:var(--navy)">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>