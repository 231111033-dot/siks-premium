<?php
include 'koneksi.php';
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama_transaksi'];
    $nominal = $_POST['nominal'];
    $jenis = $_POST['jenis'];
    $tanggal = $_POST['tanggal'];

    $query = mysqli_query($koneksi, "UPDATE transaksi SET nama_transaksi='$nama', nominal='$nominal', jenis='$jenis', tanggal='$tanggal' WHERE id='$id'");
    
    if($query){
        echo "<script>alert('Data Berhasil Diupdate!'); window.location='index.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>