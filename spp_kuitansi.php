<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include 'koneksi.php';

$id = $_GET['id'];

// Ambil data pembayaran spesifik berdasarkan ID beserta data siswa & instansi sekolah
$query = mysqli_query($koneksi, "SELECT p.*, s.nama_siswa, s.nis, s.kelas, t.nominal, t.bulan, t.tahun 
                                 FROM spp_pembayaran p
                                 JOIN siswa s ON p.id_siswa = s.id_siswa
                                 JOIN spp_tagihan t ON p.id_tagihan = t.id_tagihan
                                 WHERE p.id_pembayaran = '$id'");
$d = mysqli_fetch_array($query);

// Ambil data profil sekolah untuk KOP SURAT
$query_sekolah = mysqli_query($koneksi, "SELECT * FROM profil_sekolah LIMIT 1");
$s = mysqli_fetch_array($query_sekolah);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi SPP _ <?php echo $d['nama_siswa']; ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; color: #000; background: #fff; padding: 20px; font-size: 14px; }
        .kuitansi-box { width: 600px; margin: auto; border: 2px dashed #000; padding: 30px; background: #fff; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; text-transform: uppercase; font-size: 18px; }
        .header p { margin: 5px 0 0 0; font-size: 12px; }
        .title { text-align: center; font-weight: bold; font-size: 16px; margin-bottom: 25px; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table td { padding: 8px 0; vertical-align: top; }
        .total-box { border: 2px solid #000; padding: 10px; font-weight: bold; font-size: 16px; display: inline-block; margin-top: 15px; }
        .footer { margin-top: 40px; text-align: right; }
        .ttd-box { display: inline-block; text-align: center; width: 200px; }
        .ttd-space { height: 70px; }
        
        /* Tombol Cetak Otomatis Hilang Saat Diprint */
        .no-print { text-align: center; margin-bottom: 20px; }
        .btn-print { background: #2563eb; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; text-decoration: none; font-family: sans-serif; }
        @media print { .no-print { display: none; } body { padding: 0; } .kuitansi-box { border: none; width: 100%; } }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="btn-print">🖨️ Cetak Dokumen Sekarang</button>
    <a href="spp.php" style="font-family: sans-serif; margin-left: 15px; color: #64748b; text-decoration: none; font-size: 14px;">← Kembali</a>
</div>

<div class="kuitansi-box">
    <div class="header">
        <h2><?php echo $s['nama_sekolah'] ?? 'SMK NEGERI INDONESIA'; ?></h2>
        <p><?php echo $s['alamat'] ?? 'Jl. Pendidikan No. 1, Yogyakarta'; ?> | NPSN: <?php echo $s['npsn'] ?? '12345678'; ?></p>
    </div>

    <div class="title">BUKTI PEMBAYARAN SPP RESMI</div>

    <table>
        <tr>
            <td style="width: 30%;">No. Transaksi</td>
            <td style="width: 5%;">:</td>
            <td style="font-weight: bold;">TRX-SPP-00<?php echo $d['id_pembayaran']; ?></td>
        </tr>
        <tr>
            <td>Nomor Induk (NIS)</td>
            <td>:</td>
            <td><?php echo $d['nis']; ?></td>
        </tr>
        <tr>
            <td>Nama Lengkap Siswa</td>
            <td>:</td>
            <td><?php echo $d['nama_siswa']; ?></td>
        </tr>
        <tr>
            <td>Kelas / Jurusan</td>
            <td>:</td>
            <td><?php echo $d['kelas']; ?></td>
        </tr>
        <tr>
            <td>Pembayaran Bulan</td>
            <td>:</td>
            <td style="font-weight: bold; text-transform: uppercase;"><?php echo $d['bulan'] . ' ' . $d['tahun']; ?></td>
        </tr>
        <tr>
            <td>Metode Pembayaran</td>
            <td>:</td>
            <td><?php echo $d['metode_bayar']; ?> (LUNAS)</td>
        </tr>
    </table>

    <div style="border-top: 1px dashed #000; padding-top: 15px;">
        <span>Jumlah Uang Dibayar:</span><br>
        <div class="total-box">
            Rp <?php echo number_format($d['nominal'], 0, ',', '.'); ?>
        </div>
    </div>

    <div class="footer">
        <div class="ttd-box">
            <span>Yogyakarta, <?php echo date('d M Y', strtotime($d['tgl_bayar'])); ?></span><br>
            <span>Bendahara Sekolah,</span>
            <div class="ttd-space"></div>
            <span style="font-weight: bold; text-decoration: underline;"><?php echo $s['bendahara'] ?? 'Bambang Bayu Permadi, S.Pd'; ?></span>
        </div>
    </div>
</div>

<script>
    // Otomatis memicu printer browser saat halaman dimuat
    window.onload = function() {
        // window.print(); // Hapus tanda komentar (//) di depan jika ingin langsung print otomatis saat diklik
    }
</script>

</body>
</html>