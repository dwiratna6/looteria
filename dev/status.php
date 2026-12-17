<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];

if(!isset($_GET['id'])){
    header('location: index.php');
    exit;
}
$id = (int) $_GET['id'];

$hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$id AND dev_id=$userid");
$game = mysqli_fetch_assoc($hasil);
if($game == null){
    kembali('index.php', 'Game tidak ditemukan', 'danger');
}

$riwayat = mysqli_query($koneksi, "SELECT r.*, u.nama FROM riwayat_review r LEFT JOIN users u ON u.id = r.user_id WHERE r.game_id=$id ORDER BY r.id DESC");

$langkah = array('Draft', 'Diajukan', 'Direview', 'Terbit');

$posisi = 0;
if($game['status'] == 'diajukan'){
    $posisi = 1;
} elseif($game['status'] == 'direview' || $game['status'] == 'revisi' || $game['status'] == 'ditolak'){
    $posisi = 2;
} elseif($game['status'] == 'terbit' || $game['status'] == 'disembunyikan' || $game['status'] == 'ditangguhkan'){
    $posisi = 3;
}

$judul = 'Lacak Review';
$bodyclass = 'latar-langit';
$menuaktif = 'dev';
$css = 'css/dev.css';

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <div class="baris-judul">
        <h1 class="judul-halaman">Lacak Review: <?php echo htmlspecialchars($game['judul']); ?></h1>
        <a class="btn btn-garis" href="index.php">Kembali</a>
    </div>

    <section class="kotak mb-4">
        <div class="langkah">
            <?php foreach($langkah as $nomor => $nama){ ?>
            <div class="<?php if($nomor < $posisi){ echo 'selesai'; } elseif($nomor == $posisi){ echo 'sekarang'; } ?>">
                <span class="bulat"><?php echo $nomor + 1; ?></span>
                <span><?php echo $nama; ?></span>
            </div>
            <?php } ?>
        </div>
        <p class="text-center mb-0">Status sekarang: <span class="status <?php echo $game['status']; ?>"><?php echo label_status_game($game['status']); ?></span></p>

        <?php if($game['catatan_admin'] != '' && ($game['status'] == 'revisi' || $game['status'] == 'ditolak' || $game['status'] == 'ditangguhkan')){ ?>
        <p class="catatan text-center mt-3 mb-0">Catatan admin: <?php echo htmlspecialchars($game['catatan_admin']); ?></p>
        <?php } ?>
    </section>

    <section class="kotak">
        <h2 class="judul-bagian">Riwayat</h2>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Waktu</th><th>Perubahan</th><th>Oleh</th><th>Catatan</th></tr></thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($riwayat)){ ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($r['created_at'])); ?></td>
                        <td><?php echo $r['status_lama']; ?> &rarr; <?php echo $r['status_baru']; ?></td>
                        <td><?php echo htmlspecialchars($r['nama']); ?></td>
                        <td class="text-wrap"><?php echo htmlspecialchars($r['catatan']); ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
<?php include '../includes/footer.php'; ?>
