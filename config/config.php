<?php
// Set timezone agar perhitungan tanggal (overdue) akurat
date_default_timezone_set('Asia/Jakarta');

// Koneksi ke database

$host   = 'localhost';
$user   = 'root';
$pass   = ''; 
$dbname = 'taskhub_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Definisikan alamat dasar project (Base URL)
    // Ini membantu agar link ke folder uploads/ selalu benar
    define('BASE_URL', 'http://localhost/taskhub/');
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
