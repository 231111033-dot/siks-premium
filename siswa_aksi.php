<?php 
include 'koneksi.php';

$nis    = $_POST['nis'];
$nama   = $_POST['nama_siswa'];
$kelas  = $_POST['kelas'];
$jk     = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];

mysqli_query($koneksi, "INSERT INTO siswa (nis, nama_siswa, kelas, jenis_kelamin, alamat) 
                        VALUES ('$nis', '$nama', '$kelas', '$jk', '$alamat')");

header("location:siswa.php?pesan=berhasil_tambah");
?>