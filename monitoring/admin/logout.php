<?php
session_start();

// Hapus semua data sesi
$_SESSION = [];

// Hancurkan sesi
session_destroy();

// Hapus cookie sesi untuk mencegah sesi tetap aktif setelah logout
setcookie(session_name(), '', time() - 3600, '/');  // Menghapus cookie sesi

// Arahkan pengguna ke halaman login
header("Location: ./../../auth/login.php");
exit();
?>
