<?php
include '../includes/fungsi.php';

if(!isset($_POST['daftar'])){
    header('location: ../daftar.php');
    exit;
}

$nama = trim($_POST['nama']);
$email = trim($_POST['email']);
$password = $_POST['password'];

if(strlen($nama) < 3 || strlen($nama) > 50){
    kembali('../daftar.php', 'Nama harus 3 sampai 50 karakter', 'danger');
}
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    kembali('../daftar.php', 'Format email tidak valid', 'danger');
}

if(substr(strtolower($email), -10) != '@gmail.com'){
    kembali('../daftar.php', 'Akun User wajib memakai email @gmail.com, contoh: nama@gmail.com', 'danger');
}
if(strlen($password) < 8){
    kembali('../daftar.php', 'Kata sandi minimal 8 karakter', 'danger');
}

$namaaman = mysqli_real_escape_string($koneksi, $nama);
$emailaman = mysqli_real_escape_string($koneksi, strtolower($email));

$cek = mysqli_query($koneksi, "SELECT id FROM users WHERE email='$emailaman'");
if(mysqli_num_rows($cek) > 0){
    kembali('../daftar.php', 'Email ini sudah terdaftar, silakan masuk', 'danger');
}

$kodeuser = 'LTR' . random_int(100000000, 999999999);
$cekkode = mysqli_query($koneksi, "SELECT id FROM users WHERE kode_user='$kodeuser'");
while(mysqli_num_rows($cekkode) > 0){
    $kodeuser = 'LTR' . random_int(100000000, 999999999);
    $cekkode = mysqli_query($koneksi, "SELECT id FROM users WHERE kode_user='$kodeuser'");
}

$passwordhash = password_hash($password, PASSWORD_DEFAULT);

$simpan = "INSERT INTO users (kode_user, nama, email, password) VALUES ('$kodeuser', '$namaaman', '$emailaman', '$passwordhash')";

if(!mysqli_query($koneksi, $simpan)){
    kembali('../daftar.php', 'Gagal membuat akun, coba lagi', 'danger');
}

session_regenerate_id(true);
$_SESSION['user_id'] = mysqli_insert_id($koneksi);
$_SESSION['kode_user'] = $kodeuser;
$_SESSION['nama'] = $nama;
$_SESSION['role'] = 'user';

kembali('../index.php', 'Akun berhasil dibuat. Selamat datang, ' . $nama, 'success');

?>