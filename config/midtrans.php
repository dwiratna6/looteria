<?php
define('MIDTRANS_PRODUKSI', false);
define('MIDTRANS_SERVER_KEY', 'SB-Mid-server-uJ4XhMfYuCxi875JrnbOzQnM');
// ===============================

define('MIDTRANS_AKTIF', MIDTRANS_SERVER_KEY != '');

if(MIDTRANS_PRODUKSI){
    define('MIDTRANS_URL', 'https://api.midtrans.com');
} else {
    define('MIDTRANS_URL', 'https://api.sandbox.midtrans.com');
}

?>
