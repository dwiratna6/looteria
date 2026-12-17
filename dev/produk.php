<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];

if(!isset($_GET['game'])){
    header('location: index.php');
    exit;
}
$gameid = (int) $_GET['game'];

$hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$gameid AND dev_id=$userid");
$game = mysqli_fetch_assoc($hasil);
if($game == null){
    kembali('index.php', 'Game tidak ditemukan', 'danger');
}

$produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE game_id=$gameid ORDER BY jenis, harga");

$daftarikon = array();
foreach(scandir('../assets') as $berkas){
    if(preg_match('/^(starpix|starex|stadream|Icon)_[A-Za-z0-9_-]+\.png$/', $berkas)){
        $daftarikon[] = $berkas;
    }
}
if(is_dir('../assets/ikon')){
    foreach(scandir('../assets/ikon') as $berkas){
        if(preg_match('/^[A-Za-z0-9_-]+\.(png|jpg|jpeg)$/', $berkas)){
            $daftarikon[] = 'ikon/' . $berkas;
        }
    }
}
sort($daftarikon);

$ikonawal = count($daftarikon) > 0 ? $daftarikon[0] : 'starpix_1.png';

$judul = 'Produk ' . $game['judul'];
$bodyclass = 'latar-langit';
$menuaktif = 'dev';
$css = 'css/dev.css';
$js = 'js/produk.js';

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <div class="baris-judul">
        <h1 class="judul-halaman">Mata Uang &amp; Item: <?php echo htmlspecialchars($game['judul']); ?></h1>
        <a class="btn btn-garis" href="index.php">Kembali</a>
    </div>

    <?php tampilkan_pesan(); ?>

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="kotak">
                <h2 class="judul-bagian">Daftar produk</h2>
                <?php if(mysqli_num_rows($produk) == 0){ ?>
                <p class="kosong">Belum ada produk. Tambahkan lewat form di samping.</p>
                <?php } else { ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Produk</th><th>Jenis</th><th>Harga</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php while($p = mysqli_fetch_assoc($produk)){ ?>
                            <tr>
                                <td><img class="thumb-ikon" src="../assets/<?php echo htmlspecialchars($p['gambar']); ?>" alt=""> <?php echo htmlspecialchars($p['nama']); ?></td>
                                <td><?php if($p['jenis'] == 'mata_uang'){ echo 'Mata uang (' . $p['jumlah'] . ')'; } else { echo 'Item'; } ?></td>
                                <td><?php echo rupiah($p['harga']); ?></td>
                                <td>
                                    <form method="post" action="../proses/produk_hapus.php" onsubmit="return confirm('Hapus produk ini?');">
                                        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                        <button class="btn btn-kecil btn-hapus">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
                <?php if($game['status'] != 'terbit'){ ?>
                <p class="kecil mb-0">Produk baru bisa dibeli pemain setelah game berstatus Terbit.</p>
                <?php } ?>
            </section>
        </div>

        <div class="col-lg-5">
            <form class="kotak" method="post" action="../proses/produk_simpan.php" enctype="multipart/form-data">
                <input type="hidden" name="game_id" value="<?php echo $gameid; ?>">
                <h2 class="judul-bagian">Tambah produk</h2>

                <label for="nama" class="form-label">Nama produk</label>
                <input type="text" class="form-control" id="nama" name="nama" maxlength="60" placeholder="Contoh: 500 Gems" required>

                <label for="jenis" class="form-label">Jenis</label>
                <select class="form-select" id="jenis" name="jenis">
                    <option value="mata_uang">Mata uang game</option>
                    <option value="item">Item</option>
                </select>

                <label for="jumlah" class="form-label">Jumlah (khusus mata uang)</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" min="0" value="0">

                <label for="harga" class="form-label">Harga (IDR)</label>
                <input type="number" class="form-control" id="harga" name="harga" min="1000" step="1000" required>

                <label for="gambar" class="form-label">Ikon</label>
                <div class="pilih-ikon">
                    <img id="cuplikan-ikon" src="../assets/<?php echo htmlspecialchars($ikonawal); ?>" alt="Cuplikan ikon">
                    <select class="form-select" id="gambar" name="gambar">
                        <?php foreach($daftarikon as $ikon){ ?>
                        <option value="<?php echo $ikon; ?>" data-berkas="<?php echo $ikon; ?>" <?php if($ikon == $ikonawal){ echo 'selected'; } ?>><?php echo $ikon; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <label for="ikon" class="form-label">Atau unggah ikon sendiri (PNG atau JPG, maksimal 2 MB)</label>
                <input type="file" class="form-control" id="ikon" name="ikon" accept=".png,.jpg,.jpeg">
                <p class="kecil mt-1 mb-0">Kalau ada file yang diunggah, file itu yang dipakai dan pilihan daftar di atas diabaikan.</p>

                <button type="submit" name="simpan" class="btn mt-3 w-100">Tambah</button>
            </form>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
