<?php
$db_host = getenv('MYSQLHOST') ?: 'localhost';
$db_user = getenv('MYSQLUSER') ?: 'root';
$db_pass = getenv('MYSQLPASSWORD') ?: '';
$db_nama = getenv('MYSQLDATABASE') ?: 'looteria';
$db_port = (int)(getenv('MYSQLPORT') ?: 3306);
// ==============================

date_default_timezone_set('Asia/Jakarta');

ini_set('display_errors', '0');
ini_set('log_errors', '1');

try {
    $koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_nama, $db_port);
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
