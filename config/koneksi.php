<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'looteria';
// ==============================

date_default_timezone_set('Asia/Jakarta');

ini_set('display_errors', '0');
ini_set('log_errors', '1');

try {
    $koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_nama);
} catch (Throwable $e) {
    error_log('Looteria: koneksi database gagal - ' . $e->getMessage());
    http_response_code(500);
    die('Koneksi database gagal. Periksa pengaturan di config/koneksi.php');
}

if(!$koneksi){
    die('Koneksi database gagal');
}

mysqli_set_charset($koneksi, 'utf8mb4');
mysqli_query($koneksi, "SET time_zone = '+07:00'");

?>
