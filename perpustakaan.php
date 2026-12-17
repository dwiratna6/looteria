<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];

$game = mysqli_query($koneksi, "SELECT g.id, g.judul, g.versi, g.cover, g.status FROM perpustakaan p JOIN game g ON g.id = p.game_id WHERE p.user_id = $userid ORDER BY p.id DESC");

$item = mysqli_query($koneksi, "SELECT * FROM pesanan WHERE user_id = $userid AND tipe = 'produk' AND status = 'berhasil' ORDER BY id DESC");

$judul = 'Perpustakaan';
$bodyclass = 'latar-langit';
$menuaktif = 'perpustakaan';
$css = 'css/katalog.css';

include 'includes/header.php';
?>
<main class="container halaman-katalog">
    <h1 class="judul-halaman">Perpustakaan</h1>
    <?php tampilkan_pesan(); ?>

    <h2 class="judul-bagian">Game Saya</h2>
    <?php if(mysqli_num_rows($game) == 0){ ?>
    <p class="kosong">Belum ada game. <a href="jelajah.php">Jelajahi game</a></p>
    <?php } else { ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php while($g = mysqli_fetch_assoc($game)){ ?>
        <div class="col">
            <div class="kartu-game">
                <img src="assets/cover/<?php echo htmlspecialchars($g['cover']); ?>" alt="">
                <div class="isi">
                    <b><?php echo htmlspecialchars($g['judul']); ?></b>
                    <span class="kecil">v<?php echo htmlspecialchars($g['versi']); ?></span>
                    <a class="btn btn-kecil mt-2" href="proses/unduh.php?id=<?php echo $g['id']; ?>">Unduh</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

    <h2 class="judul-bagian mt-5">Mata Uang &amp; Item</h2>
    <section class="kotak">
        <?php if(mysqli_num_rows($item) == 0){ ?>
        <p class="kosong">Belum ada pembelian item atau mata uang.</p>
        <?php } else { ?>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Tanggal</th><th>Item</th><th>ID Pemain</th><th>Kode Redeem</th></tr></thead>
                <tbody>
                    <?php while($i = mysqli_fetch_assoc($item)){ ?>
                    <tr>
                        <td><?php echo date('d/m/Y', strtotime($i['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($i['nama_item']); ?></td>
                        <td><?php echo htmlspecialchars($i['id_pemain_game']); ?></td>
                        <td><?php echo htmlspecialchars($i['kode_redeem']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
