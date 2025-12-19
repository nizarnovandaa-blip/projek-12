<?php
// NIM: [A12.202407189] | Nama: [Muhammad Nizar Novanda]
$host = "localhost";
$user = "root";
$pass = "";
$db = "universitas"; // Sesuaikan dengan nama database Anda [cite: 11]

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal : " . mysqli_connect_error());
}
?>