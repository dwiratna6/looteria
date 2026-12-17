<?php
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https');

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params(array('httponly' => true, 'samesite' => 'Lax', 'secure' => $https));
session_start();

header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; form-action 'self'; object-src 'none'");
if($https){
    header('Strict-Transport-Security: max-age=15552000');
}

require_once __DIR__ . '/csrf.php';
if(($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && basename($_SERVER['SCRIPT_NAME'] ?? '') !== 'midtrans_notif.php'){
    if(!csrf_valid($_POST['csrf'] ?? '')){
        http_response_code(403);
        header('Content-Type: text/html; charset=utf-8');
        die('<p style="font-family:sans-serif">Sesi tidak valid atau data yang dikirim terlalu besar. <a href="javascript:history.back()">Kembali</a> lalu coba lagi.</p>');
    }
}
if(basename(dirname($_SERVER['SCRIPT_FILENAME'] ?? '')) !== 'proses' && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'){
    csrf_token();
    ob_start('csrf_sisipkan');
}

include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/midtrans.php';

function rupiah($angka){
    return 'IDR ' . number_format($angka, 0, ',', '.');
}

function kembali($halaman, $pesan, $jenis){
    $_SESSION['pesan'] = $pesan;
    $_SESSION['jenis'] = $jenis;
    header('location: ' . $halaman);
    exit;
}

function tampilkan_pesan(){
    if(isset($_SESSION['pesan'])){
        echo '<div class="alert alert-' . $_SESSION['jenis'] . '">' . htmlspecialchars($_SESSION['pesan']) . '</div>';
        unset($_SESSION['pesan']);
        unset($_SESSION['jenis']);
    }
}

function adalah_admin(){
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

function label_harga($game){
    if($game['tipe_harga'] == 'gratis'){
        return 'Gratis';
    }
    if($game['tipe_harga'] == 'sesukamu'){
        return 'Mulai ' . rupiah($game['harga']);
    }
    return rupiah($game['harga']);
}

function label_status_game($status){
    $nama = array(
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',
        'direview' => 'Sedang direview',
        'revisi' => 'Perlu revisi',
        'ditolak' => 'Ditolak',
        'terbit' => 'Terbit',
        'disembunyikan' => 'Disembunyikan',
        'ditangguhkan' => 'Ditangguhkan'
    );
    return $nama[$status];
}

function label_status_pesanan($status){
    if($status == 'pending'){
        return 'Menunggu';
    }
    if($status == 'berhasil'){
        return 'Berhasil';
    }
    return 'Gagal';
}

function catat_review($koneksi, $gameid, $userid, $statuslama, $statusbaru, $catatan){
    $catatan = mysqli_real_escape_string($koneksi, $catatan);
    mysqli_query($koneksi, "INSERT INTO riwayat_review (game_id, user_id, status_lama, status_baru, catatan) VALUES ('$gameid', '$userid', '$statuslama', '$statusbaru', '$catatan')");
}

function selesaikan_pesanan($koneksi, $kode){
    mysqli_query($koneksi, "UPDATE pesanan SET status='berhasil', paid_at=NOW() WHERE kode_transaksi='$kode' AND status='pending'");
    if(mysqli_affected_rows($koneksi) != 1){
        return;
    }

    $hasil = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE kode_transaksi='$kode'");
    $pesanan = mysqli_fetch_assoc($hasil);
    $userid = $pesanan['user_id'];

    if(isset($pesanan['voucher_id']) && $pesanan['voucher_id'] != null){
        $voucherdipakai = (int) $pesanan['voucher_id'];
        mysqli_query($koneksi, "UPDATE voucher SET terpakai = terpakai + 1 WHERE id=$voucherdipakai");
    }

    if($pesanan['tipe'] == 'game'){
        $gameid = $pesanan['game_id'];
        $penerimaid = (int) $userid;
        if(isset($pesanan['penerima_id']) && $pesanan['penerima_id'] != null){
            $cekpenerima = mysqli_query($koneksi, "SELECT id FROM users WHERE id=" . (int) $pesanan['penerima_id']);
            if(mysqli_num_rows($cekpenerima) > 0){
                $penerimaid = (int) $pesanan['penerima_id'];
            }
        }
        mysqli_query($koneksi, "INSERT IGNORE INTO perpustakaan (user_id, game_id) VALUES ('$penerimaid', '$gameid')");

        if($penerimaid != (int) $userid){
            kirim_pesan_hadiah($koneksi, $userid, $penerimaid, $gameid);
        }
    } else {
        $koderedeem = 'LTR-' . random_int(1000, 9999) . '-' . random_int(1000, 9999);
        mysqli_query($koneksi, "UPDATE pesanan SET kode_redeem='$koderedeem' WHERE kode_transaksi='$kode'");
    }
}

function perbarui_status_midtrans($koneksi, $kode){
    $hasil = midtrans_kirim('GET', '/v2/' . $kode . '/status');

    if($hasil == null || !isset($hasil['transaction_status'])){
        return 'pending';
    }

    $status = $hasil['transaction_status'];

    if($status == 'settlement' || $status == 'capture'){
        selesaikan_pesanan($koneksi, $kode);
        return 'berhasil';
    }
    if($status == 'expire' || $status == 'cancel' || $status == 'deny' || $status == 'failure'){
        mysqli_query($koneksi, "UPDATE pesanan SET status='gagal' WHERE kode_transaksi='$kode' AND status='pending'");
        return 'gagal';
    }
    return 'pending';
}

function hitung_voucher($koneksi, $kode, $subtotal, $userid){
    $kode = strtoupper(trim($kode));
    $kodeaman = mysqli_real_escape_string($koneksi, $kode);

    $hasil = mysqli_query($koneksi, "SELECT * FROM voucher WHERE kode='$kodeaman'");
    $v = mysqli_fetch_assoc($hasil);

    if($v == null){
        return array('ok' => false, 'pesan' => 'Kode voucher tidak ditemukan', 'diskon' => 0, 'voucher_id' => 'NULL');
    }
    if($v['status'] != 'aktif'){
        return array('ok' => false, 'pesan' => 'Voucher ini sudah tidak aktif', 'diskon' => 0, 'voucher_id' => 'NULL');
    }
    if($v['berlaku_sampai'] != null && $v['berlaku_sampai'] < date('Y-m-d')){
        return array('ok' => false, 'pesan' => 'Voucher ini sudah kedaluwarsa', 'diskon' => 0, 'voucher_id' => 'NULL');
    }
    if($v['kuota'] > 0 && $v['terpakai'] >= $v['kuota']){
        return array('ok' => false, 'pesan' => 'Kuota voucher ini sudah habis', 'diskon' => 0, 'voucher_id' => 'NULL');
    }
    if($subtotal < $v['min_belanja']){
        return array('ok' => false, 'pesan' => 'Voucher ini berlaku untuk belanja minimal ' . rupiah($v['min_belanja']), 'diskon' => 0, 'voucher_id' => 'NULL');
    }

    if($v['tipe'] == 'persen'){
        $diskon = floor($subtotal * $v['nilai'] / 100);
    } else {
        $diskon = $v['nilai'];
    }

    if($diskon > $subtotal - 1000){
        $diskon = $subtotal - 1000;
    }
    if($diskon < 0){
        $diskon = 0;
    }

    return array('ok' => true, 'pesan' => 'Voucher ' . $v['kode'] . ' dipakai', 'diskon' => (int) $diskon, 'voucher_id' => (int) $v['id']);
}

function adalah_teman($koneksi, $a, $b){
    $a = (int) $a;
    $b = (int) $b;
    $hasil = mysqli_query($koneksi, "SELECT id FROM pertemanan WHERE status='diterima' AND ((pengirim_id=$a AND penerima_id=$b) OR (pengirim_id=$b AND penerima_id=$a))");
    return $hasil && mysqli_num_rows($hasil) > 0;
}

function cari_user_by_kode($koneksi, $kode){
    $stmt = mysqli_prepare($koneksi, "SELECT id, kode_user, nama FROM users WHERE kode_user=?");
    mysqli_stmt_bind_param($stmt, 's', $kode);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($hasil);
}

function kirim_pesan_hadiah($koneksi, $pengirimid, $penerimaid, $gameid){
    try {
        $hasil = mysqli_query($koneksi, "SELECT judul FROM game WHERE id=" . (int) $gameid);
        $game = mysqli_fetch_assoc($hasil);
        $isi = 'Aku kirim game ' . $game['judul'] . ' sebagai hadiah untukmu. Cek di Perpustakaan ya!';
        $pengirimid = (int) $pengirimid;
        $penerimaid = (int) $penerimaid;

        $stmt = mysqli_prepare($koneksi, "INSERT INTO pesan (pengirim_id, penerima_id, isi) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iis', $pengirimid, $penerimaid, $isi);
        mysqli_stmt_execute($stmt);
    } catch (Throwable $e) {}
}

?>