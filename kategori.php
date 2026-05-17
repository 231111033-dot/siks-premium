<?php 
session_start();
if($_SESSION['status'] != "login"){ header("location:login.php"); }
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kategori - SIKS PREMIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card { background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary m-0">Kelola Kategori</h3>
        <a href="index.php" class="btn btn-dark rounded-pill px-4">Dashboard</a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card p-4">
                <h6 class="fw-bold mb-3">Tambah Kategori Baru</h6>
                <form action="kategori_aksi.php" method="post">
                    <div class="mb-3">
                        <label class="small fw-bold mb-1">Nama Kategori</label>
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Dana BOS" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow">Simpan</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="glass-card overflow-hidden">
                <table class="table table-hover mb-0">
                    <thead class="table-light small fw-bold">
                        <tr>
                            <th class="p-3">NO</th>
                            <th>NAMA KATEGORI</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $sql = mysqli_query($koneksi, "SELECT * FROM kategori");
                        while($d = mysqli_fetch_array($sql)){
                            ?>
                            <tr>
                                <td class="p-3"><?php echo $no++; ?></td>
                                <td class="fw-bold"><?php echo $d['nama_kategori']; ?></td>
                                <td class="text-center">
                                    <a href="kategori_hapus.php?id=<?php echo $d['id_kategori']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Hapus kategori ini?')"><i class="bi bi-trash"></i></a>
                                </td>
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