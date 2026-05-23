<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();

// Tentukan base path relatif ke root project
$depth = substr_count(str_replace($_SERVER['DOCUMENT_ROOT'], '', $_SERVER['SCRIPT_FILENAME']), '/') - 2;
// Hitung path ke root siperpu_client
$root  = str_repeat('../', $depth);

$is_logged_in  = isset($_SESSION['anggota_id']);
$anggota_nama  = $_SESSION['anggota_nama'] ?? '';
$current_file  = basename($_SERVER['PHP_SELF']);
$current_dir   = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'SiPerpu — Perpustakaan Digital' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= $root ?>assets/style.css" rel="stylesheet">
</head>
<body>
