<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];
$hasil = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE user_id='$userid' ORDER BY id DESC");

$judul = 'Riwayat';
$bodyclass = 'latar-langit';
$menuaktif = 'riwayat';
$css = 'css/riwayat.css';

include 'includes/header.php';
?>
<main class="halaman-riwayat">
    <section class="kotak">
        <h1 class="judul-halaman kecil">Riwayat Transaksi</h1>

        <?php tampilkan_pesan(); ?>

        <?php if(mysqli_num_rows($hasil) == 0){ ?>
        <p class="kosong">Belum ada transaksi. <a href="jelajah.php">Jelajahi game</a></p>
        <?php } else { ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode</th>
                        <th>Item</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($hasil)){ ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($r['created_at'])); ?></td>
                        <td><?php echo $r['kode_transaksi']; ?></td>
                        <td><?php echo htmlspecialchars($r['nama_item']); ?></td>
                        <td><?php echo $r['metode']; ?></td>
                        <td><?php echo rupiah($r['total']); ?></td>
                        <td><span class="status <?php echo $r['status']; ?>"><?php echo label_status_pesanan($r['status']); ?></span></td>
                        <td>
                            <?php if($r['status'] == 'pending'){ ?>
                            <a class="btn btn-kecil" href="pembayaran.php?kode=<?php echo urlencode($r['kode_transaksi']); ?>">Bayar</a>
                            <?php } else { ?>
                            -
                            <?php } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
