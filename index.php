<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
}
include 'koneksi.php'; 

// Logika Hitung Kas Umum
$bulan_ini = date('m'); $tahun_ini = date('Y');
function hitung($jenis, $filter = "") {
    global $koneksi;
    $q = mysqli_query($koneksi, "SELECT SUM(nominal) as total FROM transaksi WHERE jenis='$jenis' $filter");
    $res = mysqli_fetch_array($q);
    return $res['total'] ?? 0;
}
$saldo_total  = hitung('Pemasukan') - hitung('Pengeluaran');
$masuk_bulan  = hitung('Pemasukan', "AND MONTH(tanggal)='$bulan_ini' AND YEAR(tanggal)='$tahun_ini'");
$keluar_bulan = hitung('Pengeluaran', "AND MONTH(tanggal)='$bulan_ini' AND YEAR(tanggal)='$tahun_ini'");

// Hitung Rekap SPP Bulan Ini untuk Informasi Cepat Dashboard
$total_spp_lunas = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pembayaran FROM spp_pembayaran WHERE status_bayar='Lunas'"));
$total_siswa     = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_siswa FROM siswa"));

// Data Grafik 6 Bulan
$label_grafik = []; $data_masuk = []; $data_keluar = [];
$nama_bulan = ["","Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
for ($i = 5; $i >= 0; $i--) {
    $timestamp = strtotime("-$i month");
    $b = date('m', $timestamp); $t = date('Y', $timestamp);
    $label_grafik[] = $nama_bulan[(int)$b];
    $data_masuk[] = hitung('Pemasukan', "AND MONTH(tanggal)='$b' AND YEAR(tanggal)='$t'");
    $data_keluar[] = hitung('Pengeluaran', "AND MONTH(tanggal)='$b' AND YEAR(tanggal)='$t'");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIKS PREMIUM - Hub Manajemen Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --sidebar-color: #1e293b; --aksen-biru: #3b82f6; }
        body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; overflow-x: hidden; }

        .sidebar { height: 100vh; background: var(--sidebar-color); width: 280px; position: fixed; top: 0; left: 0; overflow-y: auto; z-index: 1000; }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
        .sidebar-brand { padding: 30px 25px; background: linear-gradient(to right, #3b82f6, #2563eb); font-weight: 800; font-size: 1.3rem; color: #fff; position: sticky; top: 0; z-index: 10; }
        
        .nav-header { font-size: 0.65rem; font-weight: 800; color: #64748b; padding: 25px 25px 10px; text-transform: uppercase; letter-spacing: 1.5px; }
        .nav-link { color: #94a3b8; padding: 12px 25px; font-size: 0.9rem; font-weight: 500; display: flex; align-items: center; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-link i { font-size: 1.2rem; margin-right: 15px; }
        .nav-link:hover, .nav-link.active { background: rgba(255, 255, 255, 0.05); color: #fff; border-left: 4px solid var(--aksen-biru); }

        .main-content { margin-left: 280px; padding: 40px; }
        .glass-card { background: rgba(255, 255, 255, 0.95); border: 1px solid rgba(255, 255, 255, 0.3); border-radius: 24px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03); padding: 25px; transition: 0.3s ease; }
        .icon-box { width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: 20px; }
        .gradasi-biru { background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; }
        .gradasi-hijau { background: linear-gradient(135deg, #10b981, #047857); color: white; }
        .gradasi-oranye { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }
        .gradasi-ungu { background: linear-gradient(135deg, #a855f7, #7c3aed); color: white; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand"><i class="bi bi-shield-check me-2"></i> SIKS ENTERPRISE</div>
    
    <div class="p-4 text-center border-bottom border-secondary mb-2">
        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['nama']); ?>&background=3b82f6&color=fff&bold=true" class="rounded-circle mb-3 shadow-lg" width="70">
        <h6 class="text-white fw-bold mb-0 text-uppercase small"><?php echo $_SESSION['username']; ?></h6>
        <span class="badge bg-primary text-white border border-primary mt-1" style="font-size: 0.65rem;"><?php echo strtoupper($_SESSION['level']); ?></span>
    </div>

    <nav class="nav flex-column">
        <div class="nav-header">Panel Kontrol</div>
        <a href="index.php" class="nav-link active"><i class="bi bi-grid-1x2-fill"></i> Ringkasan Kas</a>

        <?php if($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Bendahara'): ?>
            <div class="nav-header">Modul Finansial</div>
            <a href="form_tambah.php" class="nav-link"><i class="bi bi-plus-circle text-primary"></i> Transaksi Baru</a>
            <a href="spp.php" class="nav-link"><i class="bi bi-cash-stack text-warning"></i> Pembayaran SPP</a>
        <?php endif; ?>

        <div class="nav-header">Arsip Laporan</div>
        <a href="laporan.php" class="nav-link"><i class="bi bi-file-earmark-text"></i> Rekap Bulanan</a>

        <?php if($_SESSION['level'] == 'Admin'): ?>
            <div class="nav-header">Sistem Data Master</div>
            <a href="profil.php" class="nav-link"><i class="bi bi-building"></i> Profil Sekolah</a>
            <a href="pegawai.php" class="nav-link"><i class="bi bi-people text-info"></i> Data Pegawai</a>
            <a href="siswa.php" class="nav-link"><i class="bi bi-person-badge text-success"></i> Data Siswa</a>
            <a href="kategori.php" class="nav-link"><i class="bi bi-tags text-warning"></i> Kelola Kategori</a>
        <?php endif; ?>
        
        <div class="nav-header">Autentikasi</div>
        <a href="logout.php" class="nav-link text-danger mb-5"><i class="bi bi-power"></i> Keluar</a>
    </nav>
</aside>

<main class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bolder m-0 text-dark">Selamat Datang, <?php echo $_SESSION['nama']; ?> 👋</h2>
            <p class="text-muted m-0 small">Hak Akses Sistem Anda saat ini sebagai: <strong class="text-primary"><?php echo $_SESSION['level']; ?></strong></p>
        </div>
        <div class="badge bg-white text-dark shadow-sm border p-3 rounded-pill fw-bold">
            <i class="bi bi-calendar3 me-2 text-primary"></i><?php echo date('d F Y'); ?>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="glass-card">
                <div class="icon-box gradasi-biru"><i class="bi bi-bank"></i></div>
                <small class="text-muted fw-bold">SALDO KAS UTAMA</small>
                <h4 class="fw-bold mb-0 text-primary">Rp <?php echo number_format($saldo_total,0,',','.'); ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card">
                <div class="icon-box gradasi-hijau"><i class="bi bi-graph-up-arrow"></i></div>
                <small class="text-muted fw-bold">PEMASUKAN BULAN INI</small>
                <h4 class="fw-bold mb-0 text-success">Rp <?php echo number_format($masuk_bulan,0,',','.'); ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card">
                <div class="icon-box gradasi-oranye"><i class="bi bi-graph-down-arrow"></i></div>
                <small class="text-muted fw-bold">PENGELUARAN BULAN INI</small>
                <h4 class="fw-bold mb-0 text-danger">Rp <?php echo number_format($keluar_bulan,0,',','.'); ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card">
                <div class="icon-box gradasi-ungu"><i class="bi bi-check-all"></i></div>
                <small class="text-muted fw-bold">RASIO SPP MEI LUNAS</small>
                <h4 class="fw-bold mb-0 text-purple"><?php echo $total_spp_lunas . ' / ' . $total_siswa; ?> Murid</h4>
            </div>
        </div>
    </div>

    <div class="glass-card">
        <h6 class="fw-bold mb-4"><i class="bi bi-activity me-2 text-primary"></i>Visualisasi Grafik Arus Finansial Sekolah</h6>
        <canvas id="luxuryChart" height="100"></canvas>
    </div>
</main>

<script>
const ctx = document.getElementById('luxuryChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($label_grafik); ?>,
        datasets: [{
            label: 'Uang Masuk',
            data: <?php echo json_encode($data_masuk); ?>,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.08)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Uang Keluar',
            data: <?php echo json_encode($data_keluar); ?>,
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239, 68, 68, 0.08)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>