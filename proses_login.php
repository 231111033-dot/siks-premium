<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // Di database tadi kita isi '123'

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['status'] = "login";
        $_SESSION['username'] = $data['username'];
        $_SESSION['user_id'] = $data['id'];
        
        header("location:index.php");
    } else {
        echo "<script>alert('Login Gagal! Username atau Password salah.'); window.location='login.php';</script>";
    }
}
?>