<?php 
include 'koneksi.php';
$nama = $_POST['nama_kategori'];
mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
header("location:kategori.php");
?>