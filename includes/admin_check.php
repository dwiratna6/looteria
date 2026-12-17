<?php
if(!isset($_SESSION['user_id']) || !adalah_admin()){
    kembali('../masuk.php', 'Halaman ini hanya untuk admin', 'danger');
}

?>