<?php
// config/db.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'siperpu_db');
define('DENDA_PER_HARI', 1000); // Rp 1.000 per hari

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Helper: format rupiah
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Helper: format tanggal Indonesia
function tgl_indo($tanggal) {
    if (!$tanggal) return '-';
    $bulan = ['','Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'];
    $d = date('d', strtotime($tanggal));
    $m = $bulan[(int)date('m', strtotime($tanggal))];
    $y = date('Y', strtotime($tanggal));
    return "$d $m $y";
}

// Helper: hitung denda keterlambatan
function hitungDenda($batas_kembali, $tanggal_kembali = null) {
    $kembali  = $tanggal_kembali ?? date('Y-m-d');
    $selisih  = (strtotime($kembali) - strtotime($batas_kembali)) / 86400;
    return $selisih > 0 ? (int)ceil($selisih) * DENDA_PER_HARI : 0;
}
?>
