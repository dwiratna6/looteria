<?php
include '../includes/fungsi.php';

if(!isset($_SESSION['user_id'])){
    header('location: ../masuk.php');
    exit;
}
if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('location: ../jelajah.php');
    exit;
}

$userid = (int) $_SESSION['user_id'];
$tipe = $_POST['tipe'];
$gameid = (int) $_POST['game_id'];
$metode = $_POST['metode'];

if($tipe == 'game'){
    $halamanasal = '../game.php?id=' . $gameid;
} else {
    $halamanasal = '../topup.php?game=' . $gameid;
}

$daftarmetode = array('QRIS', 'Bank');
if(!in_array($metode, $daftarmetode)){
    kembali($halamanasal, 'Pilih metode pembayaran', 'danger');
}

$hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$gameid AND status='terbit'");
$game = mysqli_fetch_assoc($hasil);
if($game == null){
    kembali('../jelajah.php', 'Game tidak tersedia', 'danger');
}

$produkid = 'NULL';
$idpemaingame = '';
$jumlahbeli = 1;
$penerimaid = 'NULL';

if($tipe == 'game'){
    if($game['tipe_harga'] == 'gratis'){
        kembali($halamanasal, 'Game ini gratis, langsung unduh saja', 'danger');
    }
    if($game['dev_id'] == $userid){
        kembali($halamanasal, 'Kamu pemilik game ini, tidak perlu membeli', 'danger');
    }
    if(adalah_admin()){
        kembali($halamanasal, 'Admin bisa mengunduh game lewat halaman review tanpa membeli', 'danger');
    }

    $kodepenerima = trim($_POST['penerima'] ?? '');

    if($kodepenerima == ''){
        $cek = mysqli_query($koneksi, "SELECT id FROM perpustakaan WHERE user_id=$userid AND game_id=$gameid");
        if(mysqli_num_rows($cek) > 0){
            kembali($halamanasal, 'Kamu sudah memiliki game ini', 'danger');
        }
    } else {
        $penerima = cari_user_by_kode($koneksi, $kodepenerima);
        if($penerima == null || !adalah_teman($koneksi, $userid, $penerima['id'])){
            kembali($halamanasal, 'Hadiah hanya bisa dikirim ke teman', 'danger');
        }
        if($penerima['id'] == $game['dev_id']){
            kembali($halamanasal, $penerima['nama'] . ' adalah pembuat game ini', 'danger');
        }
        $cek = mysqli_query($koneksi, "SELECT id FROM perpustakaan WHERE user_id=" . (int) $penerima['id'] . " AND game_id=$gameid");
        if(mysqli_num_rows($cek) > 0){
            kembali($halamanasal, $penerima['nama'] . ' sudah memiliki game ini', 'danger');
        }
        $cekkolom = mysqli_query($koneksi, "SHOW COLUMNS FROM pesanan LIKE 'penerima_id'");
        if(mysqli_num_rows($cekkolom) == 0){
            kembali($halamanasal, 'Fitur hadiah belum aktif. Jalankan database/update_hadiah.sql', 'danger');
        }
        $penerimaid = (int) $penerima['id'];
    }

    $total = (int) $game['harga'];
    if($game['tipe_harga'] == 'sesukamu'){
        $total = (int) $_POST['jumlah_bayar'];
        if($total < $game['harga']){
            kembali($halamanasal, 'Pembayaran minimal ' . rupiah($game['harga']), 'danger');
        }
    }
    $namaitem = $game['judul'];
    if($penerimaid != 'NULL'){
        $namaitem = $namaitem . ' (hadiah untuk ' . $penerima['nama'] . ')';
    }

} else {
    $produkid = (int) $_POST['produk_id'];
    $idpemaingame = trim($_POST['id_pemain']);

    $hasil = mysqli_query($koneksi, "SELECT * FROM produk WHERE id=$produkid AND game_id=$gameid AND aktif=1");
    $produk = mysqli_fetch_assoc($hasil);
    if($produk == null){
        kembali($halamanasal, 'Pilih mata uang atau item terlebih dahulu', 'danger');
    }

    $hasil = mysqli_query($koneksi, "SELECT kode_user FROM users WHERE id=$userid");
    $akun = mysqli_fetch_assoc($hasil);
    $idakun = $akun['kode_user'];

    if(strlen($idpemaingame) < strlen($idakun)){
        kembali($halamanasal, 'ID pemain kurang lengkap. Salin ID dari halaman Profil', 'danger');
    }
    if($idpemaingame !== $idakun){
        kembali($halamanasal, 'ID pemain tidak ditemukan. Gunakan ID yang sama persis dengan ID di Profil', 'danger');
    }

    $jumlahbeli = (int) $_POST['jumlah_beli'];
    if($jumlahbeli < 1 || $jumlahbeli > 99){
        kembali($halamanasal, 'Jumlah beli harus 1 sampai 99', 'danger');
    }

    $total = (int) $produk['harga'] * $jumlahbeli;
    $namaitem = $game['judul'] . ' - ' . $produk['nama'];
    if($jumlahbeli > 1){
        $namaitem = $namaitem . ' x' . $jumlahbeli;
    }
}

