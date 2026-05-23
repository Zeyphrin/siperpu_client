<?php // includes/footer.php ?>
<footer class="footer-main mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="background:var(--gold);color:var(--navy-dark);width:36px;height:36px;border-radius:8px;
                                display:flex;align-items:center;justify-content:center;font-size:1rem;">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <span style="color:#fff;font-weight:800;font-size:1rem;">SiPerpu</span>
                </div>
                <p style="font-size:.85rem;line-height:1.7;">
                    Sistem Perpustakaan Digital yang memudahkan anggota mengakses koleksi buku dan mengelola peminjaman secara online.
                </p>
            </div>
            <div class="col-md-2 col-6">
                <h6>Navigasi</h6>
                <a href="<?= $root ?>index.php">Beranda</a>
                <a href="<?= $root ?>pages/katalog.php">Katalog Buku</a>
                <?php if ($is_logged_in): ?>
                <a href="<?= $root ?>pages/riwayat.php">Riwayat</a>
                <a href="<?= $root ?>pages/profil.php">Profil</a>
                <?php else: ?>
                <a href="<?= $root ?>auth/login.php">Masuk</a>
                <a href="<?= $root ?>auth/register.php">Daftar</a>
                <?php endif; ?>
            </div>
            <div class="col-md-3 col-6">
                <h6>Jam Operasional</h6>
                <div style="font-size:.85rem;">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Senin – Jumat</span><span style="color:#fff;">08.00 – 16.00</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Sabtu</span><span style="color:#fff;">08.00 – 12.00</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Minggu</span><span class="text-danger">Tutup</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <h6>Kontak</h6>
                <div style="font-size:.85rem;" class="d-flex flex-column gap-2">
                    <span><i class="bi bi-geo-alt me-2" style="color:var(--gold)"></i>Jl. Student Park Street No.67, Semarang</span>
                    <span><i class="bi bi-telephone me-2" style="color:var(--gold)"></i>(024) 1234-5678</span>
                    <span><i class="bi bi-envelope me-2" style="color:var(--gold)"></i>info@siperpu.ac.id</span>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container d-flex justify-content-between flex-wrap gap-2">
            <span>© <?= date('Y') ?> SiPerpu — Sistem Perpustakaan. All rights reserved.</span>
            <span>Denda keterlambatan: <strong style="color:var(--gold)"><?= rupiah(DENDA_PER_HARI) ?>/hari</strong></span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php if (isset($extra_js)) echo $extra_js; ?>
</body>
</html>
