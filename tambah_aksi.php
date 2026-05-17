<?php 
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$tanggal        = $_POST['tanggal'];
$jenis          = $_POST['jenis'];
$id_kategori    = $_POST['id_kategori'];
$nama_transaksi = $_POST['nama_transaksi'];
$nominal        = $_POST['nominal'];
$deskripsi      = $_POST['deskripsi'];

// Input data ke database
$query = mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, jenis, id_kategori, nama_transaksi, nominal, deskripsi) 
                                 VALUES ('$tanggal', '$jenis', '$id_kategori', '$nama_transaksi', '$nominal', '$deskripsi')");

if($query){
    // Jika berhasil, balik ke index
    header("location:index.php?pesan=berhasil");
} else {
    // Jika gagal, tampilkan error
    echo "Error: " . mysqli_error($koneksi);
}
?>