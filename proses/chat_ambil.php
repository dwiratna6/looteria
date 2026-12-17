<?php
include '../includes/fungsi.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(array('ok' => false));
    exit;
}

$userid = (int) $_SESSION['user_id'];
$setelah = (int) ($_GET['setelah'] ?? 0);

$teman = cari_user_by_kode($koneksi, $_GET['teman'] ?? '');
if($teman == null || !adalah_teman($koneksi, $userid, $teman['id'])){
    echo json_encode(array('ok' => false));
    exit;
}
$temanid = (int) $teman['id'];

$percakapan = "((pengirim_id=$userid AND penerima_id=$temanid) OR (pengirim_id=$temanid AND penerima_id=$userid))";

if($setelah == 0){
    $sql = "SELECT * FROM (SELECT id, pengirim_id, isi, created_at FROM pesan WHERE $percakapan ORDER BY id DESC LIMIT 50) t ORDER BY id ASC";
} else {
    $sql = "SELECT id, pengirim_id, isi, created_at FROM pesan WHERE $percakapan AND id > $setelah ORDER BY id ASC LIMIT 100";
}
$hasil = mysqli_query($koneksi, $sql);

$daftar = array();
while($r = mysqli_fetch_assoc($hasil)){
    $daftar[] = array(
        'id' => (int) $r['id'],
        'saya' => ((int) $r['pengirim_id'] == $userid),
        'isi' => $r['isi'],
        'waktu' => date('d/m H:i', strtotime($r['created_at']))
    );
}

mysqli_query($koneksi, "UPDATE pesan SET dibaca=1 WHERE pengirim_id=$temanid AND penerima_id=$userid AND dibaca=0");

echo json_encode(array('ok' => true, 'pesan' => $daftar));

?>