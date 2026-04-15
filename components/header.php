<?php
// Cek status sesi tanpa memulai ulang jika sudah aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskHub Management</title>
    <meta name="description" content="Aplikasi Manajemen Tugas untuk Ujikom">
    <!-- File CSS tampilan -->
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <!-- Navbar hanya muncul jika pengguna sudah login -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <nav class="navbar">
        <a href="../../index.php" class="navbar-brand">TaskHub</a>
        <div class="navbar-menu">
            <!-- Tampilkan badge role pengguna -->
            <span class="badge status-<?= $_SESSION['role'] === 'Admin' ? 'Done' : 'Open' ?>"><?= $_SESSION['role'] ?></span>
            <a href="../auth/logout.php" class="nav-link">Logout</a>
        </div>
    </nav>
    <?php endif; ?>

    <main class="container">
