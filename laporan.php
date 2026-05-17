<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
}
include 'koneksi.php'; 

// Default ke bulan dan tahun sekarang jika belum ada filter
$bulan_pilihan = $_GET['bulan'] ?? date('m');
$tahun_pilihan = $_GET['tahun'] ?? date('Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Bulanan - JagoWebDev School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: #343a40; width: 250px; position: fixed; color: #fff; }
        .nav-link { color: #c2c7d0; font-size: 14px; padding: 10px 20px; }
        .nav-link.active { background: #007bff; color: #fff; border-radius: 4px; margin: 0 10px; }
        .content-wrapper { margin-left: 250px; padding: 30px; }
        .card-laporan { border-top: 3px solid #28a745; border-radius: 8px; }
        @media print { .no-print { display: none; } .content-wrapper { margin-left: 0; padding: 0; } }
    </style>
</head>
<body>

<div class="sidebar no-print">
    <div class="p-3 border-bottom border-secondary text-center fw-bold">JagoWebDev School</div>
    <ul class="nav flex-column mt-3">
        <li><a href="index.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
        <li><a href="form_tambah.php" class="nav-link"><i class="bi bi-plus-circle me-2"></i> Input Transaksi</a></li>
        <li><a href="laporan.php" class="nav-link active"><i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan Bulanan</a></li>
        <li><a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-power me-2"></i> Logout</a></li>
    </ul>
</div>

<div class="content-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h4 class="fw-bold text-dark">Rekapitulasi Bulanan</h4>
        <button onclick="window.print()" class="btn btn-success shadow-sm">
            <i class="bi bi-printer me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="card bg-white p-4 mb-4 shadow-sm no-print border-0">
        <form action="" method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted">Pilih Bulan</label>
                <select name="bulan" class="form-select">
                    <?php
                    $bulan_nama = [
                        '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
                        '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
                    ];
                    foreach($bulan_nama as $val => $nama){
                        $sel = ($val == $bulan_pilihan) ? 'selected' : '';
                        echo "<option value='$val' $sel>$nama</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small text-muted">Pilih Tahun</label>
                <select name="tahun" class="form-select">
                    <?php 
                    $thn_skrg = date('Y');
                    for($x=$thn_skrg; $x>=2024; $x--){
                        $sel = ($x == $tahun_pilihan) ? 'selected' : '';
                        echo "<option value='$x' $sel>$x</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100 shadow-sm">
                    <i class="bi bi-funnel me-1"></i> Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>

    <div class="card card-laporan bg-white shadow-sm overflow-hidden">
        <div class="card-body p-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold m-0">LAPORAN KAS SEKOLAH</h2>
                <h5 class="text-muted">Periode: <?php echo $bulan_nama[$bulan_pilihan] . " " . $tahun_pilihan; ?></h5>
                <hr style="width: 100px; margin: 20px auto; border: 2px solid #007bff;">
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="bg-light text-center fw-bold small">
                        <tr>
                            <th width="150">TANGGAL</th>
                            <th>KETERANGAN</th>
                            <th>KATEGORI</th>
                            <th>PEMASUKAN</th>
                            <th>PENGELUARAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_m = 0;
                        $total_k = 0;
                        $sql = mysqli_query($koneksi, "SELECT t.*, k.nama_kategori FROM transaksi t 
                                                       LEFT JOIN kategori k ON t.id_kategori = k.id_kategori 
                                                       WHERE MONTH(t.tanggal)='$bulan_pilihan' AND YEAR(t.tanggal)='$tahun_pilihan'
                                                       ORDER BY t.tanggal ASC");
                        
                        if(mysqli_num_rows($sql) == 0){
                            echo "<tr><td colspan='5' class='text-center text-muted p-4'>Tidak ada data transaksi pada periode ini.</td></tr>";
                        }

                        while($d = mysqli_fetch_array($sql)){
                            $m = ($d['jenis'] == 'Pemasukan') ? $d['nominal'] : 0;
                            $k = ($d['jenis'] == 'Pengeluaran') ? $d['nominal'] : 0;
                            $total_m += $m;
                            $total_k += $k;
                            ?>
                            <tr>
                                <td class="text-center"><?php echo date('d/m/Y', strtotime($d['tanggal'])); ?></td>
                                <td><?php echo $d['nama_transaksi']; ?></td>
                                <td class="text-center small text-muted"><?php echo $d['nama_kategori'] ?? '-'; ?></td>
                                <td class="text-end text-success">Rp <?php echo number_format($m, 0, ',', '.'); ?></td>
                                <td class="text-end text-danger">Rp <?php echo number_format($k, 0, ',', '.'); ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="3" class="text-center">TOTAL ARUS KAS</td>
                            <td class="text-end text-success">Rp <?php echo number_format($total_m, 0, ',', '.'); ?></td>
                            <td class="text-end text-danger">Rp <?php echo number_format($total_k, 0, ',', '.'); ?></td>
                        </tr>
                        <tr class="table-primary shadow-sm">
                            <td colspan="3" class="text-center">SALDO AKHIR PERIODE</td>
                            <td colspan="2" class="text-center fs-5">Rp <?php echo number_format($total_m - $total_k, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="row mt-5 text-center">
                <div class="col-8"></div>
                <div class="col-4">
                    <p class="mb-5">Yogyakarta, <?php echo date('d F Y'); ?><br>Bendahara Sekolah,</p>
                    <br><br>
                    <p class="fw-bold text-decoration-underline"><?php echo $_SESSION['username']; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>