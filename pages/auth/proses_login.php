<?php
// Mulai sesi untuk menyimpan data login pengguna
session_start();

// Hubungkan ke database
require_once '../../config/config.php';

// Ambil data dari form login
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Cari username di database
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
$stmt->execute(['username' => $username]);

// Simpan hasilnya
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Cek apakah username ada dan password cocok
if ($user && password_verify($password, $user['password'])) {
    
    // Login berhasil, simpan data pengguna ke sesi
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    
    // Arahkan ke halaman utama untuk dipilah sesuai role
    header("Location: ../../index.php");
} else {
    // Username atau password salah, kembali ke login
    header("Location: login.php?msg=error");
}
?>
