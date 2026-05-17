<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include 'koneksi.php';

// Logika Simpan Setoran / Penarikan Tabungan
if(isset($_POST['simpan_tabungan'])) {
    $id_siswa = $_POST['id_siswa'];
    $jenis = $_POST['jenis_transaksi'];
    $nominal = $_POST['nominal'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $tgl = date('Y-m-d H:i:s');
    
    mysqli_query($koneksi, "INSERT INTO tabungan_siswa (id_siswa, tanggal, jenis_transaksi, nominal, keterangan) VALUES ('$id_siswa', '$tgl', '$jenis', '$nominal', '$keterangan')");
    header("location:tabungan.php?pesan=sukses_tabungan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Tabungan Murid - SIKS PREMIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: white; border-radius: 20px; border:none; }
    </style>
</head>
<body>
<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold m-0">Sistem Perbankan Tabungan Siswa</h2>
            <p class="text-muted m-0">Kelola Simpanan Mandiri Siswa</p>
        </div>
        <a href="spp.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">← Kembali ke Loket</a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card p-4 shadow-sm">
                <h5 class="fw-bold mb-4 text-primary"><i class="bi bi-piggy-bank me-2"></i>Input Mutasi</h5>
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Murid</label>
                        <select name="id_siswa" class="form-select rounded-pill" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php 
                            $s = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama_siswa ASC");
                            while($siswa = mysqli_fetch_array($s)){
                                echo "<option value='".$siswa['id_siswa']."'>".$siswa['nama_siswa']." (Kelas ".$siswa['kelas'].")</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Jenis Transaksi</label>
                        <select name="jenis_transaksi" class="form-select rounded-pill" required>
                            <option value="Setoran">Setoran (Uang Masuk)</option>
                            <option value="Penarikan">Penarikan (Ambil Uang)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nominal (Rp)</label>
                        <input type="number" name="nominal" class="form-select rounded-pill" placeholder="Contoh: 50000" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-select rounded-pill" placeholder="Contoh: Tabungan Pekan Ke-1" required>
                    </div>
                    <button type="submit" name="simpan_tabungan" class="btn btn-success rounded-pill fw-bold w-100 py-2">
                        <i class="bi bi-cloud-arrow-up me-2"></i>Simpan Mutasi Saldo
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card shadow-sm table-responsive">
                <div class="p-4 bg-light border-bottom fw-bold text-dark"><i class="bi bi-clock-history me-2 text-warning"></i>Riwayat Transaksi Buku Tabungan</div>
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Siswa</th>
                            <th>Jenis</th>
                            <th>Nominal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $tab = mysqli_query($koneksi, "SELECT t.*, s.nama_siswa, s.kelas FROM tabungan_siswa t JOIN siswa s ON t.id_siswa=s.id_siswa ORDER BY t.id_tabungan DESC");
                        if(mysqli_num_rows($tab) == 0) {
                            echo "<tr><td colspan='5' class='text-center text-muted p-5'>Belum ada transaksi tabungan hari ini.</td></tr>";
                        }
                        while($t = mysqli_fetch_array($tab)){
                            $isSetor = ($t['jenis_transaksi'] == 'Setoran');
                            ?>
                            <tr>
                                <td class="small text-muted"><?php echo date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
                                <td class="fw-bold"><?php echo $t['nama_siswa']; ?> <span class="badge bg-secondary style='font-size:0.6rem;'"><?php echo $t['kelas']; ?></span></td>
                                <td>
                                    <span class="badge rounded-pill <?php echo $isSetor ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo $t['jenis_transaksi']; ?>
                                    </span>
                                </td>
                                <td class="fw-bold <?php echo $isSetor ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $isSetor ? '+' : '-'; ?> Rp <?php echo number_format($t['nominal'],0,',','.'); ?>
                                </td>
                                <td class="small text-muted"><?php echo $t['keterangan']; ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>