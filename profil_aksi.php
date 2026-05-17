<?php 
include 'koneksi.php';

$nama   = $_POST['nama_sekolah'];
$npsn   = $_POST['npsn'];
$alamat = $_POST['alamat'];
$kepala = $_POST['kepala_sekolah'];
$bend   = $_POST['bendahara'];

$update = mysqli_query($koneksi, "UPDATE profil_sekolah SET 
    nama_sekolah = '$nama', 
    npsn = '$npsn', 
    alamat = '$alamat', 
    kepala_sekolah = '$kepala', 
    bendahara = '$bend' 
    WHERE id = 1");

header("location:profil.php?pesan=berhasil");
?>