<?php
include 'includes/fungsi.php';

if(isset($_SESSION['user_id'])){
    header('location: profil.php');
    exit;
}

$judul = 'Masuk';
$bodyclass = 'latar-langit';
$menuaktif = '';
$css = 'css/auth.css';
$js = 'js/validasi.js';

include 'includes/header.php';
?>
<main class="halaman-form">
    <section class="kotak form">
        <a class="tutup" href="index.php"><img src="assets/icon_close.png" alt="Tutup"></a>
        <h2>Masuk</h2>

        <form method="post" action="proses/login_proses.php">
            <input type="hidden" name="role" id="role" value="user">

            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="nama@gmail.com" required>
            <p class="petunjuk-email">Masuk sebagai User wajib memakai email @gmail.com</p>

            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 karakter" required>

            <div class="pilih-role d-flex gap-2 mt-3">
                <button type="button" class="tombol-role aktif" data-role="user">User</button>
                <button type="button" class="tombol-role" data-role="admin">Admin</button>
            </div>

            <?php tampilkan_pesan(); ?>

            <button type="submit" name="masuk" class="btn">Masuk</button>
        </form>

        <p class="small text-center">Belum punya akun? <a href="daftar.php">Daftar</a></p>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
