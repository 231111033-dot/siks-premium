<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa - SIKS PREMIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: white; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 30px; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="d-flex align-items-center mb-4">
                <a href="siswa.php" class="btn btn-light rounded-circle me-3"><i class="bi bi-arrow-left"></i></a>
                <h3 class="fw-bold m-0">Tambah Murid Baru</h3>
            </div>

            <div class="glass-card">
                <form action="siswa_aksi.php" method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" class="form-control rounded-3" placeholder="Contoh: 23016" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_siswa" class="form-control rounded-3" placeholder="Masukkan nama" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Kelas</label>
                            <select name="kelas" class="form-select rounded-3" required>
                                <option value="">Pilih Kelas</option>
                                <option value="X-RPL">X-RPL</option>
                                <option value="X-TKJ">X-TKJ</option>
                                <option value="XI-RPL">XI-RPL</option>
                                <option value="XI-TKJ">XI-TKJ</option>
                                <option value="XII-RPL">XII-RPL</option>
                                <option value="XII-TKJ">XII-TKJ</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jenis Kelamin</label>
                            <div class="mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="L" required>
                                    <label class="form-check-label small">Laki-laki</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="P">
                                    <label class="form-check-label small">Perempuan</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Alamat Rumah</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="3" placeholder="Alamat lengkap..."></textarea>
                        </div>
                    </div>
                    <hr class="my-4 opacity-25">
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow">
                        <i class="bi bi-person-plus-fill me-2"></i>Daftarkan Siswa
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>