<?php
include '../includes/fungsi.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id']) || !isset($_GET['kode']) || !isset($_GET['produk_id']) || !isset($_GET['jumlah_beli'])){
    echo json_encode(array('ok' => false, 'pesan' => 'Data belum lengkap', 'diskon' => 0, 'subtotal' => 0));
    exit;
}

$userid = (int) $_SESSION['user_id'];
$produkid = (int) $_GET['produk_id'];
$jumlah = (int) $_GET['jumlah_beli'];
if($jumlah < 1){
    $jumlah = 1;
}
if($jumlah > 99){
    $jumlah = 99;
}

$hasil = mysqli_query($koneksi, "SELECT harga FROM produk WHERE id=$produkid AND aktif=1");
$produk = mysqli_fetch_assoc($hasil);
if($produk == null){
    echo json_encode(array('ok' => false, 'pesan' => 'Pilih paket terlebih dahulu', 'diskon' => 0, 'subtotal' => 0));
    exit;
}
$subtotal = (int) $produk['harga'] * $jumlah;

$cek = hitung_voucher($koneksi, $_GET['kode'], $subtotal, $userid);

echo json_encode(array(
    'ok' => $cek['ok'],
    'pesan' => $cek['pesan'],
    'diskon' => $cek['diskon'],
    'subtotal' => $subtotal
));

?>