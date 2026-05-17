<?php
// 1. Menghubungkan ke database
include 'koneksi.php';

// 2. Mengecek apakah tombol simpan sudah diklik
if (isset($_POST['simpan'])) {
    
    // 3. Menangkap data dari form tambah
    $nama      = $_POST['nama_transaksi'];
    $nominal   = $_POST['nominal'];
    $deskripsi = $_POST['deskripsi']; // Menangkap data deskripsi baru
    $jenis     = $_POST['jenis'];
    $tanggal   = $_POST['tanggal'];

    // 4. Melakukan query insert ke tabel transaksi
    // Pastikan urutan kolom sesuai dengan database (id biasanya auto-increment jadi tidak perlu diisi)
    $query = mysqli_query($koneksi, "INSERT INTO transaksi (nama_transaksi, nominal, deskripsi, jenis, tanggal) 
                                     VALUES ('$nama', '$nominal', '$deskripsi', '$jenis', '$tanggal')");

    // 5. Mengecek apakah proses simpan berhasil
    if ($query) {
        // Jika berhasil, kembali ke index.php dengan pesan sukses
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='index.php';</script>";
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }

} else {
    // Jika file diakses tanpa melalui form, arahkan kembali ke index
    header("location:index.php");
}
?>