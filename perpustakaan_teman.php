<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];

$teman = cari_user_by_kode($koneksi, $_GET['teman'] ?? '');

if($teman == null || !adalah_teman($koneksi, $userid, $teman['id'])){
    kembali('teman.php', 'Kamu hanya bisa melihat perpustakaan teman', 'danger');
}
$temanid = (int) $teman['id'];

$hasil = mysqli_query($koneksi, "SELECT g.*, k.nama AS nama_kategori
    FROM perpustakaan p JOIN game g ON g.id = p.game_id JOIN kategori k ON k.id = g.kategori_id
    WHERE p.user_id = $temanid AND g.status = 'terbit'
    ORDER BY p.id DESC");

$judul = 'Perpustakaan ' . $teman['nama'];
$bodyclass = 'latar-langit';
$menuaktif = 'teman';
$css = 'css/katalog.css';

include 'includes/header.php';
?>
<main class="container halaman-katalog">
    <a class="btn btn-kecil btn-garis" href="teman.php">&larr; Teman</a>
    <h1 class="judul-halaman mt-3">Perpustakaan <?php echo htmlspecialchars($teman['nama']); ?></h1>

    <?php if(mysqli_num_rows($hasil) == 0){ ?>
    <p class="kosong"><?php echo htmlspecialchars($teman['nama']); ?> belum punya game.</p>
    <?php } else { ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php while($g = mysqli_fetch_assoc($hasil)){ include 'includes/kartu_game.php'; } ?>
    </div>
    <?php } ?>
</main>
<?php include 'includes/footer.php'; ?>
