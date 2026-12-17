<?php
?>
<div class="col">
    <a class="kartu-game" href="game.php?id=<?php echo $g['id']; ?>">
        <img src="assets/cover/<?php echo htmlspecialchars($g['cover']); ?>" alt="">
        <div class="isi">
            <b><?php echo htmlspecialchars($g['judul']); ?></b>
            <span class="kecil"><?php echo htmlspecialchars($g['nama_kategori']); ?></span>
            <span class="harga"><?php echo label_harga($g); ?></span>
        </div>
    </a>
</div>
