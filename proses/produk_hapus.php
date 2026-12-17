<?php
include '../includes/fungsi.php';

if(!isset($_SESSION['user_id'])){
    header('location: ../masuk.php');
    exit;
}
if(!isset($_POST['id'])){
    header('location: ../dev/index.php');
    exit;
}

$userid = (int) $_SESSION['user_id'];
$id = (int) $_POST['id'];

$hasil = mysqli_query($koneksi, "SELECT p.game_id, p.gambar FROM produk p JOIN game g ON g.id = p.game_id WHERE p.id=$id AND g.dev_id=$userid");
$produk = mysqli_fetch_assoc($hasil);
if($produk == null){
    kembali('../dev/index.php', 'Produk tidak ditemukan', 'danger');
}

mysqli_query($koneksi, "DELETE FROM produk WHERE id=$id");

if(strpos($produk['gambar'], 'ikon/') === 0){
    $namaikon = mysqli_real_escape_string($koneksi, $produk['gambar']);
    $dipakailain = mysqli_query($koneksi, "SELECT id FROM produk WHERE gambar='$namaikon' AND id != $id LIMIT 1");
    if(mysqli_num_rows($dipakailain) == 0 && file_exists('../assets/' . $produk['gambar'])){
        unlink('../assets/' . $produk['gambar']);
    }
}

kembali('../dev/produk.php?game=' . $produk['game_id'], 'Produk dihapus', 'success');

?>