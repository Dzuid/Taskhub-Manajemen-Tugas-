<?php
session_start();

// Cek role — halaman ini khusus Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../../index.php");
    exit;
}

require_once '../../config/config.php';
require_once '../../components/header.php';

// Ambil angka statistik untuk widget atas
$statUsers    = $pdo->query("SELECT COUNT(id) FROM users")->fetchColumn();
$statAdmins   = $pdo->query("SELECT COUNT(id) FROM users WHERE role = 'Admin'")->fetchColumn();
$statTasks    = $pdo->query("SELECT COUNT(id) FROM tasks")->fetchColumn();
$statOpen     = $pdo->query("SELECT COUNT(id) FROM tasks WHERE status = 'Open'")->fetchColumn();
$statProgress = $pdo->query("SELECT COUNT(id) FROM tasks WHERE status = 'In Progress'")->fetchColumn();
$statDone     = $pdo->query("SELECT COUNT(id) FROM tasks WHERE status = 'Done'")->fetchColumn();
$statOverdue  = $pdo->query("SELECT COUNT(id) FROM tasks WHERE status != 'Done' AND due_date < CURDATE()")->fetchColumn(); // Menghitung total tugas yang sudah melewati tenggat waktu

// Ambil daftar karyawan untuk dropdown form tambah tugas
$stmtUsers = $pdo->query("SELECT id, username FROM users WHERE role = 'User'");
$users = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);

// Baca filter dari URL, kosong berarti tampilkan semua
$filter_status = isset($_GET['filter']) ? $_GET['filter'] : '';

if ($filter_status === 'Open' || $filter_status === 'In Progress' || $filter_status === 'Done') {
    $stmtTasks = $pdo->prepare("SELECT tasks.*, users.username as assigned_to_name FROM tasks JOIN users ON tasks.user_id = users.id WHERE tasks.status = :status ORDER BY tasks.created_at DESC");
    $stmtTasks->execute(['status' => $filter_status]);
} elseif ($filter_status === 'Overdue') {
    // Overdue: belum selesai tapi sudah melewati due_date
    $stmtTasks = $pdo->query("SELECT tasks.*, users.username as assigned_to_name FROM tasks JOIN users ON tasks.user_id = users.id WHERE tasks.status != 'Done' AND tasks.due_date < CURDATE() ORDER BY tasks.due_date ASC");
} else {
    $stmtTasks = $pdo->query("SELECT tasks.*, users.username as assigned_to_name FROM tasks JOIN users ON tasks.user_id = users.id ORDER BY tasks.created_at DESC");
}
$tasks = $stmtTasks->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-header">
    <h2>Selamat Bekerja Admin, <?= htmlspecialchars($_SESSION['username']) ?>!</h2>
</div>

<?php if (isset($_GET['msg'])): ?>
    <?php if ($_GET['msg'] === 'success_add'): ?>
        <div class="alert alert-success">Tugas baru berhasil ditambahkan!</div>
    <?php elseif ($_GET['msg'] === 'success_delete'): ?>
        <div class="alert alert-success">Tugas berhasil dihapus!</div>
    <?php elseif ($_GET['msg'] === 'success_update'): ?>
        <div class="alert alert-success">Status tugas berhasil diperbarui!</div>
    <?php elseif ($_GET['msg'] === 'success_edit'): ?>
        <div class="alert alert-success">Perubahan tugas berhasil disimpan!</div>
    <?php elseif ($_GET['msg'] === 'invalid_file'): ?>
        <div class="alert alert-error">Gagal Upload! Format file tidak didukung.</div>
    <?php endif; ?>
<?php endif; ?>

<!-- Widget statistik -->
<div class="stats-grid">
    <div class="stat-card">
        <span class="stat-title">Total Keseluruhan User</span>
        <span class="stat-value"><?= $statUsers ?> <sup style="font-size:0.9rem; font-weight:400; color:var(--text-muted);">(Ada <?= $statAdmins ?> Admin)</sup></span>
    </div>
    <div class="stat-card">
        <span class="stat-title">Tugas Telah Dibuat</span>
        <span class="stat-value"><?= $statTasks ?></span>
    </div>
    <div class="stat-card" style="border-left: 4px solid #FBBF24;">
        <span class="stat-title">Open</span>
        <span class="stat-value" style="color: #92400E;"><?= $statOpen ?></span>
    </div>
    <div class="stat-card" style="border-left: 4px solid #3B82F6;">
        <span class="stat-title">In Progress</span>
        <span class="stat-value" style="color: #1E40AF;"><?= $statProgress ?></span>
    </div>
    <div class="stat-card" style="border-left: 4px solid #10B981;">
        <span class="stat-title">Done</span>
        <span class="stat-value" style="color: #065F46;"><?= $statDone ?></span>
    </div>
    <div class="stat-card" style="border-left: 4px solid #EF4444;">
        <span class="stat-title">Overdue (Terlambat)</span>
        <span class="stat-value" style="color: #B91C1C;"><?= $statOverdue ?></span>
    </div>
