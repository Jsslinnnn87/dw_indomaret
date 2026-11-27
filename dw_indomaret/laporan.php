<?php
$judul = 'Laporan';
$sub   = 'Hasil query analisis dan kualitas data dari proses ETL.';
require 'includes/header.php';

// [judul, sql, kolom rupiah, kolom angka]
$laporan = [
  ['Penjualan per hari',
   "SELECT w.tanggal, SUM(f.total_penjualan) AS total, SUM(f.unit_terjual) AS unit
    FROM fakta_penjualan f JOIN dim_waktu w ON w.waktu_key = f.waktu_key
    GROUP BY w.tanggal ORDER BY w.tanggal", ['total'], ['unit']],
  ['10 produk terlaris (omzet)',
   "SELECT p.nama_produk AS produk, p.kategori, SUM(f.unit_terjual) AS unit, SUM(f.total_penjualan) AS omzet
    FROM fakta_penjualan f JOIN dim_produk p ON p.produk_key = f.produk_key
    GROUP BY p.produk_key, p.nama_produk, p.kategori ORDER BY omzet DESC LIMIT 10", ['omzet'], ['unit']],
  ['Omzet per kategori',
   "SELECT p.kategori, COUNT(*) AS transaksi, SUM(f.total_penjualan) AS omzet
    FROM fakta_penjualan f JOIN dim_produk p ON p.produk_key = f.produk_key
    GROUP BY p.kategori ORDER BY omzet DESC", ['omzet'], ['transaksi']],
  ['Metode pembayaran',
   "SELECT b.metode, COUNT(*) AS transaksi, SUM(f.total_penjualan) AS omzet
    FROM fakta_penjualan f JOIN dim_metode_bayar b ON b.bayar_key = f.bayar_key
    GROUP BY b.metode ORDER BY omzet DESC", ['omzet'], ['transaksi']],
  ['Kualitas data (hasil pembersihan ETL)',
   "SELECT 'Transaksi lengkap dari sumber' AS keterangan, COUNT(*) AS jumlah FROM fakta_penjualan WHERE data_dihitung = 0
    UNION ALL SELECT 'Dipulihkan saat ETL (nilai kosong, N/A, atau error)', COUNT(*) FROM fakta_penjualan WHERE data_dihitung = 1
    UNION ALL SELECT 'Ditolak (tidak bisa dipulihkan)', (SELECT COUNT(*) FROM stg_indomaret) - COUNT(*) FROM fakta_penjualan",
   [], ['jumlah']],
];

foreach ($laporan as [$nama, $sql, $kolom_rupiah, $kolom_angka]) {
    echo '<h2 class="sub">' . e($nama) . '</h2>';
    tabel(ambil($koneksi, $sql), $kolom_rupiah, $kolom_angka);
}

require 'includes/footer.php';
