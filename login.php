<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Keuangan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #e9ecef; }
        .login-box { width: 400px; margin: 100px auto; }
        .card { border-top: 5px solid #007bff; border-radius: 10px; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="card shadow-lg">
        <div class="card-body p-4">
            <h3 class="text-center fw-bold mb-4">LOGIN SISTEM</h3>
            
            <?php 
            if(isset($_GET['pesan'])){
                if($_GET['pesan'] == "gagal"){
                    echo "<div class='alert alert-danger small text-center'>Login gagal! Username atau password salah.</div>";
                } else if($_GET['pesan'] == "logout"){
                    echo "<div class='alert alert-info small text-center'>Anda telah berhasil logout.</div>";
                } else if($_GET['pesan'] == "belum_login"){
                    echo "<div class='alert alert-warning small text-center'>Anda harus login untuk mengakses dashboard.</div>";
                }
            }
            ?>

            <form action="cek_login.php" method="post">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-bold">MASUK SEKARANG</button>
                </div>
            </form>
        </div>
    </div>
    <p class="text-center mt-3 text-muted small">&copy; 2026 JagoWebDev School - Bayu</p>
</div>

</body>
</html>