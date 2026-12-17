<?php
$base = '../';
include '../includes/fungsi.php';
include '../includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];

$id = 0;
if(isset($_GET['id'])){
    $id = (int) $_GET['id'];
}

$g = array(
    'judul' => '', 'deskripsi' => '', 'spesifikasi' => '', 'kategori_id' => 0,
    'tipe_harga' => 'gratis', 'harga' => 0, 'versi' => '1.0.0',
    'cover' => 'default.png', 'file_game' => '', 'nama_file' => '', 'status' => 'draft', 'catatan_admin' => ''
);
$genreterpilih = array();
$platformterpilih = array();

if($id > 0){
    $hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$id AND dev_id=$userid");
    $data = mysqli_fetch_assoc($hasil);

    if($data == null){
        kembali('index.php', 'Game tidak ditemukan', 'danger');
    }
    if($data['status'] != 'draft' && $data['status'] != 'revisi' && $data['status'] != 'ditolak'){
        kembali('index.php', 'Game dengan status ini tidak bisa diubah', 'danger');
    }
    $g = $data;

    $hasil = mysqli_query($koneksi, "SELECT genre_id FROM game_genre WHERE game_id=$id");
    while($baris = mysqli_fetch_assoc($hasil)){
        $genreterpilih[] = $baris['genre_id'];
    }
    $hasil = mysqli_query($koneksi, "SELECT platform_id FROM game_platform WHERE game_id=$id");
    while($baris = mysqli_fetch_assoc($hasil)){
        $platformterpilih[] = $baris['platform_id'];
    }
}

$daftarkategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama");
$daftargenre = mysqli_query($koneksi, "SELECT * FROM genre ORDER BY nama");
$daftarplatform = mysqli_query($koneksi, "SELECT * FROM platform ORDER BY id");

$judul = ($id > 0) ? 'Edit Game' : 'Unggah Game';
$bodyclass = 'latar-langit';
$menuaktif = 'dev';
$css = 'css/dev.css';

include '../includes/header.php';
?>
<main class="container halaman-dev">
    <h1 class="judul-halaman"><?php echo $judul; ?></h1>

    <?php tampilkan_pesan(); ?>

    <?php if($g['status'] == 'revisi' && $g['catatan_admin'] != ''){ ?>
    <div class="kotak mb-4">Catatan admin: <?php echo htmlspecialchars($g['catatan_admin']); ?></div>
    <?php } ?>

    <form class="kotak" method="post" action="../proses/game_simpan.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <div class="row g-3">
            <div class="col-md-8">
                <label for="judul-game" class="form-label">Judul game</label>
                <input type="text" class="form-control" id="judul-game" name="judul" maxlength="100" value="<?php echo htmlspecialchars($g['judul']); ?>" required>
            </div>
            <div class="col-md-4">
                <label for="versi" class="form-label">Versi</label>
                <input type="text" class="form-control" id="versi" name="versi" maxlength="20" value="<?php echo htmlspecialchars($g['versi']); ?>" required>
            </div>

            <div class="col-12">
                <label for="deskripsi" class="form-label">Deskripsi (minimal 20 karakter)</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required><?php echo htmlspecialchars($g['deskripsi']); ?></textarea>
            </div>
            <div class="col-12">
                <label for="spesifikasi" class="form-label">Spesifikasi perangkat (opsional, satu baris per poin)</label>
                <textarea class="form-control" id="spesifikasi" name="spesifikasi" rows="4"><?php echo htmlspecialchars($g['spesifikasi']); ?></textarea>
            </div>

            <div class="col-md-4">
                <label for="kategori" class="form-label">Kategori</label>
                <select class="form-select" id="kategori" name="kategori_id" required>
                    <option value="">Pilih kategori</option>
                    <?php while($k = mysqli_fetch_assoc($daftarkategori)){ ?>
                    <option value="<?php echo $k['id']; ?>" <?php if($g['kategori_id'] == $k['id']){ echo 'selected'; } ?>><?php echo htmlspecialchars($k['nama']); ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="tipe-harga" class="form-label">Jenis harga</label>
                <select class="form-select" id="tipe-harga" name="tipe_harga">
                    <option value="gratis" <?php if($g['tipe_harga'] == 'gratis'){ echo 'selected'; } ?>>Gratis</option>
                    <option value="berbayar" <?php if($g['tipe_harga'] == 'berbayar'){ echo 'selected'; } ?>>Berbayar</option>
                    <option value="sesukamu" <?php if($g['tipe_harga'] == 'sesukamu'){ echo 'selected'; } ?>>Bayar sesukamu (harga minimal)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="harga" class="form-label">Harga (IDR, isi 0 jika gratis)</label>
                <input type="number" class="form-control" id="harga" name="harga" min="0" step="1000" value="<?php echo $g['harga']; ?>">
            </div>

            <div class="col-md-6">
                <label class="form-label">Genre (pilih minimal satu)</label>
                <div class="kotak-centang">
                    <?php while($gr = mysqli_fetch_assoc($daftargenre)){ ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="genre[]" id="genre-<?php echo $gr['id']; ?>" value="<?php echo $gr['id']; ?>" <?php if(in_array($gr['id'], $genreterpilih)){ echo 'checked'; } ?>>
                        <label class="form-check-label" for="genre-<?php echo $gr['id']; ?>"><?php echo htmlspecialchars($gr['nama']); ?></label>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Platform (pilih minimal satu)</label>
                <div class="kotak-centang">
                    <?php while($p = mysqli_fetch_assoc($daftarplatform)){ ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="platform[]" id="platform-<?php echo $p['id']; ?>" value="<?php echo $p['id']; ?>" <?php if(in_array($p['id'], $platformterpilih)){ echo 'checked'; } ?>>
                        <label class="form-check-label" for="platform-<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nama']); ?></label>
                    </div>
                    <?php } ?>
                </div>
            </div>

            <div class="col-md-6">
                <label for="cover" class="form-label">Cover (PNG atau JPG, maksimal 2 MB)</label>
                <input type="file" class="form-control" id="cover" name="cover" accept=".png,.jpg,.jpeg">
                <?php if($g['cover'] != 'default.png'){ ?>
                <p class="kecil mt-2 mb-0">Cover saat ini: <?php echo htmlspecialchars($g['cover']); ?> (unggah lagi untuk mengganti)</p>
                <?php } ?>
            </div>
            <div class="col-md-6">
                <label for="file-game" class="form-label">File game (ZIP, RAR, 7Z, atau APK, maksimal 50 MB)</label>
                <input type="file" class="form-control" id="file-game" name="file_game" accept=".zip,.rar,.7z,.apk">
                <?php if($g['file_game'] != ''){ ?>
                <p class="kecil mt-2 mb-0">File saat ini: <?php echo htmlspecialchars($g['nama_file']); ?> (unggah lagi untuk mengganti)</p>
                <?php } ?>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4 flex-wrap">
            <button type="submit" name="simpan" value="draft" class="btn btn-garis">Simpan Draft</button>
            <button type="submit" name="simpan" value="ajukan" class="btn">Simpan &amp; Ajukan Review</button>
            <a class="btn btn-garis" href="index.php">Batal</a>
        </div>
        <p class="kecil mt-3 mb-0">Game baru tampil di katalog setelah disetujui admin. Pantau prosesnya lewat tombol Lacak.</p>
    </form>
</main>
<?php include '../includes/footer.php'; ?>
