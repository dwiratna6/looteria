<?php
include '../includes/fungsi.php';

if(!isset($_SESSION['user_id'])){
    header('location: ../masuk.php');
    exit;
}
if(!isset($_POST['simpan'])){
    header('location: ../dev/index.php');
    exit;
}

$userid = (int) $_SESSION['user_id'];
$id = (int) $_POST['id'];
$aksi = $_POST['simpan'];

if(!isset($_FILES['cover'])){
    $_FILES['cover'] = array('error' => 4);
}
if(!isset($_FILES['file_game'])){
    $_FILES['file_game'] = array('error' => 4);
}

$judul = trim($_POST['judul']);
$deskripsi = trim($_POST['deskripsi']);
$spesifikasi = trim($_POST['spesifikasi']);
$kategoriid = (int) $_POST['kategori_id'];
$tipeharga = $_POST['tipe_harga'];
$harga = (int) $_POST['harga'];
$versi = trim($_POST['versi']);

$halamanform = '../dev/upload.php';
if($id > 0){
    $halamanform = '../dev/upload.php?id=' . $id;
}

if(strlen($judul) < 3 || strlen($judul) > 100){
    kembali($halamanform, 'Judul harus 3 sampai 100 karakter', 'danger');
}
if(strlen($deskripsi) < 20){
    kembali($halamanform, 'Deskripsi minimal 20 karakter', 'danger');
}
if($versi == '' || strlen($versi) > 20){
    kembali($halamanform, 'Versi wajib diisi (maksimal 20 karakter)', 'danger');
}
if(!in_array($tipeharga, array('gratis', 'berbayar', 'sesukamu'))){
    kembali($halamanform, 'Pilih jenis harga', 'danger');
}
if($tipeharga == 'gratis'){
    $harga = 0;
} elseif($harga < 1000){
    kembali($halamanform, 'Harga minimal IDR 1.000', 'danger');
}

$cek = mysqli_query($koneksi, "SELECT id FROM kategori WHERE id=$kategoriid");
if(mysqli_num_rows($cek) == 0){
    kembali($halamanform, 'Pilih kategori', 'danger');
}

$genredipilih = array();
if(isset($_POST['genre'])){
    foreach($_POST['genre'] as $g){
        $genredipilih[] = (int) $g;
    }
}
$platformdipilih = array();
if(isset($_POST['platform'])){
    foreach($_POST['platform'] as $p){
        $platformdipilih[] = (int) $p;
    }
}
if(count($genredipilih) == 0 || count($platformdipilih) == 0){
    kembali($halamanform, 'Pilih minimal satu genre dan satu platform', 'danger');
}

$lama = null;
if($id > 0){
    $hasil = mysqli_query($koneksi, "SELECT * FROM game WHERE id=$id AND dev_id=$userid");
    $lama = mysqli_fetch_assoc($hasil);
    if($lama == null){
        kembali('../dev/index.php', 'Game tidak ditemukan', 'danger');
    }
    if(!in_array($lama['status'], array('draft', 'revisi', 'ditolak'))){
        kembali('../dev/index.php', 'Game dengan status ini tidak bisa diubah', 'danger');
    }
}

$adacoverbaru = ($_FILES['cover']['error'] == 0);
$adafilebaru = ($_FILES['file_game']['error'] == 0);

if($_FILES['cover']['error'] != 0 && $_FILES['cover']['error'] != 4){
    kembali($halamanform, 'Cover gagal diunggah (mungkin terlalu besar)', 'danger');
}
if($_FILES['file_game']['error'] != 0 && $_FILES['file_game']['error'] != 4){
    kembali($halamanform, 'File game gagal diunggah (mungkin lebih besar dari batas server)', 'danger');
}

if($adacoverbaru){
    $ekstensicover = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
    if(!in_array($ekstensicover, array('png', 'jpg', 'jpeg'))){
        kembali($halamanform, 'Cover harus berformat PNG atau JPG', 'danger');
    }
    if($_FILES['cover']['size'] > 2097152){
        kembali($halamanform, 'Ukuran cover maksimal 2 MB', 'danger');
    }
    if(getimagesize($_FILES['cover']['tmp_name']) == false){
        kembali($halamanform, 'File cover bukan gambar yang valid', 'danger');
    }
}
if($adafilebaru){
    $ekstensifile = strtolower(pathinfo($_FILES['file_game']['name'], PATHINFO_EXTENSION));
    if(!in_array($ekstensifile, array('zip', 'rar', '7z', 'apk'))){
        kembali($halamanform, 'File game harus berformat ZIP, RAR, 7Z, atau APK', 'danger');
    }
    if($_FILES['file_game']['size'] > 52428800){
        kembali($halamanform, 'Ukuran file game maksimal 50 MB', 'danger');
    }
}

