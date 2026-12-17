<?php
include '../includes/fungsi.php';
include '../includes/csrf.php';

header('Content-Type: application/json');

function gagal($pesan){
    echo json_encode(array('ok' => false, 'pesan' => $pesan));
    exit;
}

if(!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST'){
    gagal('Silakan masuk terlebih dahulu');
}
if(!csrf_valid($_POST['csrf'] ?? '')){
    gagal('Sesi tidak valid, muat ulang halaman');
}

$userid = (int) $_SESSION['user_id'];
$isi = trim($_POST['isi'] ?? '');

if($isi == ''){
    gagal('Pesan tidak boleh kosong');
}
if(strlen($isi) > 1000){
    gagal('Pesan maksimal 1000 karakter');
}

$teman = cari_user_by_kode($koneksi, $_POST['teman'] ?? '');
if($teman == null || !adalah_teman($koneksi, $userid, $teman['id'])){
    gagal('Kamu hanya bisa chat dengan teman');
}
$temanid = (int) $teman['id'];

$stmt = mysqli_prepare($koneksi, "INSERT INTO pesan (pengirim_id, penerima_id, isi) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'iis', $userid, $temanid, $isi);
if(!mysqli_stmt_execute($stmt)){
    gagal('Pesan gagal dikirim');
}

echo json_encode(array('ok' => true));

?>