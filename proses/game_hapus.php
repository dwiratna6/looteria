<?php
include '../includes/fungsi.php';

if(!isset($_SESSION['user_id'])){
    kembali('../masuk.php', 'Masuk dulu untuk menghapus game', 'danger');
    exit;
}
if($_SERVER['REQUEST_METHOD'] != 'POST' || !isset($_POST['id'])){
    header('location: ../jelajah.php');
    exit;
}

$userid = (int) $_SESSION['user_id'];
$id = (int) $_POST['id'];

// ambil data game
$hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$id");
$game = mysqli_fetch_assoc($hasil);
if($game == null){
    kembali('../dev/index.php', 'Game tidak ditemukan', 'danger');
    exit;
}

if($game['dev_id'] != $userid && !adalah_admin()){
    kembali('../game.php?id=' . $id, 'Hanya pengunggah game dan admin yang boleh menghapus', 'danger');
    exit;
}

if(adalah_admin() && $game['dev_id'] != $userid){
    $halamankembali = '../admin/review.php';
} else {
    $halamankembali = '../dev/index.php';
}

$cekpembeli = mysqli_query($koneksi, "SELECT id FROM pesanan WHERE game_id=$id AND tipe='game' AND status='berhasil' AND user_id != $userid LIMIT 1");
if(mysqli_num_rows($cekpembeli) > 0){
    kembali($halamankembali, 'Game ini sudah dibeli pemain lain dan tidak bisa dihapus. Sembunyikan saja lewat tombol Sembunyikan', 'danger');
    exit;
}

$cover = $game['cover'];
$filegame = $game['file_game'];

$ikonterkait = array();
$hasilikon = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE game_id=$id AND gambar LIKE 'ikon/%'");
while($p = mysqli_fetch_assoc($hasilikon)){
    $ikonterkait[] = $p['gambar'];
}

mysqli_query($koneksi, "DELETE FROM game WHERE id=$id");

if(strpos($cover, 'cover_') === 0 && file_exists('../assets/cover/' . $cover)){
    unlink('../assets/cover/' . $cover);
}

if(strpos($filegame, 'game_') === 0 && file_exists('../uploads/game/' . $filegame)){
    unlink('../uploads/game/' . $filegame);
}

foreach($ikonterkait as $ikon){
    $ikonaman = mysqli_real_escape_string($koneksi, $ikon);
    $masihdipakai = mysqli_query($koneksi, "SELECT id FROM produk WHERE gambar='$ikonaman' LIMIT 1");
    if(mysqli_num_rows($masihdipakai) == 0 && file_exists('../assets/' . $ikon)){
        unlink('../assets/' . $ikon);
    }
}

kembali($halamankembali, 'Game "' . $game['judul'] . '" sudah dihapus', 'success');

?>