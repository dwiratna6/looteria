<?php
include 'includes/fungsi.php';

$hasil = mysqli_query($koneksi, "SELECT g.*, k.nama AS nama_kategori FROM game g JOIN kategori k ON k.id = g.kategori_id WHERE g.status='terbit' ORDER BY g.id DESC LIMIT 8");

$judul = 'Beranda';
$bodyclass = 'latar-langit';
$menuaktif = 'index';
$css = 'css/katalog.css';

include 'includes/header.php';
?>
<main class="beranda container">
    <?php tampilkan_pesan(); ?>

    <section class="hero text-center">
        <h1 class="judul-besar">Looteria</h1>
        <p class="tagline">MARKETPLACE GAME PIXEL</p>
        <a class="tombol-download" href="jelajah.php">Jelajahi Game</a>
    </section>

    <h2 class="judul-bagian">Game Terbaru</h2>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php while($g = mysqli_fetch_assoc($hasil)){ ?>
        <?php include 'includes/kartu_game.php'; ?>
        <?php } ?>
    </div>

    <section class="kotak ajakan">
        <div>
            <h2>Punya game?</h2>
            <p class="mb-0">Unggah game kamu, jual mata uang dan item-nya, lalu pantau status review-nya.</p>
        </div>
        <a class="btn" href="dev/upload.php">Unggah Game</a>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
