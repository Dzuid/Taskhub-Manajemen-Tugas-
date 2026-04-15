<?php
// Mulai sesi
session_start();

// Hubungkan ke database
require_once '../../config/config.php';

// Ambil data dari form registrasi
$username = $_POST['username'];
$role     = $_POST['role']; // Nilainya 'Admin' atau 'User'

// Hash password sebelum disimpan ke database agar tidak terbaca langsung
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Cek apakah username sudah dipakai
$stmtCek = $pdo->prepare("SELECT id FROM users WHERE username = :username");
$stmtCek->execute(['username' => $username]);

if ($stmtCek->rowCount() > 0) {
    // Username sudah ada, kembali ke halaman register
    header("Location: register.php?msg=exists");
    exit;
}

// Simpan data pengguna baru ke database
$stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
$stmt->execute(['username' => $username, 'password' => $password, 'role' => $role]);

// Registrasi berhasil, arahkan ke login
header("Location: login.php?msg=registered");
?>
