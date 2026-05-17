<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php?pesan=belum_login"); }
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Siswa - SIKS PREMIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; }
        .glass-card { background: white; border-radius: 24px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        .table thead th { background: #f8fafc; text-transform: uppercase; font-size: 0.7rem; font-weight: 800; color: #64748b; padding: 20px; border: none; letter-spacing: 1px; }
        .table td { padding: 18px 20px; vertical-align: middle; border-color: #f1f5f9; }
        .badge-kelas { background: #e0f2fe; color: #0369a1; font-weight: 700; border-radius: 8px; padding: 6px 12px; font-size: 0.7rem; border: 1px solid #bae6fd; }
        .avatar-siswa { width: 40px; height: 40px; border-radius: 12px; object-fit: cover; }
        
        /* Notifikasi Animasi */
        .alert-custom { border-radius: 15px; border: none; font-weight: 600; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold m-0 text-dark">Database Siswa Aktif</h2>
            <p class="text-muted m-0">Manajemen data murid dan administrasi kelas</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">Dashboard</a>
            <a href="siswa_tambah.php" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-person-plus-fill me-2"></i>Tambah Siswa
            </a>
        </div>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <div class="alert alert-success alert-dismissible fade show alert-custom mb-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong>Berhasil!</strong> Data siswa telah diperbarui.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="glass-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Identitas Siswa</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>L/P</th>
                        <th>Alamat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sql = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY kelas ASC, nama_siswa ASC");
                    if(mysqli_num_rows($sql) == 0){
                        echo "<tr><td colspan='6' class='text-center py-5 text-muted small italic'>Belum ada data siswa terdaftar.</td></tr>";
                    }
                    while($d = mysqli_fetch_array($sql)){
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($d['nama_siswa']); ?>&background=random&color=fff&bold=true" class="avatar-siswa me-3 shadow-sm">
                                    <div class="fw-bold text-dark"><?php echo $d['nama_siswa']; ?></div>
                                </div>
                            </td>
                            <td class="text-muted small fw-bold"><?php echo $d['nis']; ?></td>
                            <td><span class="badge-kelas"><?php echo $d['kelas']; ?></span></td>
                            <td>
                                <span class="badge <?php echo $d['jenis_kelamin'] == 'L' ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger'; ?> rounded-pill" style="font-size: 0.65rem; font-weight: 700;">
                                    <?php echo $d['jenis_kelamin'] == 'L' ? 'LAKI-LAKI' : 'PEREMPUAN'; ?>
                                </span>
                            </td>
                            <td class="small text-muted" style="max-width: 200px;"><?php echo $d['alamat']; ?></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-light text-primary border-0 rounded-3 me-1"><i class="bi bi-pencil-square"></i></button>
                                    <a href="siswa_hapus.php?id=<?php echo $d['id_siswa']; ?>" 
                                       class="btn btn-sm btn-light text-danger border-0 rounded-3" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data <?php echo $d['nama_siswa']; ?>?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>