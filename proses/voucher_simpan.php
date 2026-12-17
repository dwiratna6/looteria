<?php
include '../includes/fungsi.php';
include '../includes/admin_check.php';

if(!isset($_POST['aksi'])){
    header('location: ../admin/voucher.php');
    exit;
}
$aksi = $_POST['aksi'];
$halaman = '../admin/voucher.php';

if($aksi == 'tambah'){
    $kode = strtoupper(trim($_POST['kode']));
    $tipe = $_POST['tipe'];
    $nilai = (int) $_POST['nilai'];
    $minbelanja = (int) $_POST['min_belanja'];
    $kuota = (int) $_POST['kuota'];
    $berlaku = trim($_POST['berlaku_sampai']);

    if(!preg_match('/^[A-Z0-9_-]{3,30}$/', $kode)){
        kembali($halaman, 'Kode voucher 3 sampai 30 karakter: huruf, angka, strip (-), atau garis bawah (_)', 'danger');
    }
    if($tipe != 'persen' && $tipe != 'nominal'){
        kembali($halaman, 'Pilih jenis potongan', 'danger');
    }
    if($tipe == 'persen' && ($nilai < 1 || $nilai > 100)){
        kembali($halaman, 'Potongan persen harus 1 sampai 100', 'danger');
    }
    if($tipe == 'nominal' && $nilai < 1000){
        kembali($halaman, 'Potongan nominal minimal IDR 1.000', 'danger');
    }
    if($minbelanja < 0 || $kuota < 0){
        kembali($halaman, 'Minimal belanja dan kuota tidak boleh negatif', 'danger');
    }

    $berlakusql = 'NULL';
    if($berlaku != ''){
        if(!preg_match('/^\d{4}-\d{2}-\d{2}$/', $berlaku)){
            kembali($halaman, 'Format tanggal tidak valid', 'danger');
        }
        $berlakusql = "'" . $berlaku . "'";
    }

    $cek = mysqli_query($koneksi, "SELECT id FROM voucher WHERE kode='$kode'");
    if(mysqli_num_rows($cek) > 0){
        kembali($halaman, 'Kode voucher sudah ada', 'danger');
    }

    mysqli_query($koneksi, "INSERT INTO voucher (kode, tipe, nilai, min_belanja, kuota, berlaku_sampai) VALUES ('$kode', '$tipe', $nilai, $minbelanja, $kuota, $berlakusql)");
    kembali($halaman, 'Voucher ' . $kode . ' dibuat', 'success');
}

$id = (int) $_POST['id'];
$hasil = mysqli_query($koneksi, "SELECT * FROM voucher WHERE id=$id");
$v = mysqli_fetch_assoc($hasil);
if($v == null){
    kembali($halaman, 'Voucher tidak ditemukan', 'danger');
}

if($aksi == 'status'){
    $statusbaru = 'aktif';
    if($v['status'] == 'aktif'){
        $statusbaru = 'nonaktif';
    }
    mysqli_query($koneksi, "UPDATE voucher SET status='$statusbaru' WHERE id=$id");
    kembali($halaman, 'Voucher ' . $v['kode'] . ' sekarang ' . $statusbaru, 'success');
}

if($aksi == 'hapus'){
    $cek = mysqli_query($koneksi, "SELECT id FROM pesanan WHERE voucher_id=$id LIMIT 1");
    if($v['terpakai'] > 0 || mysqli_num_rows($cek) > 0){
        kembali($halaman, 'Voucher yang sudah dipakai tidak bisa dihapus. Nonaktifkan saja', 'danger');
    }
    mysqli_query($koneksi, "DELETE FROM voucher WHERE id=$id");
    kembali($halaman, 'Voucher dihapus', 'success');
}

kembali($halaman, 'Aksi tidak dikenal', 'danger');

?>