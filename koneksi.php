<?php
$host     = "localhost"; 
$user     = "root"; // <-- UBAH BAGIAN INI MENJADI root
$password = ""; // Untuk XAMPP default-nya dikosongkan seperti ini
$database = "db_website"; 

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>