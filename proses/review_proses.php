<?php
include '../includes/fungsi.php';
include '../includes/admin_check.php';

if(!isset($_POST['simpan'])){
    header('location: ../admin/review.php');
    exit;
}

$adminid = (int) $_SESSION['user_id'];
$id = (int) $_POST['id'];
$statusbaru = $_POST['status'];
$catatan = trim($_POST['catatan']);

$halaman = '../admin/review.php?id=' . $id;

$hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$id");
$game = mysqli_fetch_assoc($hasil);
if($game == null){
    kembali('../admin/review.php', 'Game tidak ditemukan', 'danger');
}

if($game['status'] == 'draft'){
    kembali('../admin/review.php', 'Game masih draft (belum diajukan developer)', 'danger');
}

if(!in_array($statusbaru, array('direview', 'revisi', 'ditolak', 'terbit', 'ditangguhkan'))){
    kembali($halaman, 'Pilih status baru', 'danger');
}

if(($statusbaru == 'revisi' || $statusbaru == 'ditolak' || $statusbaru == 'ditangguhkan') && strlen($catatan) < 5){
    kembali($halaman, 'Tuliskan catatan untuk developer (minimal 5 karakter)', 'danger');
}

$catatandb = '';
if($statusbaru == 'revisi' || $statusbaru == 'ditolak' || $statusbaru == 'ditangguhkan'){
    $catatandb = mysqli_real_escape_string($koneksi, $catatan);
}

mysqli_query($koneksi, "UPDATE game SET status='$statusbaru', catatan_admin='$catatandb' WHERE id=$id");
catat_review($koneksi, $id, $adminid, $game['status'], $statusbaru, $catatan);

kembali($halaman, 'Status game diubah menjadi: ' . label_status_game($statusbaru), 'success');

?>