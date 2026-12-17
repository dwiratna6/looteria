<?php
include '../includes/fungsi.php';

if(!isset($_SESSION['user_id'])){
    header('location: ../masuk.php');
    exit;
}
if(!isset($_POST['aksi'])){
    header('location: ../profil.php');
    exit;
}

$userid = (int) $_SESSION['user_id'];
$aksi = $_POST['aksi'];

$hasil = mysqli_query($koneksi, "SELECT * FROM users WHERE id=$userid");
$user = mysqli_fetch_assoc($hasil);
if($user == null){
    header('location: ../logout.php');
    exit;
}

if($aksi == 'nama'){
    $nama = trim($_POST['nama_baru']);

    if(strlen($nama) < 3 || strlen($nama) > 50){
        kembali('../profil.php', 'Nama harus 3 sampai 50 karakter', 'danger');
    }

    $namaaman = mysqli_real_escape_string($koneksi, $nama);
    mysqli_query($koneksi, "UPDATE users SET nama='$namaaman' WHERE id=$userid");

    $_SESSION['nama'] = $nama;
    kembali('../profil.php', 'Nama berhasil diganti', 'success');
}

if($aksi == 'password'){
    $lama = $_POST['password_lama'];
    $baru = $_POST['password_baru'];
    $konfirmasi = $_POST['password_konfirmasi'];

    if(!password_verify($lama, $user['password'])){
        kembali('../profil.php', 'Kata sandi lama salah', 'danger');
    }
    if(strlen($baru) < 8){
        kembali('../profil.php', 'Kata sandi baru minimal 8 karakter', 'danger');
    }
    if($baru != $konfirmasi){
        kembali('../profil.php', 'Ulangi kata sandi baru dengan benar', 'danger');
    }

    $hash = password_hash($baru, PASSWORD_DEFAULT);
    mysqli_query($koneksi, "UPDATE users SET password='$hash' WHERE id=$userid");

    session_regenerate_id(true);
    kembali('../profil.php', 'Kata sandi berhasil diganti', 'success');
}

if($aksi == 'hapus'){
    if($user['role'] == 'admin'){
        kembali('../profil.php', 'Akun admin tidak bisa dihapus dari halaman ini', 'danger');
    }
    if(!password_verify($_POST['password_hapus'], $user['password'])){
        kembali('../profil.php', 'Kata sandi salah, akun tidak dihapus', 'danger');
    }

    $cek = mysqli_query($koneksi, "SELECT id FROM game WHERE dev_id=$userid AND status IN ('terbit','disembunyikan','ditangguhkan')");
    if(mysqli_num_rows($cek) > 0){
        kembali('../profil.php', 'Kamu masih punya game yang pernah terbit. Hubungi admin untuk menghapus akun ini', 'danger');
    }

    $daftargame = mysqli_query($koneksi, "SELECT cover, file_game FROM game WHERE dev_id=$userid");
    while($g = mysqli_fetch_assoc($daftargame)){
        if(strpos($g['cover'], 'cover_') === 0 && file_exists('../assets/cover/' . $g['cover'])){
            unlink('../assets/cover/' . $g['cover']);
        }
        if(strpos($g['file_game'], 'game_') === 0 && file_exists('../uploads/game/' . $g['file_game'])){
            unlink('../uploads/game/' . $g['file_game']);
        }
    }

    mysqli_query($koneksi, "DELETE FROM users WHERE id=$userid");

    session_unset();
    session_destroy();
    session_start();
    kembali('../index.php', 'Akun kamu sudah dihapus', 'success');
}

kembali('../profil.php', 'Aksi tidak dikenal', 'danger');

?>