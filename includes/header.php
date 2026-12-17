<?php
if(!isset($base)){
    $base = '';
}

$notifteman = 0;
if(isset($_SESSION['user_id'])){
    $uidnotif = (int) $_SESSION['user_id'];
    try {
        $qnotif = mysqli_query($koneksi, "SELECT (SELECT COUNT(*) FROM pertemanan WHERE penerima_id=$uidnotif AND status='menunggu') + (SELECT COUNT(*) FROM pesan WHERE penerima_id=$uidnotif AND dibaca=0) AS n");
        $rnotif = mysqli_fetch_assoc($qnotif);
        $notifteman = (int) $rnotif['n'];
    } catch (Throwable $e) {
        $notifteman = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $judul; ?> | Looteria</title>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo $base; ?>css/navbar.css">
    <?php if(isset($css)){ ?>
    <link rel="stylesheet" href="<?php echo $base . $css; ?>">
    <?php } ?>
</head>
<body class="<?php echo $bodyclass; ?>" data-base="<?php echo $base; ?>">

<nav class="navbar navbar-expand-xl">
    <a class="navbar-brand" href="<?php echo $base; ?>index.php"><span class="logo-teks">Looteria</span></a>

    <div class="collapse navbar-collapse" id="menu-utama">
        <ul class="navbar-nav flex-xl-row menu">
            <li class="nav-item"><a class="nav-link <?php if($menuaktif == 'index'){ echo 'active'; } ?>" href="<?php echo $base; ?>index.php">Beranda</a></li>
            <li class="nav-item"><a class="nav-link <?php if($menuaktif == 'jelajah'){ echo 'active'; } ?>" href="<?php echo $base; ?>jelajah.php">Jelajah</a></li>
            <li class="nav-item"><a class="nav-link <?php if($menuaktif == 'perpustakaan'){ echo 'active'; } ?>" href="<?php echo $base; ?>perpustakaan.php">Perpustakaan</a></li>
            <li class="nav-item"><a class="nav-link <?php if($menuaktif == 'riwayat'){ echo 'active'; } ?>" href="<?php echo $base; ?>riwayat.php">Riwayat</a></li>
            <?php if(isset($_SESSION['user_id'])){ ?>
            <li class="nav-item"><a class="nav-link <?php if($menuaktif == 'teman'){ echo 'active'; } ?>" href="<?php echo $base; ?>teman.php">Teman<?php if($notifteman > 0){ ?><span class="lencana"><?php echo $notifteman; ?></span><?php } ?></a></li>
            <?php } ?>
            <?php if(isset($_SESSION['user_id'])){ ?>
            <li class="nav-item"><a class="nav-link <?php if($menuaktif == 'dev'){ echo 'active'; } ?>" href="<?php echo $base; ?>dev/index.php">Developer</a></li>
            <?php } ?>
            <?php if(adalah_admin()){ ?>
            <li class="nav-item"><a class="nav-link <?php if($menuaktif == 'admin'){ echo 'active'; } ?>" href="<?php echo $base; ?>admin/index.php">Admin</a></li>
            <?php } ?>
        </ul>
    </div>

    <div class="kanan">
        <button type="button" class="ikon-musik" id="tombol-musik" aria-pressed="false" aria-label="Putar musik" title="Putar musik">
            <img id="ikon-musik" src="<?php echo $base; ?>assets/icon_musik_off.png" alt="">
        </button>

        <a class="btn pil <?php if($menuaktif == 'topup'){ echo 'active'; } ?>" href="<?php echo $base; ?>topup.php">Top-up</a>

        <?php if(isset($_SESSION['user_id'])){ ?>
        <a class="btn pil" href="<?php echo $base; ?>profil.php">PROFIL</a>
        <?php } else { ?>
        <a class="btn pil" href="<?php echo $base; ?>masuk.php">MASUK</a>
        <?php } ?>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu-utama" aria-controls="menu-utama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
    </div>
</nav>
