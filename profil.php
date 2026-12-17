<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';

$userid = (int) $_SESSION['user_id'];
$hasil = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$userid'");
$data = mysqli_fetch_assoc($hasil);

if($data == null){
    header('location: logout.php');
    exit;
}

$judul = 'Profil';
$bodyclass = 'latar-langit';
$menuaktif = '';
$css = 'css/auth.css';
$js = 'js/profil.js';

include 'includes/header.php';
?>
<main class="halaman-form">
    <section class="kotak form form-profil">
        <button type="button" class="tombol-gear" data-bs-toggle="modal" data-bs-target="#modal-pengaturan" aria-label="Pengaturan akun" title="Pengaturan akun">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="9.3" fill="none" stroke="currentColor" stroke-width="3.2" stroke-dasharray="3.65 3.65"/>
                <circle cx="12" cy="12" r="6.2" fill="none" stroke="currentColor" stroke-width="2.6"/>
                <circle cx="12" cy="12" r="2" fill="currentColor"/>
            </svg>
        </button>

        <a class="tutup" href="index.php"><img src="assets/icon_close.png" alt="Tutup"></a>
        <h2>PROFIL</h2>

        <?php tampilkan_pesan(); ?>

        <label for="id-pemain" class="form-label">ID Looteria</label>
        <div class="baris-input">
            <input type="text" class="form-control" id="id-pemain" value="<?php echo htmlspecialchars($data['kode_user']); ?>" readonly>
            <button type="button" class="tombol-pixel" id="tombol-salin">Salin</button>
        </div>

        <label for="nama-pemain" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama-pemain" value="<?php echo htmlspecialchars($data['nama']); ?>" readonly>

        <a class="btn" href="logout.php">Log out</a>
    </section>
</main>

<div class="modal fade" id="modal-pengaturan" tabindex="-1" aria-labelledby="judul-pengaturan" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="judul-pengaturan">Pengaturan Akun</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">

                <div id="menu-pengaturan" class="list-group">
                    <button type="button" class="list-group-item list-group-item-action" data-pilih="nama">Ganti Nama <span>&rsaquo;</span></button>
                    <button type="button" class="list-group-item list-group-item-action" data-pilih="sandi">Ganti Kata Sandi <span>&rsaquo;</span></button>
                    <button type="button" class="list-group-item list-group-item-action bahaya" data-pilih="hapus">Hapus Akun <span>&rsaquo;</span></button>
                </div>

                <div class="isi-pengaturan d-none" id="isi-nama">
                    <form method="post" action="proses/profil_proses.php">
                        <label for="nama_baru" class="form-label">Nama baru</label>
                        <input type="text" class="form-control" id="nama_baru" name="nama_baru" value="<?php echo htmlspecialchars($data['nama']); ?>" minlength="3" maxlength="50" required>
                        <button type="submit" name="aksi" value="nama" class="btn">Simpan Nama</button>
                    </form>
                    <button type="button" class="btn btn-garis tombol-kembali">Kembali</button>
                </div>

                <div class="isi-pengaturan d-none" id="isi-sandi">
                    <form method="post" action="proses/profil_proses.php">
                        <label for="password_lama" class="form-label">Kata sandi lama</label>
                        <input type="password" class="form-control" id="password_lama" name="password_lama" required>

                        <label for="password_baru" class="form-label">Kata sandi baru (minimal 8 karakter)</label>
                        <input type="password" class="form-control" id="password_baru" name="password_baru" minlength="8" required>

                        <label for="password_konfirmasi" class="form-label">Ulangi kata sandi baru</label>
                        <input type="password" class="form-control" id="password_konfirmasi" name="password_konfirmasi" minlength="8" required>

                        <button type="submit" name="aksi" value="password" class="btn">Simpan Kata Sandi</button>
                    </form>
                    <button type="button" class="btn btn-garis tombol-kembali">Kembali</button>
                </div>

                <div class="isi-pengaturan d-none" id="isi-hapus">
                    <?php if(adalah_admin()){ ?>
                    <p class="kecil">Akun admin tidak bisa dihapus dari halaman ini.</p>
                    <?php } else { ?>
                    <p class="kecil">Akun, perpustakaan, riwayat transaksi, dan game yang belum terbit akan dihapus permanen. Tindakan ini tidak bisa dibatalkan.</p>
                    <form method="post" action="proses/profil_proses.php" onsubmit="return confirm('Hapus akun secara permanen?');">
                        <label for="password_hapus" class="form-label">Masukkan kata sandi untuk konfirmasi</label>
                        <input type="password" class="form-control" id="password_hapus" name="password_hapus" required>
                        <button type="submit" name="aksi" value="hapus" class="btn btn-hapus">Hapus Akun Saya</button>
                    </form>
                    <?php } ?>
                    <button type="button" class="btn btn-garis tombol-kembali">Kembali</button>
                </div>

            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
