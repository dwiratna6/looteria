<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/admin_check.php';

$judul = 'Review Game';
$bodyclass = 'latar-langit';
$menuaktif = 'admin';
$menuadmin = 'review';
$css = 'css/dev.css';

$game = null;
if(isset($_GET['id'])){
    $id = (int) $_GET['id'];
    $hasil = mysqli_query($koneksi, "SELECT g.*, k.nama AS nama_kategori, u.nama AS nama_dev, u.email AS email_dev FROM game g JOIN kategori k ON k.id = g.kategori_id JOIN users u ON u.id = g.dev_id WHERE g.id=$id");
    $game = mysqli_fetch_assoc($hasil);
}

if($game != null){
    $genre = mysqli_query($koneksi, "SELECT gr.nama FROM game_genre gg JOIN genre gr ON gr.id = gg.genre_id WHERE gg.game_id=$id");
    $platform = mysqli_query($koneksi, "SELECT p.nama FROM game_platform gp JOIN platform p ON p.id = gp.platform_id WHERE gp.game_id=$id");
    $riwayat = mysqli_query($koneksi, "SELECT r.*, u.nama FROM riwayat_review r LEFT JOIN users u ON u.id = r.user_id WHERE r.game_id=$id ORDER BY r.id DESC");

    include '../includes/header.php';
?>
<main class="container halaman-dev">
    <div class="baris-judul">
        <h1 class="judul-halaman"><?php echo htmlspecialchars($game['judul']); ?></h1>
        <a class="btn btn-garis" href="review.php">Kembali</a>
    </div>
    <?php tampilkan_pesan(); ?>
    <?php include 'includes/admin_header.php'; ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="kotak">
                <img class="cover-besar" src="../assets/cover/<?php echo htmlspecialchars($game['cover']); ?>" alt="">
                <p class="mt-3">
                    Status: <span class="status <?php echo $game['status']; ?>"><?php echo label_status_game($game['status']); ?></span><br>
                    Developer: <?php echo htmlspecialchars($game['nama_dev']); ?> (<?php echo htmlspecialchars($game['email_dev']); ?>)<br>
                    Kategori: <?php echo htmlspecialchars($game['nama_kategori']); ?> &middot; Versi <?php echo htmlspecialchars($game['versi']); ?><br>
                    Harga: <?php echo label_harga($game); ?>
                </p>
                <p>
                    <?php while($gr = mysqli_fetch_assoc($genre)){ ?><span class="label-kecil"><?php echo htmlspecialchars($gr['nama']); ?></span> <?php } ?>
                    <?php while($pl = mysqli_fetch_assoc($platform)){ ?><span class="label-kecil platform"><?php echo htmlspecialchars($pl['nama']); ?></span> <?php } ?>
                </p>
                <h2 class="judul-bagian">Deskripsi</h2>
                <p><?php echo nl2br(htmlspecialchars($game['deskripsi'])); ?></p>
                <?php if($game['spesifikasi'] != ''){ ?>
                <h2 class="judul-bagian">Spesifikasi</h2>
                <p class="kecil"><?php echo nl2br(htmlspecialchars($game['spesifikasi'])); ?></p>
                <?php } ?>
                <p class="mb-0">File: <?php echo htmlspecialchars($game['nama_file']); ?> (<?php echo round($game['ukuran'] / 1048576, 1); ?> MB)</p>
                <?php if($game['file_game'] != ''){ ?>
                <a class="btn btn-garis mt-2" href="../proses/unduh.php?id=<?php echo $game['id']; ?>">Unduh untuk diperiksa</a>
                <?php } ?>
            </section>
        </div>

        <div class="col-lg-5">
            <?php if($game['status'] == 'draft'){ ?>
            <section class="kotak"><p class="kosong">Game ini masih draft, belum diajukan developer.</p></section>
            <?php } else { ?>
            <form class="kotak" method="post" action="../proses/review_proses.php">
                <input type="hidden" name="id" value="<?php echo $game['id']; ?>">
                <h2 class="judul-bagian">Ubah status</h2>

                <label for="status" class="form-label">Status baru</label>
                <select class="form-select" id="status" name="status">
                    <option value="direview">Sedang direview</option>
                    <option value="revisi">Perlu revisi</option>
                    <option value="ditolak">Ditolak</option>
                    <option value="terbit">Setujui dan terbitkan</option>
                    <option value="ditangguhkan">Tangguhkan</option>
                </select>

                <label for="catatan" class="form-label">Catatan untuk developer (wajib untuk revisi, ditolak, ditangguhkan)</label>
                <textarea class="form-control" id="catatan" name="catatan" rows="4"></textarea>

                <button type="submit" name="simpan" class="btn mt-3 w-100">Simpan</button>
            </form>
            <?php } ?>

            <section class="kotak mt-4">
                <h2 class="judul-bagian">Riwayat</h2>
                <?php while($r = mysqli_fetch_assoc($riwayat)){ ?>
                <p class="kecil"><?php echo date('d/m/Y H:i', strtotime($r['created_at'])); ?> &middot; <?php echo $r['status_lama']; ?> &rarr; <?php echo $r['status_baru']; ?> (<?php echo htmlspecialchars($r['nama']); ?>)<?php if($r['catatan'] != ''){ echo '<br>' . htmlspecialchars($r['catatan']); } ?></p>
                <?php } ?>
            </section>
        </div>
    </div>
</main>
<?php
    include '../includes/footer.php';
    exit;
}

