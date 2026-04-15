<?php
session_start();

// Cek role — hanya Admin yang boleh masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

require_once '../../config/config.php';

// Validasi: pastikan ada ?id= di URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$task_id = $_GET['id'];

// Ambil data tugas berdasarkan ID untuk pre-fill form
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
$stmt->execute(['id' => $task_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

// Kalau ID tidak ditemukan di DB, balik ke daftar
if (!$task) {
    header("Location: index.php");
    exit;
}

// Ambil daftar karyawan untuk dropdown "Tugaskan Ke"
$stmtUsers = $pdo->query("SELECT id, username FROM users WHERE role = 'User'");
$users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

require_once '../../components/header.php';
?>

<div class="container" style="max-width: 600px; margin: 2rem auto;">
    <div class="card" style="box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border-top: 5px solid var(--primary);">
        <h3 style="color:var(--primary); margin-bottom:0.5rem; text-align: center; font-size: 1.5rem;">Edit Tugas</h3>
        <p style="color:var(--text-muted); font-size:0.9rem; margin-bottom:2rem; text-align: center;">Perbarui detail data tugas.</p>
        
        <!-- enctype multipart diperlukan karena form ini bisa upload file -->
        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <!-- ID tugas disimpan di hidden input agar ikut terkirim ke proses_edit.php -->
            <input type="hidden" name="task_id" value="<?= htmlspecialchars($task['id']) ?>">
            
            <div class="form-group">
                <label style="font-weight: 600;">Judul Tugas</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($task['title']) ?>" required autocomplete="off">
            </div>
            
            <div class="form-group">
                <label style="font-weight: 600;">Deskripsi Tugas</label>
                <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($task['description']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label style="font-weight: 600;">Tenggat Waktu</label>
                <input type="date" name="due_date" class="form-control" value="<?= htmlspecialchars($task['due_date']) ?>" required>
            </div>
            
            <div class="form-group">
                <label style="font-weight: 600;">Tugaskan Ke</label>
                <!-- Loop semua karyawan, pilih yang sesuai dengan data lama -->
                <select name="assigned_to" class="form-control" required style="cursor: pointer; background-color: #F8FAFC;">
                    <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= $u['id'] == $task['user_id'] ? 'selected' : '' ?>><?= htmlspecialchars($u['username']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label style="font-weight: 600;">Status</label>
                <!-- Admin bisa mengubah status secara manual dari sini -->
                <select name="status" class="form-control" required style="cursor: pointer; background-color: #F8FAFC;">
                    <option value="Open" <?= $task['status'] == 'Open' ? 'selected' : '' ?>>Open</option>
                    <option value="In Progress" <?= $task['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="Done" <?= $task['status'] == 'Done' ? 'selected' : '' ?>>Done</option>
                </select>
            </div>

            <div class="form-group">
                <label style="font-weight: 600;">File Laporan Karyawan</label>
                <?php if ($task['file_name']): ?>
                    <div style="margin-bottom: 0.75rem; padding: 0.6rem 0.9rem; background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 0.5rem; font-size: 0.875rem;">
                        <span style="color: #15803D; font-weight: 500;">File saat ini:</span>
                        <a href="../../uploads/<?= htmlspecialchars($task['file_name']) ?>" target="_blank" style="color: var(--primary); font-weight: 600; margin-left: 0.4rem; text-decoration: none;">Buka File</a>
                        <span style="color: var(--text-muted); font-size: 0.8rem; margin-left: 0.5rem;">(Upload file baru di bawah untuk mengganti)</span>
                    </div>
                <?php else: ?>
                    <div style="margin-bottom: 0.75rem; padding: 0.5rem 0.9rem; background: #FEF3C7; border: 1px solid #FDE68A; border-radius: 0.5rem; font-size: 0.85rem; color: #92400E;">
                        Belum ada file yang dilampirkan.
                    </div>
                <?php endif; ?>
                <!-- Dikosongkan = file lama tetap, diisi = file lama digantikan -->
                <input type="file" name="attachment" class="form-control" style="padding: 0.4rem; font-size: 0.875rem;" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                <small style="color: var(--text-muted); font-size: 0.8rem; margin-top: 0.3rem; display: block;">Format: PDF, Word, Excel, JPG, PNG. Kosongkan jika tidak ingin mengganti.</small>
            </div>
            
            <div style="display:flex; flex-direction:column; gap:0.75rem; margin-top:2.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.9rem; font-size: 1rem;">Simpan Perubahan</button>
                <a href="index.php" class="btn" style="background:#F1F5F9; color:#475569; border: 1px solid #CBD5E1; text-align:center; padding: 0.9rem;">Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../components/footer.php'; ?>
