<?php
include '../includes/fungsi.php';
include '../includes/csrf.php';

if(!isset($_SESSION['user_id'])){
    kembali('../masuk.php', 'Silakan masuk terlebih dahulu', 'danger');
}
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location: ../teman.php');
    exit;
}
if(!csrf_valid($_POST['csrf'] ?? '')){
    kembali('../teman.php', 'Sesi tidak valid, muat ulang halaman', 'danger');
}

$userid = (int) $_SESSION['user_id'];
$aksi = $_POST['aksi'] ?? '';
$id = (int) ($_POST['id'] ?? 0);

if($aksi == 'kirim'){
    $kode = trim($_POST['kode_teman'] ?? '');
    if($kode == ''){
        kembali('../teman.php', 'Isi ID Looteria temanmu', 'danger');
    }

    $teman = cari_user_by_kode($koneksi, $kode);
    if($teman == null){
        kembali('../teman.php', 'ID Looteria tidak ditemukan', 'danger');
    }
    $temanid = (int) $teman['id'];
    if($temanid == $userid){
        kembali('../teman.php', 'Kamu tidak bisa menambah dirimu sendiri', 'danger');
    }

    $cek = mysqli_query($koneksi, "SELECT * FROM pertemanan WHERE (pengirim_id=$userid AND penerima_id=$temanid) OR (pengirim_id=$temanid AND penerima_id=$userid)");
    $ada = mysqli_fetch_assoc($cek);

    if($ada != null){
        if($ada['status'] == 'diterima'){
            kembali('../teman.php', 'Kamu sudah berteman dengan ' . $teman['nama'], 'danger');
        }
        if($ada['pengirim_id'] == $userid){
            kembali('../teman.php', 'Permintaan ke ' . $teman['nama'] . ' sudah dikirim, tunggu dia menerima', 'danger');
        }
        mysqli_query($koneksi, "UPDATE pertemanan SET status='diterima' WHERE id=" . (int) $ada['id']);
        kembali('../teman.php', 'Kamu dan ' . $teman['nama'] . ' sekarang berteman', 'success');
    }

    mysqli_query($koneksi, "INSERT INTO pertemanan (pengirim_id, penerima_id) VALUES ($userid, $temanid)");
    kembali('../teman.php', 'Permintaan pertemanan dikirim ke ' . $teman['nama'], 'success');
}

if($aksi == 'terima'){
    mysqli_query($koneksi, "UPDATE pertemanan SET status='diterima' WHERE id=$id AND penerima_id=$userid AND status='menunggu'");
    if(mysqli_affected_rows($koneksi) < 1){
        kembali('../teman.php', 'Permintaan tidak ditemukan', 'danger');
    }
    kembali('../teman.php', 'Permintaan diterima', 'success');
}

if($aksi == 'tolak'){
    mysqli_query($koneksi, "DELETE FROM pertemanan WHERE id=$id AND penerima_id=$userid AND status='menunggu'");
    kembali('../teman.php', 'Permintaan ditolak', 'success');
}

if($aksi == 'batal'){
    mysqli_query($koneksi, "DELETE FROM pertemanan WHERE id=$id AND pengirim_id=$userid AND status='menunggu'");
    kembali('../teman.php', 'Permintaan dibatalkan', 'success');
}

if($aksi == 'hapus'){
    mysqli_query($koneksi, "DELETE FROM pertemanan WHERE id=$id AND status='diterima' AND (pengirim_id=$userid OR penerima_id=$userid)");
    kembali('../teman.php', 'Teman dihapus', 'success');
}

kembali('../teman.php', 'Aksi tidak dikenal', 'danger');

?>