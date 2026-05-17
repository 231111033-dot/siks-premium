<?php 
include 'koneksi.php';

$id = $_GET['id'];
$waktu_sekarang = date('Y-m-d H:i:s');

// 1. Ubah status SPP Siswa menjadi Lunas
mysqli_query($koneksi, "UPDATE spp_pembayaran SET status_bayar='Lunas', tgl_bayar='$waktu_sekarang' WHERE id_pembayaran='$id'");

// 2. OTOMATISASI EXTRA: Masukkan uang SPP ini ke Kas Utama Transaksi agar Saldo Dashboard bertambah!
$AmbilData = mysqli_query($koneksi, "SELECT s.nama_siswa FROM spp_pembayaran p JOIN siswa s ON p.id_siswa=s.id_siswa WHERE p.id_pembayaran='$id'");
$dataSiswa = mysqli_fetch_array($AmbilData);
$nama_murid = $dataSiswa['nama_siswa'];

$tgl_hari_ini = date('Y-m-d');
$deskripsi_kas = "Pembayaran SPP atas nama murid: " . $nama_murid;

mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, nama_transaksi, nominal, jenis, deskripsi) 
                        VALUES ('$tgl_hari_ini', 'Penerimaan SPP Siswa', 200000, 'Pemasukan', '$deskripsi_kas')");

header("location:spp.php?pesan=sukses");
?>