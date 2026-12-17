<?php
include 'includes/fungsi.php';
include 'includes/auth_check.php';
include 'includes/csrf.php';

$userid = (int) $_SESSION['user_id'];

$teman = cari_user_by_kode($koneksi, $_GET['teman'] ?? '');

if($teman == null || !adalah_teman($koneksi, $userid, $teman['id'])){
    kembali('teman.php', 'Kamu hanya bisa chat dengan teman', 'danger');
}

$judul = 'Chat';
$bodyclass = 'latar-langit';
$menuaktif = 'teman';
$css = 'css/teman.css';
$js = 'js/chat.js';

include 'includes/header.php';
?>
<main class="halaman-teman halaman-chat">
    <section class="kotak">
        <div class="kepala-chat">
            <a class="btn btn-kecil btn-garis" href="teman.php">&larr; Teman</a>
            <h1 class="judul-halaman kecil"><?php echo htmlspecialchars($teman['nama']); ?></h1>
            <span class="kode"><?php echo htmlspecialchars($teman['kode_user']); ?></span>
            <a class="btn btn-kecil btn-garis" href="perpustakaan_teman.php?teman=<?php echo urlencode($teman['kode_user']); ?>">Perpustakaan</a>
        </div>

        <div id="daftar-pesan" data-teman="<?php echo htmlspecialchars($teman['kode_user']); ?>" data-csrf="<?php echo csrf_token(); ?>"></div>

        <form id="form-chat" class="baris-input">
            <input type="text" class="form-control" id="isi-pesan" placeholder="Tulis pesan..." maxlength="1000" autocomplete="off" required>
            <button type="submit" class="btn" id="tombol-kirim">Kirim</button>
        </form>
    </section>
</main>
<?php include 'includes/footer.php'; ?>
