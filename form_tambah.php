<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
}
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - JagoWebDev School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: #343a40; width: 250px; position: fixed; color: #fff; }
        .nav-link { color: #c2c7d0; font-size: 14px; padding: 10px 20px; }
        .nav-link.active { background: #007bff; color: #fff; border-radius: 4px; margin: 0 10px; }
        .content-wrapper { margin-left: 250px; padding: 30px; }
        .card { border-top: 3px solid #007bff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-label { font-weight: 600; color: #495057; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-3 border-bottom border-secondary text-center fw-bold">JagoWebDev School</div>
    <ul class="nav flex-column mt-3">
        <li><a href="index.php" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
        <li><a href="form_tambah.php" class="nav-link active"><i class="bi bi-plus-circle me-2"></i> Input Transaksi</a></li>
        <li><a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-power me-2"></i> Logout</a></li>
    </ul>
</div>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0"><i class="bi bi-pencil-square me-2 text-primary"></i> Form Input Transaksi Kas</h5>
                        <a href="index.php" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                    </div>
                    
                    <form action="tambah_aksi.php" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Transaksi</label>
                                <input type="date" name="tanggal" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kas</label>
                                <select name="jenis" class="form-select" required shadow-sm>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Pemasukan">Pemasukan (Debet)</option>
                                    <option value="Pengeluaran">Pengeluaran (Kredit)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php 
                                $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while($k = mysqli_fetch_array($kat)){
                                    echo "<option value='".$k['id_kategori']."'>".$k['nama_kategori']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Transaksi</label>
                            <input type="text" name="nama_transaksi" class="form-control" placeholder="Contoh: Pembayaran SPP Kelas X" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nominal (Rp)</label>
                            <input type="number" name="nominal" class="form-control" placeholder="Masukkan angka saja" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Deskripsi / Keterangan</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tambahkan rincian jika perlu..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold py-2 shadow-sm">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i> Simpan Transaksi
                            </button>
                            <button type="reset" class="btn btn-light text-muted border-0">Reset Form</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>