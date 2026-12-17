<?php
include 'includes/fungsi.php';

if(!isset($_GET['id'])){
    header('location: jelajah.php');
    exit;
}

$id = (int) $_GET['id'];
$hasil = mysqli_query($koneksi, "SELECT g.*, k.nama AS nama_kategori, u.nama AS nama_dev FROM game g JOIN kategori k ON k.id = g.kategori_id JOIN users u ON u.id = g.dev_id WHERE g.id = $id");
$game = mysqli_fetch_assoc($hasil);

if($game == null){
    kembali('jelajah.php', 'Game tidak ditemukan', 'danger');
}

$pemilik = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $game['dev_id'];
if($game['status'] != 'terbit' && !$pemilik && !adalah_admin()){
    kembali('jelajah.php', 'Game tidak ditemukan', 'danger');
}

$genre = mysqli_query($koneksi, "SELECT gr.nama FROM game_genre gg JOIN genre gr ON gr.id = gg.genre_id WHERE gg.game_id = $id");
$platform = mysqli_query($koneksi, "SELECT p.nama FROM game_platform gp JOIN platform p ON p.id = gp.platform_id WHERE gp.game_id = $id");

$produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE game_id = $id AND aktif = 1 ORDER BY jenis, harga");

$dimiliki = false;
if(isset($_SESSION['user_id'])){
    $userid = (int) $_SESSION['user_id'];
    $cek = mysqli_query($koneksi, "SELECT id FROM perpustakaan WHERE user_id = $userid AND game_id = $id");
    if(mysqli_num_rows($cek) > 0){
        $dimiliki = true;
    }
}

$admin = adalah_admin();

