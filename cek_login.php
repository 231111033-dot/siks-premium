<?php 
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($query);

if($cek > 0){
    $data = mysqli_fetch_assoc($query);
    
    $_SESSION['username'] = $username;
    $_SESSION['nama']     = $data['nama'];
    $_SESSION['level']    = $data['level']; // Menyimpan tingkatan hak akses (Admin/Bendahara/Kepsek)
    $_SESSION['status']   = "login";
    
    header("location:index.php");
} else {
    header("location:login.php?pesan=gagal");
}
?>