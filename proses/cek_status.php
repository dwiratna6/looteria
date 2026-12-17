<?php
include '../includes/fungsi.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || !isset($_GET['kode'])){
    echo '{"status":"pending"}';
    exit;
}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);
$userid = (int) $_SESSION['user_id'];

$hasil = mysqli_query($koneksi, "SELECT status FROM pesanan WHERE kode_transaksi='$kode' AND user_id=$userid");
$p = mysqli_fetch_assoc($hasil);

if($p == null){
    echo '{"status":"pending"}';
    exit;
}

$status = $p['status'];

if($status == 'pending' && MIDTRANS_AKTIF){
    $status = perbarui_status_midtrans($koneksi, $kode);
}

echo json_encode(array('status' => $status));

?>