$temanhadiah = null;
if(isset($_SESSION['user_id']) && !$pemilik && !$admin && $game['status'] == 'terbit' && $game['tipe_harga'] != 'gratis'){
    try {
        $devid = (int) $game['dev_id'];
        $temanhadiah = mysqli_query($koneksi, "SELECT u.nama, u.kode_user
            FROM pertemanan p JOIN users u ON u.id = IF(p.pengirim_id=$userid, p.penerima_id, p.pengirim_id)
            WHERE p.status='diterima' AND (p.pengirim_id=$userid OR p.penerima_id=$userid)
            AND u.id <> $devid
            AND u.id NOT IN (SELECT user_id FROM perpustakaan WHERE game_id=$id)
            ORDER BY u.nama");
    } catch (Throwable $e) {
        $temanhadiah = null;
    }
}

$judul = $game['judul'];
$bodyclass = 'latar-langit';
$menuaktif = 'jelajah';
$css = 'css/katalog.css';

include 'includes/header.php';
?>
<main class="container halaman-game">
    <?php tampilkan_pesan(); ?>

    <?php if($game['status'] != 'terbit'){ ?>
    <div class="kotak mb-4">Status game ini: <span class="status <?php echo $game['status']; ?>"><?php echo label_status_game($game['status']); ?></span> (belum tampil untuk pengunjung)</div>
    <?php } ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <section class="kotak">
                <img class="cover-besar" src="assets/cover/<?php echo htmlspecialchars($game['cover']); ?>" alt="">
                <h1 class="judul-halaman kecil mt-3"><?php echo htmlspecialchars($game['judul']); ?></h1>
                <p class="meta">oleh <?php echo htmlspecialchars($game['nama_dev']); ?> &middot; <?php echo htmlspecialchars($game['nama_kategori']); ?> &middot; v<?php echo htmlspecialchars($game['versi']); ?> &middot; <?php echo round($game['ukuran'] / 1048576, 1); ?> MB &middot; <?php echo $game['jumlah_unduh']; ?> unduhan</p>

                <p>
                    <?php while($gr = mysqli_fetch_assoc($genre)){ ?>
                    <span class="label-kecil"><?php echo htmlspecialchars($gr['nama']); ?></span>
                    <?php } ?>
                    <?php while($pl = mysqli_fetch_assoc($platform)){ ?>
                    <span class="label-kecil platform"><?php echo htmlspecialchars($pl['nama']); ?></span>
                    <?php } ?>
                </p>

                <h2 class="judul-bagian">Tentang Game</h2>
                <p><?php echo nl2br(htmlspecialchars($game['deskripsi'])); ?></p>

                <?php if($game['spesifikasi'] != ''){ ?>
                <h2 class="judul-bagian">Spesifikasi</h2>
                <p class="kecil"><?php echo nl2br(htmlspecialchars($game['spesifikasi'])); ?></p>
                <?php } ?>

                <?php if($game['id'] == 1){ ?>
                <a class="btn btn-garis" href="karakter.php">Lihat Karakter Gacharia</a>
                <?php } ?>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="kotak panel-beli">
                <p class="harga-besar"><?php echo label_harga($game); ?></p>

                <?php if($game['tipe_harga'] == 'gratis' || $dimiliki){ ?>
                <a class="btn" href="proses/unduh.php?id=<?php echo $id; ?>">Unduh</a>
                <?php if($dimiliki){ ?><p class="kecil text-center mt-2">Game ini ada di perpustakaanmu</p><?php } ?>

                <?php } elseif($pemilik || $admin){ ?>
                <a class="btn" href="proses/unduh.php?id=<?php echo $id; ?>">Unduh (<?php if($pemilik){ echo 'pemilik game'; } else { echo 'admin'; } ?>)</a>
                <p class="kecil text-center mt-2">Tombol ini khusus <?php if($pemilik){ echo 'pembuat game'; } else { echo 'admin pemeriksa'; } ?>. Pemain lain tetap harus membayar untuk mengunduh.</p>

                <?php } elseif(!isset($_SESSION['user_id'])){ ?>
                <a class="btn" href="masuk.php">Masuk untuk membeli</a>

                <?php } elseif($game['status'] == 'terbit'){ ?>
                <form method="post" action="proses/checkout_proses.php">
                    <input type="hidden" name="tipe" value="game">
                    <input type="hidden" name="game_id" value="<?php echo $id; ?>">

                    <?php if($game['tipe_harga'] == 'sesukamu'){ ?>
                    <label for="jumlah_bayar" class="form-label">Bayar berapa? (minimal <?php echo rupiah($game['harga']); ?>)</label>
                    <input type="number" class="form-control" id="jumlah_bayar" name="jumlah_bayar" min="<?php echo $game['harga']; ?>" step="1000" value="<?php echo $game['harga']; ?>">
                    <?php } ?>

                    <label for="metode" class="form-label">Metode pembayaran</label>
                    <select class="form-select" id="metode" name="metode">
                        <option value="QRIS">QRIS (scan lewat HP)</option>
                        <option value="Bank">Transfer Bank (Virtual Account)</option>
                    </select>

                    <button type="submit" class="btn mt-3 w-100">Beli</button>
                </form>
                <?php } ?>
            </section>

            <?php if($temanhadiah !== null){ ?>
            <section class="kotak mt-4">
                <h2 class="judul-bagian">Beli untuk teman</h2>
                <?php if(mysqli_num_rows($temanhadiah) == 0){ ?>
                <p class="kecil">Belum ada teman yang bisa menerima game ini. <a href="teman.php">Tambah teman</a></p>
                <?php } else { ?>
                <form method="post" action="proses/checkout_proses.php">
                    <input type="hidden" name="tipe" value="game">
                    <input type="hidden" name="game_id" value="<?php echo $id; ?>">

                    <label for="penerima" class="form-label">Kirim ke</label>
                    <select class="form-select" id="penerima" name="penerima" required>
                        <?php while($t = mysqli_fetch_assoc($temanhadiah)){ ?>
                        <option value="<?php echo htmlspecialchars($t['kode_user']); ?>"><?php echo htmlspecialchars($t['nama']); ?> (<?php echo htmlspecialchars($t['kode_user']); ?>)</option>
                        <?php } ?>
                    </select>

                    <?php if($game['tipe_harga'] == 'sesukamu'){ ?>
                    <label for="jumlah_hadiah" class="form-label">Bayar berapa? (minimal <?php echo rupiah($game['harga']); ?>)</label>
                    <input type="number" class="form-control" id="jumlah_hadiah" name="jumlah_bayar" min="<?php echo $game['harga']; ?>" step="1000" value="<?php echo $game['harga']; ?>">
                    <?php } ?>

                    <label for="metode_hadiah" class="form-label">Metode pembayaran</label>
                    <select class="form-select" id="metode_hadiah" name="metode">
                        <option value="QRIS">QRIS (scan lewat HP)</option>
                        <option value="Bank">Transfer Bank (Virtual Account)</option>
                    </select>

                    <button type="submit" class="btn mt-3 w-100">Kirim sebagai hadiah</button>
                </form>
                <p class="kecil mt-2">Game masuk ke perpustakaan temanmu setelah pembayaran berhasil.</p>
                <?php } ?>
            </section>
            <?php } ?>

            <?php if(mysqli_num_rows($produk) > 0){ ?>
            <section class="kotak mt-4">
                <h2 class="judul-bagian">Mata Uang &amp; Item</h2>
                <?php while($p = mysqli_fetch_assoc($produk)){ ?>
                <div class="baris-produk">
                    <img src="assets/<?php echo htmlspecialchars($p['gambar']); ?>" alt="">
                    <span><?php echo htmlspecialchars($p['nama']); ?></span>
                    <span class="harga"><?php echo rupiah($p['harga']); ?></span>
                </div>
                <?php } ?>
                <a class="btn mt-3 w-100" href="topup.php?game=<?php echo $id; ?>">Top-up &amp; Beli Item</a>
            </section>
            <?php } ?>
        </div>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
