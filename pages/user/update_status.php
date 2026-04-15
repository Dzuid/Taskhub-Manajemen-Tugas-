<?php
session_start();
require_once '../../config/config.php';

// Hanya User yang boleh mengakses halaman ini
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'User') {
    header("Location: ../../index.php");
    exit;
}

// Ambil data dari form
// Jika $_POST kosong padahal form dikirim, berarti ukuran file melebihi post_max_size di php.ini
if (empty($_POST) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: index.php?msg=file_too_large");
    exit;
}

$task_id    = $_POST['task_id'];
$new_status = $_POST['status'];
$user_note  = isset($_POST['user_note']) ? trim($_POST['user_note']) : null;

// Cek error upload khusus
if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_INI_SIZE) {
    header("Location: index.php?msg=file_too_large");
    exit;
}

// Validasi untuk User: cek status lama dan tanggal sebelum diproses
if ($_SESSION['role'] === 'User') {

    // Ambil data tugas dari database untuk dicek
    $stmtCek = $pdo->prepare("SELECT status, due_date FROM tasks WHERE id = :id");
    $stmtCek->execute(['id' => $task_id]);
    $cekTask   = $stmtCek->fetch(PDO::FETCH_ASSOC);
    $old_status = $cekTask['status'];

    // Tolak jika tugas sudah melewati tenggat waktu
    if ($old_status !== 'Done' && strtotime(date('Y-m-d')) > strtotime($cekTask['due_date'])) {
        header("Location: index.php?msg=overdue");
        exit;
    }

    // Tolak jika tugas sudah berstatus Done
    if ($old_status === 'Done') {
        header("Location: index.php?msg=access_denied");
        exit;
    }

    // Dari In Progress hanya boleh lanjut ke Done
    if ($old_status === 'In Progress' && $new_status !== 'Done') {
        header("Location: index.php?msg=access_denied");
        exit;
    }

    // Dari Open hanya boleh lanjut ke In Progress
    if ($old_status === 'Open' && $new_status !== 'In Progress') {
        header("Location: index.php?msg=access_denied");
        exit;
    }
}

// Proses upload file jika ada
$fileName = null;

if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {

    // Daftar ekstensi file yang diizinkan
    $allowed_extensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];

    $tmp_name      = $_FILES['attachment']['tmp_name'];
    $originalName  = basename($_FILES['attachment']['name']);
    $file_extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // Tolak jika ekstensi tidak diizinkan
    if (!in_array($file_extension, $allowed_extensions)) {
        header("Location: index.php?msg=invalid_file");
        exit;
    }

    // Beri nama unik agar tidak bentrok dengan file lain
    $fileName    = time() . '_' . preg_replace('/\s+/', '_', $originalName);
    $upload_dir  = '../../uploads/';
    $upload_path = $upload_dir . $fileName;

    // Pastikan folder tujuan ada dan bisa ditulis (writable)
    if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
        die("Fatal Error: Folder 'uploads/' tidak ditemukan atau tidak memiliki izin tulis (Permission Denied). Silakan buat folder 'uploads/' di root project.");
    }

    // Pindahkan file dari temp ke folder uploads
    if (!move_uploaded_file($tmp_name, $upload_path)) {
        die("Fatal Error: Gagal memindahkan file ke folder tujuan. Cek konfigurasi server atau izin folder.");
    }
}

// Simpan perubahan status, file (jika ada), catatan user, dan waktu update
if ($fileName) {
    $stmt = $pdo->prepare("UPDATE tasks SET status = :status, file_name = :file_name, user_note = :note, updated_at = NOW() WHERE id = :id");
    $stmt->execute(['status' => $new_status, 'file_name' => $fileName, 'note' => $user_note, 'id' => $task_id]);
} else {
    $stmt = $pdo->prepare("UPDATE tasks SET status = :status, user_note = :note, updated_at = NOW() WHERE id = :id");
    $stmt->execute(['status' => $new_status, 'note' => $user_note, 'id' => $task_id]);
}

// Kembali ke dasbor karyawan setelah selesai
header("Location: index.php?msg=success_update");
?>
