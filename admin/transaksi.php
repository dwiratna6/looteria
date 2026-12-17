<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/admin_check.php';

$filter = '';
if(isset($_GET['f']) && in_array($_GET['f'], array('pending', 'berhasil', 'gagal'))){
    $filter = $_GET['f'];
}

$sql = "SELECT p.*, u.nama FROM pesanan p JOIN users u ON u.id = p.user_id";
if($filter != ''){
    $sql = $sql . " WHERE p.status='$filter'";
}
$sql = $sql . " ORDER BY p.id DESC";
$hasil = mysqli_query($koneksi, $sql);

$judul = 'Transaksi';
$bodyclass = 'latar-langit';
$menuaktif = 'admin';
$menuadmin = 'transaksi';
$css = 'css/dev.css';

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <h1 class="judul-halaman">Transaksi</h1>
    <?php include 'includes/admin_header.php'; ?>

    <section class="kotak">
        <div class="filter-status">
            <a class="btn btn-kecil <?php if($filter != ''){ echo 'btn-garis'; } ?>" href="transaksi.php">Semua</a>
            <a class="btn btn-kecil <?php if($filter != 'pending'){ echo 'btn-garis'; } ?>" href="transaksi.php?f=pending">Menunggu</a>
            <a class="btn btn-kecil <?php if($filter != 'berhasil'){ echo 'btn-garis'; } ?>" href="transaksi.php?f=berhasil">Berhasil</a>
            <a class="btn btn-kecil <?php if($filter != 'gagal'){ echo 'btn-garis'; } ?>" href="transaksi.php?f=gagal">Gagal</a>
        </div>
        <p class="kecil">Pembayaran diproses otomatis oleh Midtrans. Halaman ini hanya untuk memantau.</p>

        <?php if(mysqli_num_rows($hasil) == 0){ ?>
        <p class="kosong">Belum ada transaksi.</p>
        <?php } else { ?>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Tanggal</th><th>Kode</th><th>Pembeli</th><th>Item</th><th>Metode</th><th>Diskon</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    <?php while($t = mysqli_fetch_assoc($hasil)){ ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($t['created_at'])); ?></td>
                        <td><?php echo $t['kode_transaksi']; ?></td>
                        <td><?php echo htmlspecialchars($t['nama']); ?></td>
                        <td><?php echo htmlspecialchars($t['nama_item']); ?></td>
                        <td><?php echo $t['metode']; ?></td>
                        <td><?php if($t['diskon'] > 0){ echo rupiah($t['diskon']); } else { echo '-'; } ?></td>
                        <td><?php echo rupiah($t['total']); ?></td>
                        <td><span class="status <?php echo $t['status']; ?>"><?php echo label_status_pesanan($t['status']); ?></span></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </section>
</main>
<?php include '../includes/footer.php'; ?>
