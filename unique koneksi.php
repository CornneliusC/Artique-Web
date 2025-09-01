<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "unique register project";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
