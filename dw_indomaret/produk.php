<?php
$judul = 'Produk';
$sub   = '20 produk, diurutkan dari omzet terbesar.';
require 'includes/header.php';

$data = ambil($koneksi, "SELECT p.nama_produk AS produk, p.kategori, p.harga_standar AS harga,
                                SUM(f.unit_terjual) AS unit, SUM(f.total_penjualan) AS omzet
                         FROM fakta_penjualan f
                         JOIN dim_produk p ON p.produk_key = f.produk_key
                         GROUP BY p.produk_key, p.nama_produk, p.kategori, p.harga_standar
                         ORDER BY omzet DESC");
tabel($data, ['harga', 'omzet'], ['unit']);

require 'includes/footer.php';
