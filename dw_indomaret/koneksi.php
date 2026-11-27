<?php
// ===== Koneksi ke MySQL XAMPP =====
// Default XAMPP: user "root", password kosong
$db_host = 'localhost:3306';
$db_user = 'root';
$db_pass = '';
$db_name = 'dw_indomaret';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('<!DOCTYPE html><meta charset="utf-8"><body style="font-family:sans-serif;padding:40px">
      <h2>Koneksi database gagal</h2>
      <p>Pastikan MySQL di XAMPP sudah Start dan database <b>dw_indomaret</b> sudah diimpor.</p>
      <p><small>' . htmlspecialchars($e->getMessage()) . '</small></p></body>');
}

// Ambil semua baris hasil query sebagai array
function ambil(mysqli $k, string $sql): array {
    return $k->query($sql)->fetch_all(MYSQLI_ASSOC);
}

// Format angka ke rupiah: 811500 -> Rp 811.500
function rupiah($angka): string {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

// Escape teks agar aman ditampilkan
function e($teks): string {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Format angka biasa: 218964 -> 218.964
function angka($n): string {
    return number_format((float)$n, 0, ',', '.');
}

// Rupiah ringkas untuk angka besar: 4666360400 -> Rp 4,67 miliar
function rupiah_singkat($x): string {
    $x = (float)$x;
    if ($x >= 1e9) return 'Rp ' . number_format($x / 1e9, 2, ',', '.') . ' miliar';
    if ($x >= 1e6) return 'Rp ' . number_format($x / 1e6, 1, ',', '.') . ' juta';
    return rupiah($x);
}

// Cetak tabel otomatis dari hasil query
// $kolom_rupiah: kolom berformat Rp, $kolom_angka: kolom berformat ribuan
function tabel(array $baris, array $kolom_rupiah = [], array $kolom_angka = []): void {
    if (!$baris) { echo '<p class="kosong">Belum ada data.</p>'; return; }
    echo '<div class="scroll"><table class="tbl"><thead><tr>';
    foreach (array_keys($baris[0]) as $k) {
        $n = is_numeric($baris[0][$k]) ? ' class="n"' : '';
        echo "<th$n>" . e(ucwords(str_replace('_', ' ', $k))) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($baris as $b) {
        echo '<tr>';
        foreach ($b as $k => $v) {
            $n = is_numeric($v) ? ' class="n"' : '';
            if (in_array($k, $kolom_rupiah, true))     $isi = rupiah($v);
            elseif (in_array($k, $kolom_angka, true))  $isi = angka($v);
            else                                       $isi = e($v);
            echo "<td$n>$isi</td>";
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
