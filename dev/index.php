<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];
$hasil = mysqli_query($koneksi, "SELECT g.*, k.nama AS nama_kategori FROM game g JOIN kategori k ON k.id = g.kategori_id WHERE g.dev_id = $userid ORDER BY g.id DESC");

$judul = 'Developer';
$bodyclass = 'latar-langit';
$menuaktif = 'dev';
$css = 'css/dev.css';

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <div class="baris-judul">
        <h1 class="judul-halaman">Game Saya</h1>
        <a class="btn" href="upload.php">Unggah Game</a>
    </div>

    <?php tampilkan_pesan(); ?>

    <section class="kotak">
        <?php if(mysqli_num_rows($hasil) == 0){ ?>
        <p class="kosong">Kamu belum mengunggah game. Klik tombol Unggah Game untuk mulai.</p>
        <?php } else { ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr><th>Game</th><th>Status</th><th>Harga</th><th>Unduhan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php while($g = mysqli_fetch_assoc($hasil)){ ?>
                    <tr>
                        <td>
                            <img class="thumb-kecil" src="../assets/cover/<?php echo htmlspecialchars($g['cover']); ?>" alt="">
                            <?php echo htmlspecialchars($g['judul']); ?>
                        </td>
                        <td><span class="status <?php echo $g['status']; ?>"><?php echo label_status_game($g['status']); ?></span></td>
                        <td><?php echo label_harga($g); ?></td>
                        <td><?php echo $g['jumlah_unduh']; ?></td>
                        <td>
                            <div class="aksi-baris">
                                <?php if($g['status'] == 'draft' || $g['status'] == 'revisi' || $g['status'] == 'ditolak'){ ?>
                                <a class="btn btn-kecil btn-garis" href="upload.php?id=<?php echo $g['id']; ?>">Edit</a>
                                <?php } ?>

                                <?php if($g['status'] == 'draft' || $g['status'] == 'revisi'){ ?>
                                <form method="post" action="../proses/game_status.php">
                                    <input type="hidden" name="id" value="<?php echo $g['id']; ?>">
                                    <button type="submit" name="aksi" value="ajukan" class="btn btn-kecil">Ajukan</button>
                                </form>
                                <?php } ?>

                                <?php if($g['status'] == 'terbit'){ ?>
                                <form method="post" action="../proses/game_status.php">
                                    <input type="hidden" name="id" value="<?php echo $g['id']; ?>">
                                    <button type="submit" name="aksi" value="sembunyikan" class="btn btn-kecil btn-garis">Sembunyikan</button>
                                </form>
                                <?php } ?>

                                <?php if($g['status'] == 'disembunyikan'){ ?>
                                <form method="post" action="../proses/game_status.php">
                                    <input type="hidden" name="id" value="<?php echo $g['id']; ?>">
                                    <button type="submit" name="aksi" value="tampilkan" class="btn btn-kecil">Tampilkan</button>
                                </form>
                                <?php } ?>

                                <a class="btn btn-kecil btn-garis" href="produk.php?game=<?php echo $g['id']; ?>">Produk</a>
                                <a class="btn btn-kecil btn-garis" href="status.php?id=<?php echo $g['id']; ?>">Lacak</a>
                                <a class="btn btn-kecil btn-garis" href="../game.php?id=<?php echo $g['id']; ?>">Lihat</a>

                                <form method="post" action="../proses/game_hapus.php" onsubmit="return confirm('Hapus game ini beserta file dan produknya? Tindakan ini tidak bisa dibatalkan.');">
                                    <input type="hidden" name="id" value="<?php echo $g['id']; ?>">
                                    <button type="submit" class="btn btn-kecil btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php if($g['catatan_admin'] != '' && ($g['status'] == 'revisi' || $g['status'] == 'ditolak' || $g['status'] == 'ditangguhkan')){ ?>
                    <tr>
                        <td colspan="5" class="catatan">Catatan admin: <?php echo htmlspecialchars($g['catatan_admin']); ?></td>
                    </tr>
                    <?php } ?>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } ?>
    </section>
</main>
<?php include '../includes/footer.php'; ?>
