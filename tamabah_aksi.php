<?php 
include 'koneksi.php';

$tanggal        = $_POST['tanggal'];
$jenis          = $_POST['jenis'];
$id_kategori    = $_POST['id_kategori']; // Ambil kategori
$nama_transaksi = $_POST['nama_transaksi'];
$nominal        = $_POST['nominal'];
$deskripsi      = $_POST['deskripsi'];

mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, jenis, id_kategori, nama_transaksi, nominal, deskripsi) 
                        VALUES ('$tanggal', '$jenis', '$id_kategori', '$nama_transaksi', '$nominal', '$deskripsi')");

header("location:index.php");
?>