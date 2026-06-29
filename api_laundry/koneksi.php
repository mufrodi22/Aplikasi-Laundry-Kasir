<?php
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "db_laundry"; 

$konek = mysqli_connect($host, $user, $pass, $db);

if (!$konek) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>