</div>

<!-- Form tambah tugas baru -->
<div class="card">
    <h3>Tambah Tugas Baru</h3>
    <form action="tambah_tugas.php" method="POST" style="margin-top: 1rem;">
        
        <div style="display: flex; gap: 1rem; width: 100%;">
            <div class="form-group" style="flex: 2;">
                <label>Judul Tugas</label>
                <input type="text" name="title" class="form-control" required autocomplete="off">
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label>Tenggat Waktu Akhir (Due Date)</label>
                <input type="date" name="due_date" class="form-control" required>
            </div>
        </div>
        
        <div class="form-group">
            <label>Deskripsi Tugas</label>
            <textarea name="description" class="form-control" rows="3" required></textarea>
        </div>
        
        <div class="form-group">
            <label>Tugaskan Kepada</label>
            <select name="assigned_to" class="form-control" required>
                <option value="" disabled selected>-- Pilih Karyawan --</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['username']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Tugas</button>
    </form>
</div>

<!-- Tabel daftar tugas dengan filter status -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h3>Daftar Tugas</h3>
        
        <div style="display:flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="index.php" class="btn btn-small" style="background:#F3F4F6; color:#000; border:1px solid #ddd;">Semua</a>
            <a href="index.php?filter=Open" class="badge status-Open" style="text-decoration:none; display:flex; align-items:center;">OPEN</a>
            <a href="index.php?filter=In Progress" class="badge status-In_Progress" style="text-decoration:none; display:flex; align-items:center;">IN PROGRESS</a>
            <a href="index.php?filter=Done" class="badge status-Done" style="text-decoration:none; display:flex; align-items:center;">DONE</a>
            <a href="index.php?filter=Overdue" class="badge" style="text-decoration:none; display:flex; align-items:center; background:#DC2626; color:white;">OVERDUE</a>
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Detail Pekerjaan</th>
                    <th>Ditugaskan Kepada</th>
                    <th>Tenggat Waktu</th>
                    <th>Status</th>
                    <th>Lampiran</th>
                    <th>Catatan Karyawan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($tasks) === 0): ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding: 2rem;">Tugas untuk kelompok ini kosong.</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($tasks as $t): ?>
                    <tr>
                        <td style="width: 30%;">
                            <strong><?= htmlspecialchars($t['title']) ?></strong>
                            <div style="font-size:0.85rem; color:var(--text-muted); margin-top:0.3rem;">
                                <?= htmlspecialchars($t['description']) ?>
                            </div>
                        </td>
                        
                        <td><?= htmlspecialchars($t['assigned_to_name']) ?></td>
                        
                        <td><strong style="color:var(--primary); font-size: 0.9rem;"><?= date('d M Y', strtotime($t['due_date'])) ?></strong></td>
                        
                        <?php $is_late = ($t['status'] !== 'Done' && strtotime(date('Y-m-d')) > strtotime($t['due_date'])); ?>
                        <td>
                            <?php if ($is_late): ?>
                                <span class="badge" style="background:#DC2626; color:white; font-weight:bold; font-size:0.75rem;">OVERDUE</span>
                            <?php else: ?>
                                <!-- str_replace untuk ubah spasi jadi underscore agar cocok dengan nama class CSS -->
                                <span class="badge status-<?= str_replace(' ', '_', $t['status']) ?>">
                                    <?= strtoupper($t['status']) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <?php if ($t['file_name']): ?>
                                <a href="<?= BASE_URL ?>uploads/<?= htmlspecialchars($t['file_name']) ?>" target="_blank" style="color:var(--primary); font-weight:500; font-size:0.9rem;">Buka Laporan</a>
                                <?php if (!empty($t['updated_at'])): ?>
                                    <div style="font-size:0.72rem; color:#94A3B8; margin-top:0.3rem;">
                                        <?= date('d M Y, H:i', strtotime($t['updated_at'])) ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="font-size:0.8rem; color:#9ca3af;">Belum Ada</span>
                            <?php endif; ?>
                        </td>

                        <td style="max-width:160px;">
                            <?php if (!empty($t['user_note'])): ?>
                                <div style="background:#F0FDF4; border-left:3px solid #22C55E; border-radius:4px; padding:0.4rem 0.6rem; font-size:0.82rem; color:#15803D; line-height:1.4;">
                                    <?= htmlspecialchars($t['user_note']) ?>
                                </div>
                            <?php else: ?>
                                <span style="font-size:0.8rem; color:#CBD5E1;">-</span>
                            <?php endif; ?>
                        </td>
                        
                        <td style="white-space: nowrap;">
                            <a href="edit_tugas.php?id=<?= $t['id'] ?>" class="btn btn-primary btn-small" style="background:#3B82F6; padding: 0.4rem 0.6rem; margin-right: 0.2rem;">Edit</a>
                            <a href="hapus_tugas.php?id=<?= $t['id'] ?>" class="btn btn-danger btn-small" onclick="return confirm('Hapus tugas ini beserta file pelengkapnya?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../components/footer.php'; ?>
