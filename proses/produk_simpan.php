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
$gameid = (int) $_POST['game_id'];
$halaman = '../dev/produk.php?game=' . $gameid;

$hasil = mysqli_query($koneksi, "SELECT id FROM game WHERE id=$gameid AND dev_id=$userid");
if(mysqli_num_rows($hasil) == 0){
    kembali('../dev/index.php', 'Game tidak ditemukan', 'danger');
}

if(!isset($_FILES['ikon'])){
    $_FILES['ikon'] = array('error' => 4);
}

$nama = trim($_POST['nama']);
$jenis = $_POST['jenis'];
$jumlah = (int) $_POST['jumlah'];
$harga = (int) $_POST['harga'];
$gambar = $_POST['gambar'] ?? '';

if(strlen($nama) < 2 || strlen($nama) > 60){
    kembali($halaman, 'Nama harus 2 sampai 60 karakter', 'danger');
}
if(!in_array($jenis, array('mata_uang', 'item'))){
    kembali($halaman, 'Pilih jenis produk', 'danger');
}
if($harga < 1000){
    kembali($halaman, 'Harga minimal IDR 1.000', 'danger');
}

$namagambar = '';

if($_FILES['ikon']['error'] != 0 && $_FILES['ikon']['error'] != 4){
    kembali($halaman, 'Ikon gagal diunggah (mungkin terlalu besar)', 'danger');
}

if($_FILES['ikon']['error'] == 0){
    $ekstensi = strtolower(pathinfo($_FILES['ikon']['name'], PATHINFO_EXTENSION));
    if(!in_array($ekstensi, array('png', 'jpg', 'jpeg'))){
        kembali($halaman, 'Ikon harus berformat PNG atau JPG', 'danger');
    }
    if($_FILES['ikon']['size'] > 2097152){
        kembali($halaman, 'Ukuran ikon maksimal 2 MB', 'danger');
    }
    if(getimagesize($_FILES['ikon']['tmp_name']) == false){
        kembali($halaman, 'File ikon bukan gambar yang valid', 'danger');
    }

    $namagambar = 'ikon/ikon_' . time() . rand(100, 999) . '.' . $ekstensi;

    if(!is_dir('../assets/ikon')){
        mkdir('../assets/ikon', 0755, true);
    }
    if(!move_uploaded_file($_FILES['ikon']['tmp_name'], '../assets/' . $namagambar)){
        kembali($halaman, 'Gagal menyimpan ikon, coba lagi', 'danger');
    }
} else {
    if(!preg_match('/^[A-Za-z0-9_-]+(\/[A-Za-z0-9_-]+)?\.(png|jpg|jpeg)$/', $gambar)){
        kembali($halaman, 'Ikon tidak dikenal. Pilih dari daftar atau unggah gambar sendiri', 'danger');
    }
    if(!file_exists('../assets/' . $gambar)){
        kembali($halaman, 'Ikon tidak ditemukan. Pilih dari daftar atau unggah gambar sendiri', 'danger');
    }
    $namagambar = $gambar;
}

$jumlahsql = 'NULL';
if($jenis == 'mata_uang'){
    if($jumlah < 1){
        kembali($halaman, 'Isi jumlah mata uang', 'danger');
    }
    $jumlahsql = $jumlah;
}

$nama = mysqli_real_escape_string($koneksi, $nama);
mysqli_query($koneksi, "INSERT INTO produk (game_id, jenis, nama, jumlah, harga, gambar) VALUES ($gameid, '$jenis', '$nama', $jumlahsql, $harga, '$namagambar')");

kembali($halaman, 'Produk ditambahkan', 'success');

?>