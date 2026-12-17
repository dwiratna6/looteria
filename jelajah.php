<?php
include 'includes/fungsi.php';

$q = '';
$kategori = 0;
$genre = 0;
$platform = 0;
$harga = '';

if(isset($_GET['q'])){
    $q = trim($_GET['q']);
}
if(isset($_GET['kategori'])){
    $kategori = (int) $_GET['kategori'];
}
if(isset($_GET['genre'])){
    $genre = (int) $_GET['genre'];
}
if(isset($_GET['platform'])){
    $platform = (int) $_GET['platform'];
}
if(isset($_GET['harga'])){
    $harga = $_GET['harga'];
}

$sql = "SELECT g.*, k.nama AS nama_kategori FROM game g JOIN kategori k ON k.id = g.kategori_id WHERE g.status='terbit'";

if($q != ''){
    $qaman = mysqli_real_escape_string($koneksi, $q);
    $sql = $sql . " AND g.judul LIKE '%$qaman%'";
}
if($kategori > 0){
    $sql = $sql . " AND g.kategori_id = $kategori";
}
if($genre > 0){
    $sql = $sql . " AND g.id IN (SELECT game_id FROM game_genre WHERE genre_id = $genre)";
}
if($platform > 0){
    $sql = $sql . " AND g.id IN (SELECT game_id FROM game_platform WHERE platform_id = $platform)";
}
if($harga == 'gratis' || $harga == 'berbayar' || $harga == 'sesukamu'){
    $sql = $sql . " AND g.tipe_harga = '$harga'";
}
$sql = $sql . " ORDER BY g.id DESC";

$hasil = mysqli_query($koneksi, $sql);
$jumlah = mysqli_num_rows($hasil);

$daftarkategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama");
$daftargenre = mysqli_query($koneksi, "SELECT * FROM genre ORDER BY nama");
$daftarplatform = mysqli_query($koneksi, "SELECT * FROM platform ORDER BY id");

$judul = 'Jelajah';
$bodyclass = 'latar-langit';
$menuaktif = 'jelajah';
$css = 'css/katalog.css';

include 'includes/header.php';
?>
<main class="container halaman-katalog">
    <h1 class="judul-halaman">Jelajah Game</h1>
    <?php tampilkan_pesan(); ?>

    <form class="kotak filter" method="get" action="jelajah.php">
        <div class="row g-2">
            <div class="col-12 col-md-4">
                <label for="q" class="form-label">Cari</label>
                <input type="text" class="form-control" id="q" name="q" placeholder="Judul game" value="<?php echo htmlspecialchars($q); ?>">
            </div>
            <div class="col-6 col-md-2">
                <label for="kategori" class="form-label">Kategori</label>
                <select class="form-select" id="kategori" name="kategori">
                    <option value="0">Semua</option>
                    <?php while($k = mysqli_fetch_assoc($daftarkategori)){ ?>
                    <option value="<?php echo $k['id']; ?>" <?php if($kategori == $k['id']){ echo 'selected'; } ?>><?php echo htmlspecialchars($k['nama']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="genre" class="form-label">Genre</label>
                <select class="form-select" id="genre" name="genre">
                    <option value="0">Semua</option>
                    <?php while($gr = mysqli_fetch_assoc($daftargenre)){ ?>
                    <option value="<?php echo $gr['id']; ?>" <?php if($genre == $gr['id']){ echo 'selected'; } ?>><?php echo htmlspecialchars($gr['nama']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="platform" class="form-label">Platform</label>
                <select class="form-select" id="platform" name="platform">
                    <option value="0">Semua</option>
                    <?php while($p = mysqli_fetch_assoc($daftarplatform)){ ?>
                    <option value="<?php echo $p['id']; ?>" <?php if($platform == $p['id']){ echo 'selected'; } ?>><?php echo htmlspecialchars($p['nama']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="harga" class="form-label">Harga</label>
                <select class="form-select" id="harga" name="harga">
                    <option value="">Semua</option>
                    <option value="gratis" <?php if($harga == 'gratis'){ echo 'selected'; } ?>>Gratis</option>
                    <option value="berbayar" <?php if($harga == 'berbayar'){ echo 'selected'; } ?>>Berbayar</option>
                    <option value="sesukamu" <?php if($harga == 'sesukamu'){ echo 'selected'; } ?>>Bayar sesukamu</option>
                </select>
            </div>
        </div>
        <div class="mt-3 d-flex gap-2">
            <button type="submit" class="btn">Terapkan</button>
            <a class="btn btn-garis" href="jelajah.php">Reset</a>
        </div>
    </form>

    <p class="kecil"><?php echo $jumlah; ?> game ditemukan</p>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php while($g = mysqli_fetch_assoc($hasil)){ ?>
        <?php include 'includes/kartu_game.php'; ?>
        <?php } ?>
    </div>
    <?php if($jumlah == 0){ ?>
    <p class="kosong">Belum ada game yang cocok dengan filter ini.</p>
    <?php } ?>
</main>
<?php include 'includes/footer.php'; ?>
