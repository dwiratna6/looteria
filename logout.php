<?php
include 'includes/fungsi.php';

session_unset();
session_destroy();

header('location: index.php');
exit;

?>