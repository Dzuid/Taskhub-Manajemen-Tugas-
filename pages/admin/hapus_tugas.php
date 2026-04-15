<?php
session_start();
require_once '../../config/config.php';

// Cek role — hanya Admin yang boleh mengakses halaman ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// Ambil ID tugas dari URL, contoh: hapus_tugas.php?id=5
$task_id = $_GET['id'];

// Hapus tugas berdasarkan ID
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
$stmt->execute(['id' => $task_id]);

// Kembali ke dasbor admin setelah dihapus
header("Location: index.php?msg=success_delete");
?>
