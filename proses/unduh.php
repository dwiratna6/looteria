<?php
include '../includes/fungsi.php';

if(!isset($_SESSION['user_id'])){
    kembali('../masuk.php', 'Masuk dulu untuk mengunduh game', 'danger');
}
if(!isset($_GET['id'])){
    header('location: ../jelajah.php');
    exit;
}

$id = (int) $_GET['id'];
$userid = (int) $_SESSION['user_id'];

$hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$id");
$game = mysqli_fetch_assoc($hasil);
if($game == null){
    kembali('../jelajah.php', 'Game tidak ditemukan', 'danger');
}

$boleh = false;

if($game['dev_id'] == $userid || adalah_admin()){
    $boleh = true;
} elseif($game['status'] == 'terbit'){
    if($game['tipe_harga'] == 'gratis'){
        mysqli_query($koneksi, "INSERT IGNORE INTO perpustakaan (user_id, game_id) VALUES ($userid, $id)");
        $boleh = true;
    } else {
        $cek = mysqli_query($koneksi, "SELECT id FROM perpustakaan WHERE user_id=$userid AND game_id=$id");
        if(mysqli_num_rows($cek) > 0){
            $boleh = true;
        }
    }
}

if(!$boleh){
    kembali('../game.php?id=' . $id, 'Beli game ini dulu untuk mengunduhnya', 'danger');
}

$lokasi = '../uploads/game/' . basename($game['file_game']);
if($game['file_game'] == '' || !file_exists($lokasi)){
    kembali('../game.php?id=' . $id, 'File game belum tersedia', 'danger');
}

mysqli_query($koneksi, "UPDATE game SET jumlah_unduh = jumlah_unduh + 1 WHERE id=$id");
mysqli_query($koneksi, "INSERT INTO download_log (game_id, user_id) VALUES ($id, $userid)");

$namaunduhan = str_replace('"', '', basename($game['nama_file']));
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $namaunduhan . '"');
header('Content-Length: ' . filesize($lokasi));
readfile($lokasi);
exit;

?>