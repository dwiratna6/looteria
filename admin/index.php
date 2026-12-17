<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/admin_check.php';

$hasil = mysqli_query($koneksi, "SELECT COUNT(*) FROM game WHERE status IN ('diajukan','direview')");
$antrian = mysqli_fetch_row($hasil)[0];
$hasil = mysqli_query($koneksi, "SELECT COUNT(*) FROM game WHERE status='terbit'");
$terbit = mysqli_fetch_row($hasil)[0];
$hasil = mysqli_query($koneksi, "SELECT COALESCE(SUM(total),0) FROM pesanan WHERE status='berhasil'");
$pendapatan = mysqli_fetch_row($hasil)[0];
$hasil = mysqli_query($koneksi, "SELECT COUNT(*) FROM users");
$pengguna = mysqli_fetch_row($hasil)[0];

$daftar = mysqli_query($koneksi, "SELECT g.id, g.judul, g.status, u.nama FROM game g JOIN users u ON u.id = g.dev_id WHERE g.status IN ('diajukan','direview') ORDER BY g.id LIMIT 5");

$judul = 'Admin';
$bodyclass = 'latar-langit';
$menuaktif = 'admin';
$menuadmin = 'index';
$css = 'css/dev.css';

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <h1 class="judul-halaman">Panel Admin</h1>
    <?php tampilkan_pesan(); ?>
    <?php include 'includes/admin_header.php'; ?>

    <div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
        <div class="col"><div class="kotak angka"><span>Menunggu review</span><b><?php echo $antrian; ?></b></div></div>
        <div class="col"><div class="kotak angka"><span>Game terbit</span><b><?php echo $terbit; ?></b></div></div>
        <div class="col"><div class="kotak angka"><span>Pendapatan</span><b><?php echo rupiah($pendapatan); ?></b></div></div>
        <div class="col"><div class="kotak angka"><span>Pengguna</span><b><?php echo $pengguna; ?></b></div></div>
    </div>

    <section class="kotak">
        <h2 class="judul-bagian">Antrian review</h2>
        <?php if(mysqli_num_rows($daftar) == 0){ ?>
        <p class="kosong">Tidak ada game yang menunggu review.</p>
        <?php } else { ?>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Game</th><th>Developer</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while($g = mysqli_fetch_assoc($daftar)){ ?>
                    <tr>
                        <td><?php echo htmlspecialchars($g['judul']); ?></td>
                        <td><?php echo htmlspecialchars($g['nama']); ?></td>
                        <td><span class="status <?php echo $g['status']; ?>"><?php echo label_status_game($g['status']); ?></span></td>
                        <td><a class="btn btn-kecil" href="review.php?id=<?php echo $g['id']; ?>">Review</a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </section>
</main>
<?php include '../includes/footer.php'; ?>
