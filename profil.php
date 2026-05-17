<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include 'koneksi.php'; 

// Ambil data profil
$query = mysqli_query($koneksi, "SELECT * FROM profil_sekolah LIMIT 1");
$d = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Sekolah - SIKS PREMIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .main-content { padding: 40px; }
        .glass-card { background: white; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 30px; }
        .profile-header { background: linear-gradient(135deg, #3b82f6, #1d4ed8); border-radius: 20px; padding: 40px; color: white; margin-bottom: -50px; }
    </style>
</head>
<body>

<div class="container main-content">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="profile-header shadow-lg">
                <div class="d-flex align-items-center">
                    <div class="bg-white p-3 rounded-4 shadow me-4">
                        <i class="bi bi-building-fill text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1"><?php echo $d['nama_sekolah']; ?></h2>
                        <p class="mb-0 opacity-75"><i class="bi bi-geo-alt-fill me-2"></i><?php echo $d['alamat']; ?></p>
                    </div>
                </div>
            </div>

            <div class="glass-card mt-5 pt-5">
                <div class="d-flex justify-content-between align-items-center mb-4 pt-4">
                    <h5 class="fw-bold m-0 text-primary">Informasi Identitas Sekolah</h5>
                    <a href="index.php" class="btn btn-light rounded-pill btn-sm px-3 border">Kembali ke Dashboard</a>
                </div>

                <form action="profil_aksi.php" method="post">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Nama Resmi Sekolah</label>
                            <input type="text" name="nama_sekolah" class="form-control rounded-3" value="<?php echo $d['nama_sekolah']; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">NPSN</label>
                            <input type="text" name="npsn" class="form-control rounded-3" value="<?php echo $d['npsn']; ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control rounded-3" rows="3"><?php echo $d['alamat']; ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah" class="form-control rounded-3" value="<?php echo $d['kepala_sekolah']; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nama Bendahara</label>
                            <input type="text" name="bendahara" class="form-control rounded-3" value="<?php echo $d['bendahara']; ?>">
                        </div>
                    </div>

                    <hr class="my-4 opacity-25">
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary fw-bold py-3 rounded-4 shadow">
                            <i class="bi bi-cloud-check-fill me-2"></i>Simpan Perubahan Identitas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>