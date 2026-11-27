<?php
$judul = 'Toko';
$sub   = 'Performa tiap cabang Indomaret.';
require 'includes/header.php';

$data = ambil($koneksi, "SELECT t.nama_toko, t.kota, COUNT(*) AS trx,
                                SUM(f.unit_terjual) AS unit, SUM(f.total_penjualan) AS omzet
                         FROM fakta_penjualan f
                         JOIN dim_toko t ON t.toko_key = f.toko_key
                         GROUP BY t.toko_key, t.nama_toko, t.kota
                         ORDER BY omzet DESC");
?>
<div class="grid cards">
  <?php foreach ($data as $t): ?>
    <div class="card person">
      <b><?= e($t['nama_toko']) ?></b>
      <p><?= angka($t['trx']) ?> transaksi &middot; <?= angka($t['unit']) ?> unit</p>
      <span class="tag" title="<?= rupiah($t['omzet']) ?>"><?= rupiah_singkat($t['omzet']) ?></span>
    </div>
  <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>
