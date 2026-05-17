<?php 
// Konfigurasi koneksi
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_keuanganbayu"; // Nama database disamakan

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek Koneksi
if (mysqli_connect_errno()){
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>