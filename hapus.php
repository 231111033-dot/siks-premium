<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Hapus data berdasarkan ID
$query = mysqli_query($koneksi, "DELETE FROM transaksi WHERE id='$id'");

if ($query) {
    echo "<script>alert('Data Berhasil Dihapus!'); window.location='index.php';</script>";
} else {
    echo "Gagal menghapus: " . mysqli_error($koneksi);
}
?>