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
    <title>Data Personalia - SIKS PREMIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #3b82f6, #1d4ed8);
            --sidebar-color: #1e293b;
        }

        body { 
            background: #f1f5f9; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #1e293b;
        }

        /* AREA KONTEN */
        .main-container { padding: 40px; }

        /* HEADER MEWAH */
        .page-header {
            background: var(--primary-gradient);
            border-radius: 24px;
            padding: 40px;
            color: white;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);
            position: relative;
            overflow: hidden;
        }
        .page-header i.bg-icon {
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 150px;
            opacity: 0.1;
        }

        /* TABEL KACA (GLASSMORPHISM) */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }

        .table thead th {
            background: #f8fafc;
            text-transform: uppercase;
            font-size: 0.7rem;
            font-weight: 800;
            color: #64748b;
            letter-spacing: 1.5px;
            padding: 20px;
            border: none;
        }

        .table td {
            padding: 20px;
            vertical-align: middle;
            border-color: #f1f5f9;
        }

        /* AVATAR STYLE */
        .avatar-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        /* HIGHLIGHT KHUSUS BENDAHARA (PAK BAMBANG) & KEPALA SEKOLAH */
        .vip-row {
            background-color: rgba(59, 130, 246, 0.03);
        }
    </style>
</head>
<body>

<div class="container main-container">
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-800 m-0 text-white">Database Personalia</h1>
            <p class="m-0 opacity-75">Manajemen Pendidik dan Tenaga Kependidikan Sekolah</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-light rounded-pill px-4 fw-bold text-primary shadow-sm">
                <i class="bi bi-grid-1x2-fill me-2"></i>Dashboard
            </a>
            <button class="btn btn-dark rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Pegawai
            </button>
        </div>
        <i class="bi bi-people-fill bg-icon"></i>
    </div>

    <div class="glass-card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>PEGAWAI</th>
                        <th>NIP / ID</th>
                        <th>JABATAN</th>
                        <th>STATUS</th>
                        <th>KONTAK</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Urutan: Kepala Sekolah No 1, Bendahara No 2, Sisanya bebas
                    $sql = mysqli_query($koneksi, "SELECT * FROM pegawai ORDER BY 
                        CASE 
                            WHEN jabatan = 'Kepala Sekolah' THEN 1 
                            WHEN jabatan = 'Bendahara Sekolah' THEN 2 
                            ELSE 3 
                        END ASC, nama_pegawai ASC");
                    
                    while($d = mysqli_fetch_array($sql)){
                        $isVip = ($d['jabatan'] == 'Kepala Sekolah' || $d['jabatan'] == 'Bendahara Sekolah');
                        $warnaAvatar = ($d['jabatan'] == 'Bendahara Sekolah') ? '3b82f6' : 'random';
                        ?>
                        <tr class="<?php echo $isVip ? 'vip-row' : ''; ?>">
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($d['nama_pegawai']); ?>&background=<?php echo $warnaAvatar; ?>&color=fff&bold=true&rounded=true" class="avatar-wrapper me-3">
                                    <div>
                                        <div class="fw-bold text-dark"><?php echo $d['nama_pegawai']; ?></div>
                                        <small class="text-muted" style="font-size: 0.65rem;">Terdaftar: <?php echo date('Y'); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><code class="text-primary fw-bold"><?php echo $d['nip']; ?></code></td>
                            <td>
                                <div class="fw-bold text-dark small text-uppercase">
                                    <?php if($isVip) echo '<i class="bi bi-patch-check-fill text-primary me-1"></i>'; ?>
                                    <?php echo $d['jabatan']; ?>
                                </div>
                            </td>
                            <td>
                                <?php if($d['status_pegawai'] == 'Tetap'): ?>
                                    <span class="badge-status bg-success-subtle text-success border border-success-subtle">Tetap</span>
                                <?php else: ?>
                                    <span class="badge-status bg-warning-subtle text-warning border border-warning-subtle">Honorer</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="small fw-bold"><i class="bi bi-telephone-fill me-2 text-muted"></i><?php echo $d['telepon']; ?></div>
                                <a href="https://wa.me/<?php echo $d['telepon']; ?>" class="text-success text-decoration-none x-small fw-bold" style="font-size: 0.7rem;">HUBUNGI SEKARANG</a>
                            </td>
                            <td class="text-center">
                                <a href="#" class="btn-action bg-primary-subtle text-primary me-1"><i class="bi bi-pencil-fill"></i></a>
                                <a href="#" class="btn-action bg-danger-subtle text-danger"><i class="bi bi-trash-fill"></i></a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="mt-4 text-center">
        <p class="text-muted small">© 2026 SIKS PREMIUM - Dikembangkan oleh Bayu Admin</p>
    </div>
</div>

</body>
</html>