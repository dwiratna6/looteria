<?php
include 'includes/fungsi.php';

$judul = 'Karakter';
$bodyclass = 'latar-pantai';
$menuaktif = '';
$css = 'css/karakter.css';

include 'includes/header.php';
?>
<main class="halaman-karakter">
    <h1 class="judul-halaman">Karakter</h1>

    <div class="karakter" id="k1">
        <img src="assets/Karakter_1.png" alt="Doni Hendra Pramudita">
        <p class="nama-karakter">Doni Hendra Pramudita</p>
    </div>
    <div class="karakter" id="k2">
        <img src="assets/Karakter_2.png" alt="Alfia Rahmatika">
        <p class="nama-karakter">Alfia Rahmatika</p>
    </div>
    <div class="karakter" id="k3">
        <img src="assets/Karakter_3.png" alt="Dwi Ratna Anjani">
        <p class="nama-karakter">Dwi Ratna Anjani</p>
    </div>

    <div class="pilihan">
        <a href="#k1"><img src="assets/Icon_1.png" alt="Karakter 1"></a>
        <a href="#k2"><img src="assets/Icon_2.png" alt="Karakter 2"></a>
        <a href="#k3"><img src="assets/Icon_3.png" alt="Karakter 3"></a>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
