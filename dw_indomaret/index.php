<?php
$judul = 'Dashboard';
$sub   = 'Ringkasan penjualan Indomaret, 1-6 Oktober 2024.';
require 'includes/header.php';

// Angka ringkasan
$k = ambil($koneksi, "SELECT SUM(total_penjualan) AS total, COUNT(*) AS trx, SUM(unit_terjual) AS unit
                      FROM fakta_penjualan")[0];
$rata = $k['trx'] ? $k['total'] / $k['trx'] : 0;

// Penjualan per hari
$hari = ambil($koneksi, "SELECT w.tanggal, SUM(f.total_penjualan) AS total
                         FROM fakta_penjualan f
                         JOIN dim_waktu w ON w.waktu_key = f.waktu_key
                         GROUP BY w.tanggal ORDER BY w.tanggal");
$maks_hari  = $hari ? max(array_column($hari, 'total')) : 1;
$nama_bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

$toko = ambil($koneksi, "SELECT t.nama_toko AS nama, SUM(f.total_penjualan) AS omzet
                         FROM fakta_penjualan f JOIN dim_toko t ON t.toko_key = f.toko_key
                         GROUP BY t.nama_toko ORDER BY omzet DESC");
$kategori = ambil($koneksi, "SELECT p.kategori AS nama, SUM(f.total_penjualan) AS omzet
                             FROM fakta_penjualan f JOIN dim_produk p ON p.produk_key = f.produk_key
                             GROUP BY p.kategori ORDER BY omzet DESC");
$bayar = ambil($koneksi, "SELECT b.metode AS nama, SUM(f.total_penjualan) AS omzet
                          FROM fakta_penjualan f JOIN dim_metode_bayar b ON b.bayar_key = f.bayar_key
                          GROUP BY b.metode ORDER BY omzet DESC");

// Bar horizontal: lebar = persen dari total
function bar_persen(array $baris): void {
    $total = array_sum(array_column($baris, 'omzet')) ?: 1;
    foreach ($baris as $r) {
        $p = $r['omzet'] / $total * 100;
        echo '<div class="hbar"><div><span>' . e($r['nama']) . '</span><b>' . rupiah_singkat($r['omzet'])
           . ' &middot; ' . number_format($p, 0) . '%</b></div><div class="t"><i style="width:' . round($p) . '%"></i></div></div>';
    }
}
?>
<div class="grid kpis">
  <div class="card kpi"><b title="<?= rupiah($k['total']) ?>"><?= rupiah_singkat($k['total']) ?></b><span>Total penjualan</span></div>
  <div class="card kpi"><b><?= angka($k['trx']) ?></b><span>Transaksi</span></div>
  <div class="card kpi"><b><?= angka($k['unit']) ?></b><span>Unit terjual</span></div>
  <div class="card kpi"><b title="<?= rupiah($rata) ?>"><?= rupiah_singkat($rata) ?></b><span>Rata-rata per transaksi</span></div>
</div>

<div class="grid two">
  <div class="card">
    <h4>Penjualan per hari</h4>
    <div class="bars">
      <?php foreach ($hari as $h): ?>
        <div title="<?= rupiah($h['total']) ?>"><span style="height:<?= round($h['total'] / $maks_hari * 100) ?>%"></span></div>
      <?php endforeach; ?>
    </div>
    <div class="labels">
      <?php foreach ($hari as $h): $t = strtotime($h['tanggal']); ?>
        <span><?= date('d', $t) . ' ' . $nama_bulan[(int)date('n', $t)] ?><small><?= number_format($h['total'] / 1e6, 0, ',', '.') ?> jt</small></span>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <h4>Omzet per toko</h4>
    <?php bar_persen($toko); ?>
  </div>
</div>

<div class="grid two" style="margin-top:14px">
  <div class="card">
    <h4>Omzet per kategori</h4>
    <?php bar_persen($kategori); ?>
  </div>
  <div class="card">
    <h4>Metode pembayaran</h4>
    <?php bar_persen($bayar); ?>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