$voucherid = 'NULL';
$diskon = 0;
if($tipe == 'produk' && isset($_POST['kode_voucher']) && trim($_POST['kode_voucher']) != ''){
    $cekvoucher = hitung_voucher($koneksi, $_POST['kode_voucher'], $total, $userid);
    if(!$cekvoucher['ok']){
        kembali($halamanasal, $cekvoucher['pesan'], 'danger');
    }
    $voucherid = $cekvoucher['voucher_id'];
    $diskon = $cekvoucher['diskon'];
    $total = $total - $diskon;
}

if(!MIDTRANS_AKTIF){
    kembali($halamanasal, 'Pembayaran belum aktif. Isi Server Key Midtrans di config/midtrans.php', 'danger');
}

if($total < 1000){
    kembali($halamanasal, 'Total pembayaran minimal IDR 1.000', 'danger');
}

$kode = 'LTR' . date('ymd') . random_int(100000, 999999);

$kodebayar = '';
$qrurl = '';
$linkapp = '';

if(MIDTRANS_AKTIF){
    $hasil = mysqli_query($koneksi, "SELECT nama, email FROM users WHERE id=$userid");
    $user = mysqli_fetch_assoc($hasil);

    $respon = midtrans_charge($kode, $total, $metode, $namaitem, $user['nama'], $user['email']);

    if($respon == null || !isset($respon['status_code']) || $respon['status_code'] != '201'){
        $alasan = 'tidak ada jawaban dari Midtrans';
        if(isset($respon['status_message'])){
            $alasan = $respon['status_message'];
        }
        if(isset($respon['validation_messages'])){
            $alasan = $alasan . ' ' . implode(', ', $respon['validation_messages']);
        }
        if(strpos(MIDTRANS_URL, 'sandbox') !== false && strpos(MIDTRANS_SERVER_KEY, 'SB-') !== 0){
            $alasan = $alasan . ' (Server Key tidak diawali SB-, kemungkinan bukan key Sandbox)';
        }
        kembali($halamanasal, 'Gagal membuat pembayaran: ' . $alasan, 'danger');
    }

    if($metode == 'QRIS'){
        foreach($respon['actions'] as $aksi){
            if($aksi['name'] == 'generate-qr-code'){
                $qrurl = $aksi['url'];
            }
            if($aksi['name'] == 'deeplink-redirect'){
                $linkapp = $aksi['url'];
            }
        }
        if($qrurl == ''){
            kembali($halamanasal, 'Kode QR tidak diterima dari Midtrans, coba lagi', 'danger');
        }
    } else {
        if(!isset($respon['va_numbers'][0]['va_number'])){
            kembali($halamanasal, 'Nomor Virtual Account tidak diterima dari Midtrans, coba lagi', 'danger');
        }
        $kodebayar = $respon['va_numbers'][0]['va_number'];
    }
}

$namaitem = mysqli_real_escape_string($koneksi, $namaitem);
$idpemaingame = mysqli_real_escape_string($koneksi, $idpemaingame);
$kodebayar = mysqli_real_escape_string($koneksi, $kodebayar);
$qrurl = mysqli_real_escape_string($koneksi, $qrurl);
$linkapp = mysqli_real_escape_string($koneksi, $linkapp);

$kolomhadiah = '';
$nilaihadiah = '';
if($penerimaid != 'NULL'){
    $kolomhadiah = ', penerima_id';
    $nilaihadiah = ', ' . $penerimaid;
}

$simpan = "INSERT INTO pesanan (kode_transaksi, user_id, tipe, game_id, produk_id, nama_item, jumlah_beli, id_pemain_game, total, voucher_id, diskon, metode, kode_bayar, qr_url, link_app$kolomhadiah)
           VALUES ('$kode', $userid, '$tipe', $gameid, $produkid, '$namaitem', $jumlahbeli, '$idpemaingame', $total, $voucherid, $diskon, '$metode', '$kodebayar', '$qrurl', '$linkapp'$nilaihadiah)";

if(!mysqli_query($koneksi, $simpan)){
    kembali($halamanasal, 'Gagal menyimpan pesanan, coba lagi', 'danger');
}

header('location: ../pembayaran.php?kode=' . $kode);
exit;

?>