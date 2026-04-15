<?php
session_start();
require_once '../../config/config.php';

// Cek role — halaman ini khusus Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// Ambil data dari form edit tugas
$task_id     = $_POST['task_id'];
$title       = $_POST['title'];
$description = $_POST['description'];
$due_date    = $_POST['due_date'];
$user_id     = $_POST['assigned_to'];
$status      = $_POST['status'];

$fileName = null;

// Proses upload jika admin memilih file baru
if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {

    $allowed_extensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];

    $originalName   = basename($_FILES['attachment']['name']);
    $file_extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($file_extension, $allowed_extensions)) {
        header("Location: index.php?msg=invalid_file");
        exit;
    }

    // Nama file dibuat unik pakai timestamp agar tidak bentrok
    $fileName    = time() . '_' . preg_replace('/\s+/', '_', $originalName);
    $upload_path = '../../uploads/' . $fileName;

    move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path);
}

// Jika ada file baru, update sekaligus kolom file_name
if ($fileName) {
    $stmt = $pdo->prepare("UPDATE tasks SET title = :title, description = :description, due_date = :due_date, user_id = :user_id, status = :status, file_name = :file_name WHERE id = :id");
    $stmt->execute([
        'title'       => $title,
        'description' => $description,
        'due_date'    => $due_date,
        'user_id'     => $user_id,
        'status'      => $status,
        'file_name'   => $fileName,
        'id'          => $task_id
    ]);
} else {
    // Tidak ada file baru — file lama dibiarkan
    $stmt = $pdo->prepare("UPDATE tasks SET title = :title, description = :description, due_date = :due_date, user_id = :user_id, status = :status WHERE id = :id");
    $stmt->execute([
        'title'       => $title,
        'description' => $description,
        'due_date'    => $due_date,
        'user_id'     => $user_id,
        'status'      => $status,
        'id'          => $task_id
    ]);
}

header("Location: index.php?msg=success_edit");
?>
