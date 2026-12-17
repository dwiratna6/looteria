<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];
$hasiluser = mysqli_query($koneksi, "SELECT kode_user FROM users WHERE id=$userid");
$akun = mysqli_fetch_assoc($hasiluser);
$idakun = $akun['kode_user'];

$hasilgame = mysqli_query($koneksi, "SELECT DISTINCT g.id, g.judul, g.cover, k.nama AS nama_kategori
    FROM game g
    JOIN produk p ON p.game_id = g.id
    JOIN kategori k ON k.id = g.kategori_id
    WHERE g.status = 'terbit' AND p.aktif = 1
    ORDER BY g.id DESC");

$games = array();
while($baris = mysqli_fetch_assoc($hasilgame)){
    $games[] = $baris;
}

$gameid = 0;
if(isset($_GET['game'])){
    $gameid = (int) $_GET['game'];
}

$pilihan = null;
foreach($games as $g){
    if($g['id'] == $gameid){
        $pilihan = $g;
    }
}

$judul = 'Top-up';
$bodyclass = 'latar-langit';
$menuaktif = 'topup';
$css = 'css/topup.css';

if($pilihan != null){
    $js = 'js/topup.js';
}

include 'includes/header.php';

if($pilihan == null){
?>
<main class="container pilih-game">
    <h1 class="judul-pilih">Pilih Game</h1>
    <p class="sub-pilih">Pilih game yang mau kamu top-up, lalu tentukan nominalnya.</p>

    <?php tampilkan_pesan(); ?>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach($games as $g){ ?>
        <div class="col">
            <a class="kartu-topup" href="topup.php?game=<?php echo $g['id']; ?>">
                <img src="assets/cover/<?php echo htmlspecialchars($g['cover']); ?>" alt="Cover <?php echo htmlspecialchars($g['judul']); ?>">
                <div class="isi">
                    <b><?php echo htmlspecialchars($g['judul']); ?></b>
                    <span class="kecil"><?php echo htmlspecialchars($g['nama_kategori']); ?></span>
                    <span class="tombol-topup">Top-up</span>
                </div>
            </a>
        </div>
        <?php } ?>
    </div>

    <?php if(count($games) == 0){ ?>
    <p class="kosong">Belum ada game yang menjual mata uang atau item.</p>
    <?php } ?>
</main>
<?php
} else {
    $namagame = $pilihan['judul'];

    $hasil = mysqli_query($koneksi, "SELECT * FROM produk WHERE game_id = $gameid AND aktif = 1 ORDER BY jenis, harga");

    $metodebayar = array('QRIS' => 'QRIS', 'Bank' => 'Bank');
?>
<main class="halaman-topup">
    <div class="row g-4 g-md-5">

        <div class="col-md-7">
            <form method="get" action="topup.php" class="mb-4">
                <label for="game" class="form-label">Pilih game</label>
                <select class="form-select" id="game" name="game" onchange="this.form.submit()">
                    <?php foreach($games as $g){ ?>
                    <option value="<?php echo $g['id']; ?>" <?php if($g['id'] == $gameid){ echo 'selected'; } ?>><?php echo htmlspecialchars($g['judul']); ?></option>
                    <?php } ?>
                </select>
            </form>

            <div class="row row-cols-2 row-cols-md-3 g-4">
                <?php $nomor = 0; ?>
                <?php while($p = mysqli_fetch_assoc($hasil)){ ?>
                <?php $nomor = $nomor + 1; ?>
                <div class="col">
                    <label class="kartu-paket <?php if($nomor == 1){ echo 'dipilih'; } ?>">
                        <input type="radio" name="produk_id" value="<?php echo $p['id']; ?>" class="visually-hidden" form="form-topup" data-harga="<?php echo $p['harga']; ?>" <?php if($nomor == 1){ echo 'checked'; } ?>>
                        <b><?php echo htmlspecialchars($p['nama']); ?></b>
                        <img src="assets/<?php echo htmlspecialchars($p['gambar']); ?>" alt="">
                        <span><?php echo rupiah($p['harga']); ?></span>
                    </label>
                </div>
                <?php } ?>
            </div>
            <?php if($nomor == 0){ ?>
            <p class="kosong">Belum ada mata uang atau item yang dijual.</p>
            <?php } ?>
        </div>

        <div class="col-md-5 d-flex align-items-start">
            <form id="form-topup" class="kotak detail flex-grow-1" method="post" action="proses/checkout_proses.php">
                <input type="hidden" name="tipe" value="produk">
                <input type="hidden" name="game_id" value="<?php echo $gameid; ?>">
                <h2>Detail</h2>

                <label for="id_pemain" class="form-label">ID Pemain di <?php echo htmlspecialchars($namagame); ?></label>
                <div class="baris-input">
                    <input type="text" class="form-control" id="id_pemain" name="id_pemain" placeholder="Salin dari halaman Profil" maxlength="<?php echo strlen($idakun); ?>" minlength="<?php echo strlen($idakun); ?>" pattern="<?php echo $idakun; ?>" title="ID harus sama persis dengan ID Looteria di halaman Profil" autocomplete="off" required>
                    <button type="button" class="tombol-pixel" id="tombol-tempel">Tempel</button>
                </div>
                <p class="kecil mb-0 mt-1">ID harus sama persis dengan ID Looteria di <a href="profil.php">Profil</a>.</p>

                <label class="form-label">Pembayaran</label>
                <div class="daftar-metode">
                    <?php foreach($metodebayar as $m){ ?>
                    <label class="tombol-metode <?php if($m == 'QRIS'){ echo 'dipilih'; } ?>">
                        <input type="radio" name="metode" value="<?php echo $m; ?>" class="visually-hidden" <?php if($m == 'QRIS'){ echo 'checked'; } ?>>
                        <?php echo $m; ?>
                    </label>
                    <?php } ?>
                </div>

                <label for="jumlah_beli" class="form-label">Jumlah</label>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="tombol-jumlah" id="kurang" aria-label="Kurangi jumlah">-</button>
                    <input type="number" class="form-control text-center" id="jumlah_beli" name="jumlah_beli" min="1" max="99" value="1">
                    <button type="button" class="tombol-jumlah" id="tambah" aria-label="Tambah jumlah">+</button>
                </div>

                <label for="kode_voucher" class="form-label">Kode Voucher</label>
                <div class="baris-input">
                    <input type="text" class="form-control" id="kode_voucher" name="kode_voucher" placeholder="Contoh: GACHA10" maxlength="30" autocomplete="off">
                    <button type="button" class="tombol-pixel" id="tombol-voucher">Gunakan</button>
                </div>
                <p class="kecil mb-0 mt-1" id="pesan-voucher"></p>

                <p class="total-bayar" id="baris-diskon" hidden><span>Diskon</span><span id="diskon-teks">-</span></p>
                <p class="total-bayar"><span>Total</span><span id="total-teks">IDR 0</span></p>

                <?php tampilkan_pesan(); ?>

                <button type="submit" class="btn">Beli</button>
            </form>
        </div>

    </div>
</main>
<?php
}
include 'includes/footer.php';
?>
