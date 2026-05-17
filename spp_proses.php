<?php 
include 'koneksi.php';

$id = $_GET['id'];
$waktu_sekarang = date('Y-m-d H:i:s');

$update_spp = mysqli_query($koneksi, "UPDATE spp_pembayaran SET status_bayar='Lunas', tgl_bayar='$waktu_sekarang' WHERE id_pembayaran='$id'");

if($update_spp) {
    $AmbilData = mysqli_query($koneksi, "SELECT s.nama_siswa FROM spp_pembayaran p JOIN siswa s ON p.id_siswa=s.id_siswa WHERE p.id_pembayaran='$id'");
    $dataSiswa = mysqli_fetch_array($AmbilData);
    $nama_murid = $dataSiswa['nama_siswa'];

    $tgl_hari_ini = date('Y-m-d');
    $deskripsi_kas = "Penerimaan dana SPP bulanan murid: " . $nama_murid;

    mysqli_query($koneksi, "INSERT INTO transaksi (tanggal, nama_transaksi, nominal, jenis, deskripsi) 
                            VALUES ('$tgl_hari_ini', 'Penerimaan SPP Siswa', 200000, 'Pemasukan', '$deskripsi_kas')");

    // Diarahkan kembali sambil melempar ID Transaksi agar dibaca oleh Modal Pop-up
    header("location:spp.php?pesan=sukses&trx_id=".$id);
} else {
    echo "Gagal memproses pembayaran.";
}
?>