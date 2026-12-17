<?php
include '../includes/fungsi.php';

if(!isset($_SESSION['user_id'])){
    header('location: ../masuk.php');
    exit;
}
if(!isset($_POST['aksi'])){
    header('location: ../dev/index.php');
    exit;
}

$userid = (int) $_SESSION['user_id'];
$id = (int) $_POST['id'];
$aksi = $_POST['aksi'];

$hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$id AND dev_id=$userid");
$game = mysqli_fetch_assoc($hasil);
if($game == null){
    kembali('../dev/index.php', 'Game tidak ditemukan', 'danger');
}

$statuslama = $game['status'];
$statusbaru = '';

if($aksi == 'ajukan' && ($statuslama == 'draft' || $statuslama == 'revisi')){
    if($game['cover'] == 'default.png' || $game['file_game'] == ''){
        kembali('../dev/index.php', 'Unggah cover dan file game dulu (tombol Edit)', 'danger');
    }
    $statusbaru = 'diajukan';
    $pesan = 'Game diajukan untuk review';
} elseif($aksi == 'sembunyikan' && $statuslama == 'terbit'){
    $statusbaru = 'disembunyikan';
    $pesan = 'Game disembunyikan dari katalog';
} elseif($aksi == 'tampilkan' && $statuslama == 'disembunyikan'){
    $statusbaru = 'terbit';
    $pesan = 'Game tampil lagi di katalog';
} else {
    kembali('../dev/index.php', 'Aksi tidak bisa dilakukan pada status ini', 'danger');
}

mysqli_query($koneksi, "UPDATE game SET status='$statusbaru' WHERE id=$id");
catat_review($koneksi, $id, $userid, $statuslama, $statusbaru, '');
kembali('../dev/index.php', $pesan, 'success');

?>