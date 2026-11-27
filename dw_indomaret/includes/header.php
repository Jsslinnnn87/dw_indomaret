<?php
require_once __DIR__ . '/../koneksi.php';
$menu  = ['index.php' => 'Dashboard', 'produk.php' => 'Produk', 'toko.php' => 'Toko', 'laporan.php' => 'Laporan'];
$aktif = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - TokoData</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="nav" aria-label="Navigasi utama">
  <div class="pill">
    <?php foreach ($menu as $file => $nama): ?>
      <a href="<?= $file ?>"<?= $aktif === $file ? ' aria-current="page"' : '' ?>><?= $nama ?></a>
    <?php endforeach; ?>
  </div>
</nav>

<div class="wrap">
  <header class="head">
    <h1><?= e($judul) ?></h1>
    <p><?= e($sub) ?></p>
  </header>
  <main>