if($aksi == 'ajukan'){
    $punyacover = $adacoverbaru || ($lama != null && $lama['cover'] != 'default.png');
    $punyafile = $adafilebaru || ($lama != null && $lama['file_game'] != '');
    if(!$punyacover || !$punyafile){
        kembali($halamanform, 'Untuk mengajukan review, cover dan file game wajib diunggah', 'danger');
    }
}

$namacover = '';
if($adacoverbaru){
    $namacover = 'cover_' . time() . rand(100, 999) . '.' . $ekstensicover;
    move_uploaded_file($_FILES['cover']['tmp_name'], '../assets/cover/' . $namacover);
}
$namafile = '';
$namaasli = '';
$ukuran = 0;
if($adafilebaru){
    $namafile = 'game_' . time() . rand(100, 999) . '.' . $ekstensifile;
    $namaasli = basename($_FILES['file_game']['name']);
    $ukuran = (int) $_FILES['file_game']['size'];
    move_uploaded_file($_FILES['file_game']['tmp_name'], '../uploads/game/' . $namafile);
}

$juduldb = mysqli_real_escape_string($koneksi, $judul);
$deskripsidb = mysqli_real_escape_string($koneksi, $deskripsi);
$spesifikasidb = mysqli_real_escape_string($koneksi, $spesifikasi);
$versidb = mysqli_real_escape_string($koneksi, $versi);
$namaaslidb = mysqli_real_escape_string($koneksi, $namaasli);

if($lama == null){
    if($namacover == ''){
        $namacover = 'default.png';
    }
    mysqli_query($koneksi, "INSERT INTO game (dev_id, judul, deskripsi, spesifikasi, kategori_id, tipe_harga, harga, versi, cover, file_game, nama_file, ukuran, status)
        VALUES ($userid, '$juduldb', '$deskripsidb', '$spesifikasidb', $kategoriid, '$tipeharga', $harga, '$versidb', '$namacover', '$namafile', '$namaaslidb', $ukuran, 'draft')");
    $id = mysqli_insert_id($koneksi);
    $statussekarang = 'draft';
    catat_review($koneksi, $id, $userid, 'baru', 'draft', 'Game dibuat');
} else {
    mysqli_query($koneksi, "UPDATE game SET judul='$juduldb', deskripsi='$deskripsidb', spesifikasi='$spesifikasidb', kategori_id=$kategoriid, tipe_harga='$tipeharga', harga=$harga, versi='$versidb' WHERE id=$id");

    if($namacover != ''){
        if(strpos($lama['cover'], 'cover_') === 0 && file_exists('../assets/cover/' . $lama['cover'])){
            unlink('../assets/cover/' . $lama['cover']);
        }
        mysqli_query($koneksi, "UPDATE game SET cover='$namacover' WHERE id=$id");
    }
    if($namafile != ''){
        if(strpos($lama['file_game'], 'game_') === 0 && file_exists('../uploads/game/' . $lama['file_game'])){
            unlink('../uploads/game/' . $lama['file_game']);
        }
        mysqli_query($koneksi, "UPDATE game SET file_game='$namafile', nama_file='$namaaslidb', ukuran=$ukuran WHERE id=$id");
    }

    $statussekarang = $lama['status'];
    if($statussekarang == 'ditolak'){
        mysqli_query($koneksi, "UPDATE game SET status='draft' WHERE id=$id");
        catat_review($koneksi, $id, $userid, 'ditolak', 'draft', 'Developer memperbaiki game');
        $statussekarang = 'draft';
    }
}

mysqli_query($koneksi, "DELETE FROM game_genre WHERE game_id=$id");
foreach($genredipilih as $g){
    mysqli_query($koneksi, "INSERT IGNORE INTO game_genre (game_id, genre_id) VALUES ($id, $g)");
}
mysqli_query($koneksi, "DELETE FROM game_platform WHERE game_id=$id");
foreach($platformdipilih as $p){
    mysqli_query($koneksi, "INSERT IGNORE INTO game_platform (game_id, platform_id) VALUES ($id, $p)");
}

if($aksi == 'ajukan'){
    mysqli_query($koneksi, "UPDATE game SET status='diajukan' WHERE id=$id");
    catat_review($koneksi, $id, $userid, $statussekarang, 'diajukan', 'Developer mengajukan review');
    kembali('../dev/index.php', 'Game diajukan untuk review. Pantau statusnya lewat tombol Lacak', 'success');
}

kembali('../dev/index.php', 'Game disimpan sebagai draft', 'success');

?>