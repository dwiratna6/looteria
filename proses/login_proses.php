<?php
include '../includes/fungsi.php';

if(!isset($_POST['masuk'])){
    header('location: ../masuk.php');
    exit;
}

$email = trim($_POST['email']);
$password = $_POST['password'];
$role = $_POST['role'];

if($role != 'admin' && substr(strtolower($email), -10) != '@gmail.com'){
    kembali('../masuk.php', 'Akun User wajib memakai email @gmail.com, contoh: nama@gmail.com', 'danger');
}

$email = mysqli_real_escape_string($koneksi, $email);

// Batasi percobaan: maks. 5 gagal per email atau 30 gagal per alamat IP dalam 15 menit
$ip = mysqli_real_escape_string($koneksi, $_SERVER['REMOTE_ADDR'] ?? '');
$emailkecil = strtolower($email);
try {
    $qb = mysqli_query($koneksi, "SELECT SUM(email='$emailkecil') AS e, COUNT(*) AS i FROM percobaan_login WHERE ip='$ip' AND waktu > (NOW() - INTERVAL 15 MINUTE)");
    $rb = mysqli_fetch_assoc($qb);
    $qe = mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM percobaan_login WHERE email='$emailkecil' AND waktu > (NOW() - INTERVAL 15 MINUTE)");
    $re = mysqli_fetch_assoc($qe);
    if((int) $re['n'] >= 5 || (int) $rb['i'] >= 30){
        kembali('../masuk.php', 'Terlalu banyak percobaan masuk yang gagal. Coba lagi dalam 15 menit', 'danger');
    }
} catch (Throwable $e) {
    // tabel belum ada: pembatasan dilewati, login tetap berjalan
}

function catat_gagal($koneksi, $emailkecil, $ip){
    try {
        mysqli_query($koneksi, "INSERT INTO percobaan_login (email, ip) VALUES ('$emailkecil', '$ip')");
        mysqli_query($koneksi, "DELETE FROM percobaan_login WHERE waktu < (NOW() - INTERVAL 1 DAY)");
    } catch (Throwable $e) {
    }
}

$hasil = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($hasil);

if($user == null){
    catat_gagal($koneksi, $emailkecil, $ip);
    kembali('../masuk.php', 'Email atau kata sandi salah', 'danger');
}
if(!password_verify($password, $user['password'])){
    catat_gagal($koneksi, $emailkecil, $ip);
    kembali('../masuk.php', 'Email atau kata sandi salah', 'danger');
}

if($role == 'admin' && $user['role'] != 'admin'){
    kembali('../masuk.php', 'Akun ini tidak memiliki akses admin', 'danger');
}

try {
    mysqli_query($koneksi, "DELETE FROM percobaan_login WHERE email='$emailkecil'");
} catch (Throwable $e) {
}
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['kode_user'] = $user['kode_user'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['role'] = $user['role'];

if($role == 'admin'){
    header('location: ../admin/index.php');
} else {
    header('location: ../index.php');
}
exit;

?>