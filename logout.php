<?php 
// 1. Mulai session
session_start();

// 2. Hapus semua data session (menghapus status login)
session_destroy();

// 3. Alihkan kembali ke halaman login dengan pesan sukses
header("location:login.php?pesan=logout");
exit;
?>