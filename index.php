<?php
// Mulai sesi pengguna
session_start();

// Cek apakah pengguna sudah login
if (isset($_SESSION['user_id'])) {

    // Arahkan ke dasbor sesuai role
    if ($_SESSION['role'] === 'Admin') {
        header("Location: pages/admin/index.php");
    } else {
        header("Location: pages/user/index.php");
    }

} else {
    // Belum login, arahkan ke halaman login
    header("Location: pages/auth/login.php");
}

// Hentikan eksekusi setelah redirect
exit;
?>