$filter = 'antrian';
if(isset($_GET['f'])){
    $filter = $_GET['f'];
}

$daftarstatus = array('diajukan', 'direview', 'revisi', 'ditolak', 'terbit', 'disembunyikan', 'ditangguhkan');
if($filter == 'antrian'){
    $where = "g.status IN ('diajukan','direview')";
} elseif(in_array($filter, $daftarstatus)){
    $where = "g.status='$filter'";
} else {
    $filter = 'semua';
    $where = "g.status != 'draft'";
}

$hasil = mysqli_query($koneksi, "SELECT g.id, g.judul, g.status, g.created_at, u.nama FROM game g JOIN users u ON u.id = g.dev_id WHERE $where ORDER BY g.id DESC");

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <h1 class="judul-halaman">Review Game</h1>
    <?php tampilkan_pesan(); ?>
    <?php include 'includes/admin_header.php'; ?>

    <section class="kotak">
        <div class="filter-status">
            <a class="btn btn-kecil <?php if($filter != 'antrian'){ echo 'btn-garis'; } ?>" href="review.php?f=antrian">Antrian</a>
            <?php foreach($daftarstatus as $s){ ?>
            <a class="btn btn-kecil <?php if($filter != $s){ echo 'btn-garis'; } ?>" href="review.php?f=<?php echo $s; ?>"><?php echo label_status_game($s); ?></a>
            <?php } ?>
            <a class="btn btn-kecil <?php if($filter != 'semua'){ echo 'btn-garis'; } ?>" href="review.php?f=semua">Semua</a>
        </div>

        <?php if(mysqli_num_rows($hasil) == 0){ ?>
        <p class="kosong">Tidak ada game dengan status ini.</p>
        <?php } else { ?>
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Game</th><th>Developer</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
                <tbody>
                    <?php while($g = mysqli_fetch_assoc($hasil)){ ?>
                    <tr>
                        <td><?php echo htmlspecialchars($g['judul']); ?></td>
                        <td><?php echo htmlspecialchars($g['nama']); ?></td>
                        <td><span class="status <?php echo $g['status']; ?>"><?php echo label_status_game($g['status']); ?></span></td>
                        <td><?php echo date('d/m/Y', strtotime($g['created_at'])); ?></td>
                        <td>
                            <div class="aksi-baris">
                                <a class="btn btn-kecil" href="review.php?id=<?php echo $g['id']; ?>">Review</a>
                                <form method="post" action="../proses/game_hapus.php" onsubmit="return confirm('Hapus game ini beserta file dan produknya? Tindakan ini tidak bisa dibatalkan.');">
                                    <input type="hidden" name="id" value="<?php echo $g['id']; ?>">
                                    <button type="submit" class="btn btn-kecil btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </section>
</main>
<?php include '../includes/footer.php'; ?>
