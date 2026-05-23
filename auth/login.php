<?php
// auth/login.php
session_start();
require_once __DIR__ . '/../config/db.php';

if (isset($_SESSION['anggota_id'])) {
    header('Location: ../pages/katalog.php');
    exit;
}

$error = '';
$root  = '../';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email        = trim($_POST['email'] ?? '');
    $no_identitas = trim($_POST['no_identitas'] ?? ''); // Diubah: Menangkap no_identitas

    if ($email && $no_identitas) {
        $stmt = $conn->prepare("SELECT * FROM anggota WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $anggota = $stmt->get_result()->fetch_assoc();

        if (!$anggota) {
            $error = 'Email tidak terdaftar.';
        } elseif ($anggota['status_akun'] === 'Diblokir') {
            $error = 'Akun Anda telah diblokir. Hubungi pustakawan.';
        } elseif ($anggota['no_identitas'] !== $no_identitas) { // Diubah: Validasi no_identitas
            $error = 'Nomor Identitas salah.';
        } else {
            $_SESSION['anggota_id']   = $anggota['id_anggota'];
            $_SESSION['anggota_nama'] = $anggota['nama'];
            $_SESSION['anggota_email']= $anggota['email'];
            $redirect = $_GET['redirect'] ?? '../pages/katalog.php';
            header('Location: ' . $redirect);
            exit;
        }
    } else {
        $error = 'Email dan Nomor Identitas wajib diisi.';
    }
}

$is_logged_in = false;
$page_title   = 'Masuk — SiPerpu';
require_once __DIR__ . '/../includes/header.php';
?>
<?php
$current_file = 'login.php';
$current_dir  = 'auth';
require_once __DIR__ . '/../includes/navbar.php';
?>

<div class="page-hero">
    <div class="container">
        <h2><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Akun</h2>
        <p>Silakan login untuk mengakses layanan peminjaman buku.</p>
    </div>
</div>

<main class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-lib p-4">

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-lib d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['registered'])): ?>
                        <div class="alert alert-success alert-lib">
                            <i class="bi bi-check-circle me-1"></i> Registrasi berhasil! Silakan login.
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control"
                                       placeholder="email@contoh.com"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                       required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Nomor Identitas</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="text" name="no_identitas" class="form-control" 
                                       placeholder="Masukkan Nomor Identitas Anda" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-navy w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </button>
                    </form>

                    <hr class="my-4">
                    <p class="text-center text-muted small mb-0">
                        Belum punya akun?
                        <a href="register.php" class="fw-semibold" style="color:var(--navy)">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
// Diubah: Javascript toggle password sudah dihapus
require_once __DIR__ . '/../includes/footer.php';
?>