<?php
$daftarmenu = array(
    'index' => 'Ringkasan',
    'review' => 'Review Game',
    'transaksi' => 'Transaksi',
    'voucher' => 'Voucher'
);
?>
<div class="menu-admin">
    <?php foreach($daftarmenu as $file => $nama){ ?>
    <a class="btn btn-kecil <?php if($menuadmin == $file){ echo ''; } else { echo 'btn-garis'; } ?>" href="<?php echo $file; ?>.php"><?php echo $nama; ?></a>
    <?php } ?>
</div>
