<?php
if(!isset($base)){
    $base = '';
}
if(!isset($_SESSION['user_id'])){
    kembali($base . 'masuk.php', 'Silakan masuk terlebih dahulu', 'danger');
}

?>