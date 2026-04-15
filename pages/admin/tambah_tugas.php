<?php
session_start();
require_once '../../config/config.php';

// Cek role — hanya Admin yang boleh mengakses halaman ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// Ambil data dari form tambah tugas
$title       = $_POST['title'];
$description = $_POST['description'];
$due_date    = $_POST['due_date'];       // Tenggat waktu yang dipilih
$user_id     = $_POST['assigned_to'];   // ID karyawan yang dituju
$created_by  = $_SESSION['user_id'];    // ID Admin yang membuat tugas

// Simpan tugas baru ke database, status default adalah 'Open'
$stmt = $pdo->prepare("INSERT INTO tasks (title, description, due_date, user_id, created_by) VALUES (:title, :description, :due_date, :user_id, :created_by)");

$stmt->execute([
    'title'       => $title,
    'description' => $description,
    'due_date'    => $due_date,
    'user_id'     => $user_id,
    'created_by'  => $created_by
]);

// Kembali ke dasbor admin setelah berhasil disimpan
header("Location: index.php?msg=success_add");
?>
