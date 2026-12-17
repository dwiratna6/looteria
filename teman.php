<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';
include 'includes/csrf.php';

$userid = (int) $_SESSION['user_id'];

$masuk = mysqli_query($koneksi, "SELECT p.id, u.nama, u.kode_user FROM pertemanan p JOIN users u ON u.id = p.pengirim_id WHERE p.penerima_id=$userid AND p.status='menunggu' ORDER BY p.id DESC");

$terkirim = mysqli_query($koneksi, "SELECT p.id, u.nama, u.kode_user FROM pertemanan p JOIN users u ON u.id = p.penerima_id WHERE p.pengirim_id=$userid AND p.status='menunggu' ORDER BY p.id DESC");

$teman = mysqli_query($koneksi, "SELECT p.id, u.nama, u.kode_user,
    (SELECT COUNT(*) FROM pesan m WHERE m.pengirim_id = u.id AND m.penerima_id=$userid AND m.dibaca=0) AS belum_dibaca
    FROM pertemanan p JOIN users u ON u.id = IF(p.pengirim_id=$userid, p.penerima_id, p.pengirim_id)
    WHERE p.status='diterima' AND (p.pengirim_id=$userid OR p.penerima_id=$userid)
    ORDER BY u.nama");

function tombol_aksi($aksi, $id, $label, $kelas, $konfirmasi = ''){
    $cek = '';
    if($konfirmasi != ''){
        $cek = ' onsubmit="return confirm(\'' . $konfirmasi . '\')"';
    }
    echo '<form method="post" action="proses/teman_proses.php" class="form-aksi"' . $cek . '>';
    echo '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
    echo '<input type="hidden" name="aksi" value="' . $aksi . '">';
    echo '<input type="hidden" name="id" value="' . (int) $id . '">';
    echo '<button type="submit" class="btn btn-kecil ' . $kelas . '">' . $label . '</button>';
    echo '</form>';
}

$judul = 'Teman';
$bodyclass = 'latar-langit';
$menuaktif = 'teman';
$css = 'css/teman.css';

include 'includes/header.php';
?>
<main class="halaman-teman">
    <section class="kotak">
        <h1 class="judul-halaman kecil">Teman</h1>

        <?php tampilkan_pesan(); ?>

        <h2 class="judul-bagian">Tambah teman</h2>
        <form method="post" action="proses/teman_proses.php">
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="aksi" value="kirim">
            <div class="baris-input">
                <input type="text" class="form-control" name="kode_teman" placeholder="Masukkan ID Looteria temanmu" maxlength="12" required>
                <button type="submit" class="btn">Tambah</button>
            </div>
        </form>
        <p class="kecil redup">ID Looteria kamu: <b><?php echo htmlspecialchars($_SESSION['kode_user']); ?></b> (bisa disalin di halaman Profil)</p>

        <h2 class="judul-bagian">Permintaan masuk</h2>
        <?php if(mysqli_num_rows($masuk) == 0){ ?>
        <p class="kosong">Tidak ada permintaan masuk.</p>
        <?php } ?>
        <?php while($r = mysqli_fetch_assoc($masuk)){ ?>
        <div class="baris-teman">
            <div class="info">
                <span class="nama"><?php echo htmlspecialchars($r['nama']); ?></span>
                <span class="kode"><?php echo htmlspecialchars($r['kode_user']); ?></span>
            </div>
            <div class="aksi">
                <?php tombol_aksi('terima', $r['id'], 'Terima', ''); ?>
                <?php tombol_aksi('tolak', $r['id'], 'Tolak', 'btn-hapus'); ?>
            </div>
        </div>
        <?php } ?>

        <?php if(mysqli_num_rows($terkirim) > 0){ ?>
        <h2 class="judul-bagian">Permintaan terkirim</h2>
        <?php while($r = mysqli_fetch_assoc($terkirim)){ ?>
        <div class="baris-teman">
            <div class="info">
                <span class="nama"><?php echo htmlspecialchars($r['nama']); ?></span>
                <span class="kode"><?php echo htmlspecialchars($r['kode_user']); ?></span>
            </div>
            <div class="aksi">
                <span class="status pending">Menunggu</span>
                <?php tombol_aksi('batal', $r['id'], 'Batalkan', 'btn-garis'); ?>
            </div>
        </div>
        <?php } ?>
        <?php } ?>

        <h2 class="judul-bagian">Daftar teman</h2>
        <?php if(mysqli_num_rows($teman) == 0){ ?>
        <p class="kosong">Belum punya teman. Tambahkan lewat ID Looteria.</p>
        <?php } ?>
        <?php while($r = mysqli_fetch_assoc($teman)){ ?>
        <div class="baris-teman">
            <div class="info">
                <span class="nama"><?php echo htmlspecialchars($r['nama']); ?></span>
                <span class="kode"><?php echo htmlspecialchars($r['kode_user']); ?></span>
            </div>
            <div class="aksi">
                <a class="btn btn-kecil btn-garis" href="perpustakaan_teman.php?teman=<?php echo urlencode($r['kode_user']); ?>">Perpustakaan</a>
                <a class="btn btn-kecil" href="chat.php?teman=<?php echo urlencode($r['kode_user']); ?>">
                    Chat<?php if($r['belum_dibaca'] > 0){ ?> <span class="lencana"><?php echo (int) $r['belum_dibaca']; ?></span><?php } ?>
                </a>
                <?php tombol_aksi('hapus', $r['id'], 'Hapus', 'btn-hapus', 'Hapus ' . htmlspecialchars(addslashes($r['nama']), ENT_QUOTES) . ' dari daftar teman?'); ?>
            </div>
        </div>
        <?php } ?>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
