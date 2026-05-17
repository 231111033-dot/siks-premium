<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php?pesan=belum_login"); }
if($_SESSION['level'] == 'Kepala Sekolah'){ header("location:index.php?pesan=hak_akses"); }

include 'koneksi.php'; 

// Logika Fitur Filter Kelas
$filter_kelas = isset($_GET['kelas']) ? mysqli_real_escape_string($koneksi, $_GET['kelas']) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen SPP & Filter - SIKS ENTERPRISE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; }
        .glass-card { background: white; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.03); overflow: hidden; }
        .table thead th { background: #f8fafc; text-transform: uppercase; font-size: 0.7rem; font-weight: 800; color: #64748b; padding: 20px; border: none; letter-spacing: 1px; }
        .table td { padding: 18px 20px; vertical-align: middle; border-color: #f1f5f9; }
        .badge-status { padding: 6px 12px; border-radius: 8px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold m-0 text-dark">Loket SPP Premium</h2>
            <p class="text-muted m-0">Sistem Filter & Transaksi Real-time</p>
        </div>
        <div>
            <a href="tabungan.php" class="btn btn-warning rounded-pill px-4 fw-bold me-2 text-white">
                <i class="bi bi-piggy-bank-fill me-2"></i>Buka Tabungan Siswa
            </a>
            <a href="index.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">
                <i class="bi bi-arrow-left me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <div class="glass-card p-4 mb-4 shadow-sm bg-white">
        <form method="GET" action="spp.php" class="row align-items-center g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Saring Berdasarkan Kelas</label>
                <select name="kelas" class="form-select rounded-pill">
                    <option value="">-- Tampilkan Semua Kelas --</option>
                    <?php 
                    $q_kelas = mysqli_query($koneksi, "SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC");
                    while($k = mysqli_fetch_array($q_kelas)){
                        $selected = ($filter_kelas == $k['kelas']) ? 'selected' : '';
                        echo "<option value='".$k['kelas']."' $selected>Kelas ".$k['kelas']."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-3 pt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold w-100">
                    <i class="bi bi-funnel me-2"></i>Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="glass-card shadow-sm bg-white">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Besar Tagihan</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                        <th class="text-center">Tindakan Finansial</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $where_clause = "";
                    if($filter_kelas != "") {
                        $where_clause = "WHERE s.kelas = '$filter_kelas'";
                    }

                    $query = "SELECT p.*, s.nama_siswa, s.kelas, t.nominal, t.bulan, t.tahun 
                              FROM spp_pembayaran p
                              JOIN siswa s ON p.id_siswa = s.id_siswa
                              JOIN spp_tagihan t ON p.id_tagihan = t.id_tagihan
                              $where_clause
                              ORDER BY s.kelas ASC, s.nama_siswa ASC";
                    
                    $sql = mysqli_query($koneksi, $query);
                    if(mysqli_num_rows($sql) == 0){
                        echo "<tr><td colspan='6' class='text-center text-muted p-5'>Data siswa kelas ini tidak ditemukan atau belum diset tagihannya.</td></tr>";
                    }
                    while($d = mysqli_fetch_array($sql)){
                        $isLunas = ($d['status_bayar'] == 'Lunas');
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($d['nama_siswa']); ?>&background=random&color=fff&bold=true" class="rounded-circle me-3" width="35">
                                    <div class="fw-bold text-dark"><?php echo $d['nama_siswa']; ?></div>
                                </div>
                            </td>
                            <td><span class="fw-bold text-muted small"><?php echo $d['kelas']; ?></span></td>
                            <td class="fw-bold text-dark">Rp <?php echo number_format($d['nominal'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if($isLunas): ?>
                                    <span class="badge-status bg-success-subtle text-success border border-success-subtle">Lunas</span>
                                <?php else: ?>
                                    <span class="badge-status bg-danger-subtle text-danger border border-danger-subtle">Belum Lunas</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted font-monospace">
                                <?php echo $d['tgl_bayar'] ? date('d/m/Y H:i', strtotime($d['tgl_bayar'])) : '-'; ?>
                            </td>
                            <td class="text-center">
                                <?php if(!$isLunas): ?>
                                    <a href="spp_proses.php?id=<?php echo $d['id_pembayaran']; ?>" 
                                       class="btn btn-success btn-sm rounded-pill px-3 fw-bold"
                                       onclick="return confirm('Konfirmasi pembayaran tunai Rp 200.000 untuk <?php echo $d['nama_siswa']; ?>?')">
                                        <i class="bi bi-check-all me-1"></i>Bayar Tunai
                                    </a>
                                <?php else: ?>
                                    <a href="spp_kuitansi.php?id=<?php echo $d['id_pembayaran']; ?>" 
                                       target="_blank" 
                                       class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                                        <i class="bi bi-printer-fill me-1"></i>Cetak Struk
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSukses"  tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0" style="border-radius: 20px; box-shadow: 0 15px 50px rgba(0,0,0,0.1);">
      <div class="modal-body text-center p-5">
        <div class="text-success mb-4" style="font-size: 4rem;"><i class="bi bi-check-circle-fill"></i></div>
        <h4 class="fw-bold mb-2">Pembayaran Sukses!</h4>
        <p class="text-muted small mb-4">Dana SPP masuk kas utama dan kuitansi pembayaran resmi siap dicetak sekarang.</p>
        <a href="spp_kuitansi.php?id=<?php echo $_GET['trx_id'] ?? ''; ?>" target="_blank" class="btn btn-primary rounded-pill px-4 fw-bold me-2">
            <i class="bi bi-printer me-2"></i>Cetak Kuitansi Sekarang
        </a>
        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold border" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
<script>
    var myModal = new bootstrap.Modal(document.getElementById('modalSukses'));
    myModal.show();
</script>
<?php endif; ?>
</body>
</html>