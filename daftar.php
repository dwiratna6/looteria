<?php
include 'includes/fungsi.php';

if(isset($_SESSION['user_id'])){
    header('location: profil.php');
    exit;
}

$judul = 'Buat Akun';
$bodyclass = 'latar-langit';
$menuaktif = '';
$css = 'css/auth.css';
$js = 'js/validasi.js';

include 'includes/header.php';
?>
<main class="halaman-form">
    <section class="kotak form">
        <a class="tutup" href="index.php"><img src="assets/icon_close.png" alt="Tutup"></a>
        <h2>Buat Akun</h2>

        <form method="post" action="proses/register_proses.php">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama" minlength="3" maxlength="50" required>

            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="nama@gmail.com" maxlength="100" required>
            <p class="petunjuk-email">Wajib memakai alamat email @gmail.com</p>

            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8" required>

            <?php tampilkan_pesan(); ?>

            <button type="submit" name="daftar" class="btn">Buat Akun</button>
        </form>

        <p class="small text-center">Sudah punya akun? <a href="masuk.php">Masuk</a></p>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
