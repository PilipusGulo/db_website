<?php
session_start();
// Hapus semua variabel session
$_SESSION = array();
// Hancurkan session resmi
session_destroy();
// Balikkan ke halaman login
header("Location: login.php");
exit();
?>