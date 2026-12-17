<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';

if(!isset($_GET['kode'])){
    header('location: riwayat.php');
    exit;
}

$kode = mysqli_real_escape_string($koneksi, $_GET['kode']);
$userid = (int) $_SESSION['user_id'];

$hasil = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE kode_transaksi='$kode' AND user_id=$userid");
$p = mysqli_fetch_assoc($hasil);

if($p == null){
    kembali('riwayat.php', 'Pesanan tidak ditemukan', 'danger');
}

$namavoucher = '';
if($p['voucher_id'] != null){
    $hasilv = mysqli_query($koneksi, "SELECT kode FROM voucher WHERE id=" . (int) $p['voucher_id']);
    $v = mysqli_fetch_assoc($hasilv);
    if($v != null){
        $namavoucher = ' (' . $v['kode'] . ')';
    }
}

$sandbox = (strpos(MIDTRANS_URL, 'sandbox') !== false);

$judul = 'Pembayaran';
$bodyclass = 'latar-langit';
$menuaktif = '';
$css = 'css/auth.css';
$js = 'js/pembayaran.js';

include 'includes/header.php';
?>
<main class="halaman-form">
    <section class="kotak form">
        <h2>Pembayaran</h2>

        <input type="hidden" id="kode-transaksi" value="<?php echo $p['kode_transaksi']; ?>">
        <input type="hidden" id="status-awal" value="<?php echo $p['status']; ?>">

        <?php if($p['status'] == 'pending'){ ?>

            <?php if($p['metode'] == 'QRIS'){ ?>
            <p class="small text-center">Buka aplikasi e-wallet atau mobile banking di HP kamu, pilih Scan / Bayar, lalu pindai kode QR ini.</p>
            <div class="text-center"><img class="kode-qr" src="<?php echo htmlspecialchars($p['qr_url']); ?>" alt="Kode QRIS"></div>
            <?php if($p['link_app'] != ''){ ?>
            <a class="btn btn-garis" href="<?php echo htmlspecialchars($p['link_app']); ?>">Buka aplikasi (jika memakai HP ini)</a>
            <?php } ?>
            <?php if($sandbox){ ?>
            <p class="small text-center mt-2">Mode uji coba: bayar lewat <a href="https://simulator.sandbox.midtrans.com/v2/qris/index" target="_blank" rel="noopener">QRIS Simulator Midtrans</a> (tempel alamat gambar QR di atas).</p>
            <?php } ?>

            <?php } elseif($p['metode'] == 'Bank'){ ?>
            <p class="small text-center">Transfer ke Virtual Account BCA berikut melalui ATM atau mobile banking.</p>
            <div class="kode-bayar" id="kode-va"><?php echo htmlspecialchars($p['kode_bayar']); ?></div>
            <button type="button" class="btn btn-garis tombol-salin-va" id="tombol-salin-va">Salin Kode VA</button>
            <?php if($sandbox){ ?>
            <p class="small text-center">Mode uji coba: bayar lewat <a href="https://simulator.sandbox.midtrans.com/bca/va/index" target="_blank" rel="noopener">BCA Virtual Account Simulator Midtrans</a> (tempel nomor VA di atas).</p>
            <?php } ?>

            <?php } else { ?>
            <p class="small text-center">Kode pembayaran:</p>
            <div class="kode-bayar"><?php echo htmlspecialchars($p['kode_bayar']); ?></div>
            <?php } ?>

        <?php } ?>

        <div class="baris-info"><span>Kode Transaksi</span><span><?php echo $p['kode_transaksi']; ?></span></div>
        <div class="baris-info"><span>Item</span><span><?php echo htmlspecialchars($p['nama_item']); ?></span></div>
        <?php if($p['tipe'] == 'produk'){ ?>
        <div class="baris-info"><span>ID Pemain</span><span><?php echo htmlspecialchars($p['id_pemain_game']); ?></span></div>
        <div class="baris-info"><span>Jumlah</span><span><?php echo $p['jumlah_beli']; ?></span></div>
        <?php } ?>
        <div class="baris-info"><span>Metode</span><span><?php echo $p['metode']; ?></span></div>
        <?php if($p['diskon'] > 0){ ?>
        <div class="baris-info"><span>Harga</span><span><?php echo rupiah($p['total'] + $p['diskon']); ?></span></div>
        <div class="baris-info"><span>Diskon<?php echo htmlspecialchars($namavoucher); ?></span><span>- <?php echo rupiah($p['diskon']); ?></span></div>
        <?php } ?>
        <div class="baris-info"><span>Total</span><span><?php echo rupiah($p['total']); ?></span></div>
        <div class="baris-info"><span>Status</span><span class="status <?php echo $p['status']; ?>" id="status-teks"><?php echo label_status_pesanan($p['status']); ?></span></div>

        <?php tampilkan_pesan(); ?>

        <?php if($p['status'] == 'pending'){ ?>
            <p class="small text-center mt-3">Halaman ini memeriksa pembayaran ke Midtrans otomatis, tidak perlu ditutup. Pesanan yang tidak dibayar akan kedaluwarsa sendiri.</p>

        <?php } elseif($p['status'] == 'berhasil'){ ?>
            <?php if($p['tipe'] == 'game'){ ?>
            <p class="small text-center">Pembayaran berhasil. Game sudah masuk ke perpustakaanmu.</p>
            <a class="btn" href="perpustakaan.php">Buka Perpustakaan</a>
            <?php } else { ?>
            <p class="small text-center">Pembayaran berhasil. Kode redeem kamu:</p>
            <div class="kode-bayar"><?php echo htmlspecialchars($p['kode_redeem']); ?></div>
            <a class="btn" href="perpustakaan.php">Lihat di Perpustakaan</a>
            <?php } ?>

        <?php } else { ?>
            <p class="small text-center">Pembayaran gagal atau kedaluwarsa.</p>
            <a class="btn" href="riwayat.php">Lihat Riwayat</a>
        <?php } ?>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
