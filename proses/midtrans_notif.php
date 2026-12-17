<?php
include '../includes/fungsi.php';

$isi = file_get_contents('php://input');
$data = json_decode($isi, true);

if($data == null || !isset($data['order_id']) || !MIDTRANS_AKTIF){
    http_response_code(400);
    exit('bad request');
}

$kode = mysqli_real_escape_string($koneksi, $data['order_id']);
perbarui_status_midtrans($koneksi, $kode);

echo 'ok';

?>