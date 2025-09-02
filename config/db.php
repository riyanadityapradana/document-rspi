<?php
// Konfigurasi koneksi database
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'pmkp'; // Ganti sesuai nama database Anda

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
?>
