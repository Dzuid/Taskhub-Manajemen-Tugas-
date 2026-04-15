<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'User') {
    header("Location: ../../index.php");
    exit;
}
require_once '../../config/config.php';
require_once '../../components/header.php';

$user_id = $_SESSION['user_id'];

// Hitung Statistik Prestasi Kerjanya
$statTotal = $pdo->prepare("SELECT COUNT(id) FROM tasks WHERE user_id = :id");
$statTotal->execute(['id' => $user_id]);
$myTotal = $statTotal->fetchColumn();

$statOpen = $pdo->prepare("SELECT COUNT(id) FROM tasks WHERE user_id = :id AND status = 'Open'");
$statOpen->execute(['id' => $user_id]);
$myOpen = $statOpen->fetchColumn();

$statProg = $pdo->prepare("SELECT COUNT(id) FROM tasks WHERE user_id = :id AND status = 'In Progress'");
$statProg->execute(['id' => $user_id]);
$myProg = $statProg->fetchColumn();

$statDone = $pdo->prepare("SELECT COUNT(id) FROM tasks WHERE user_id = :id AND status = 'Done'");
$statDone->execute(['id' => $user_id]);
$myDone = $statDone->fetchColumn();

// Ambil datanya sekaligus dan pecah menjadi 3 kelompok array untuk Kanban Board
$stmtTasks = $pdo->prepare("SELECT * FROM tasks WHERE user_id = :user_id ORDER BY due_date ASC");
$stmtTasks->execute(['user_id' => $user_id]);
$all_tasks = $stmtTasks->fetchAll(PDO::FETCH_ASSOC);

$tasks_open = [];
$tasks_progress = [];
$tasks_done = [];

foreach($all_tasks as $t) {
    if ($t['status'] === 'Open') $tasks_open[] = $t;
    else if ($t['status'] === 'In Progress') $tasks_progress[] = $t;
    else if ($t['status'] === 'Done') $tasks_done[] = $t;
}
?>

<div class="dashboard-header">
    <h2>Papan Kerja Karyawan: <?= htmlspecialchars($_SESSION['username']) ?></h2>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'success_update'): ?>
    <div class="alert alert-success">Status tugas berhasil diperbarui.</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'invalid_file'): ?>
    <div class="alert alert-error">Gagal Upload! Format file harus PDF, Word, atau Gambar.</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'access_denied'): ?>
    <div class="alert alert-error">Akses Ditolak: Anda tidak dapat mengubah status tugas ke tahap sebelumnya.</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'overdue'): ?>
    <div class="alert alert-error">Gagal! Batas waktu tugas sudah berakhir.</div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'file_too_large'): ?>
    <div class="alert alert-error">File Terlalu Besar! Maksimal ukuran file adalah 2MB. Silakan kompres gambar atau hubungi Admin.</div>
<?php endif; ?>

<!-- KOTAK WIDGET STATISTIK PRIBADI USER -->
<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card">
        <span class="stat-title">Jumlah Tugas Milikmu</span>
        <span class="stat-value"><?= $myTotal ?></span>
    </div>
    <div class="stat-card" style="border-left: 4px solid #FBBF24;">
        <span class="stat-title">Masih Terbuka (Open)</span>
        <span class="stat-value" style="color: #92400E;"><?= $myOpen ?></span>
    </div>
    <div class="stat-card" style="border-left: 4px solid #3B82F6;">
        <span class="stat-title">Tugas Sedang Dikerjakan</span>
        <span class="stat-value" style="color: #1E40AF;"><?= $myProg ?></span>
    </div>
    <div class="stat-card" style="border-left: 4px solid #10B981;">
        <span class="stat-title">Telah Lunas (Done)</span>
        <span class="stat-value" style="color: #065F46;"><?= $myDone ?></span>
    </div>
</div>

<!-- KANBAN BOARD -->
<div class="kanban-board">

    <!-- 1. KOLOM OPEN -->
    <div class="kanban-col">
        <div class="kanban-col-header">
            <span>OPEN (Baru)</span>
            <span class="badge" style="background:#E2E8F0; color:#475569;"><?= count($tasks_open) ?></span>
        </div>
        
        <?php if (count($tasks_open) === 0): ?>
            <div style="font-size:0.85rem; color:#94A3B8; text-align:center; padding:1rem;">Kosong</div>
        <?php endif; ?>

        <?php foreach($tasks_open as $t): ?>
            <?php $is_late = (strtotime(date('Y-m-d')) > strtotime($t['due_date'])); ?>
            <div class="kanban-card status-Open">
                <div class="kanban-card-title"><?= htmlspecialchars($t['title']) ?></div>
                <div class="kanban-card-desc"><?= htmlspecialchars($t['description']) ?></div>
                <div class="kanban-card-meta">
                    <span style="color:<?= $is_late ? '#DC2626' : '#64748B' ?>; font-weight:<?= $is_late ? '700' : '500' ?>;">
                        Tenggat: <?= date('d M Y', strtotime($t['due_date'])) ?>
                        <?= $is_late ? ' (TERLAMBAT)' : '' ?>
                    </span>
                </div>
                
                <?php if ($is_late): ?>
                    <div style="text-align:center; color:#DC2626; font-weight:bold; border: 1px solid #DC2626; padding: 0.5rem; border-radius: 4px; font-size:0.85rem; background:#FEF2F2; font-family: sans-serif;">OVERDUE (Waktu Habis)</div>
                <?php else: ?>
                    <!-- ONE-CLICK ACTION: Pindah ke In Progress -->
                    <form action="update_status.php" method="POST">
                        <input type="hidden" name="task_id" value="<?= $t['id'] ?>">
                        <input type="hidden" name="status" value="In Progress">
                        <!-- Kotak catatan opsional ke Admin -->
                        <textarea name="user_note" class="form-control" rows="2" style="font-size:0.8rem; margin-bottom:0.4rem; resize:none;" placeholder="Catatan ke Admin (opsional)..."></textarea>
                        <button type="submit" class="btn btn-primary btn-small" style="width:100%;">Mulai Kerjakan</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- 2. KOLOM IN PROGRESS -->
    <div class="kanban-col">
        <div class="kanban-col-header">
            <span>IN PROGRESS</span>
            <span class="badge" style="background:#DBEAFE; color:#1E40AF;"><?= count($tasks_progress) ?></span>
        </div>
        
        <?php if (count($tasks_progress) === 0): ?>
            <div style="font-size:0.85rem; color:#94A3B8; text-align:center; padding:1rem;">Kosong</div>
        <?php endif; ?>

        <?php foreach($tasks_progress as $t): ?>
            <?php $is_late = (strtotime(date('Y-m-d')) > strtotime($t['due_date'])); ?>
            <div class="kanban-card status-In_Progress">
                <div class="kanban-card-title"><?= htmlspecialchars($t['title']) ?></div>
                <div class="kanban-card-desc"><?= htmlspecialchars($t['description']) ?></div>
                <div class="kanban-card-meta">
                    <span style="color:<?= $is_late ? '#DC2626' : '#64748B' ?>; font-weight:<?= $is_late ? '700' : '500' ?>;">
                        Tenggat: <?= date('d M Y', strtotime($t['due_date'])) ?>
                        <?= $is_late ? ' (TERLAMBAT)' : '' ?>
                    </span>
                </div>
                
                <?php if ($is_late): ?>
                    <div style="text-align:center; color:#DC2626; font-weight:bold; border: 1px solid #DC2626; padding: 0.5rem; border-radius: 4px; font-size:0.85rem; background:#FEF2F2; font-family: sans-serif; margin-top:0.5rem;">OVERDUE (Waktu Habis)</div>
                <?php else: ?>
                    <!-- ACTION: Upload File & Pindah ke Done -->
                    <form action="./update_status.php" method="POST" enctype="multipart/form-data" class="kanban-action-form">
                        <input type="hidden" name="task_id" value="<?= $t['id'] ?>">
                        <input type="hidden" name="status" value="Done">
                        
                        <label style="font-size: 0.75rem; font-weight:600; color:var(--text-muted); margin-bottom:-0.2rem;">Upload File Pekerjaan:</label>
                        <input type="file" name="attachment" class="form-control" style="padding:0.4rem; font-size:0.8rem;" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <!-- Kotak catatan opsional ke Admin -->
                        <textarea name="user_note" class="form-control" rows="2" style="font-size:0.8rem; margin-top:0.4rem; margin-bottom:0.4rem; resize:none;" placeholder="Catatan ke Admin (opsional)..."><?= htmlspecialchars($t['user_note'] ?? '') ?></textarea>
                        <!-- Tombol satu arah menuju DONE -->
                        <button type="submit" class="btn btn-primary btn-small" style="background:#10B981; margin-top:0.3rem;">Selesaikan Tugas</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- 3. KOLOM DONE -->
    <div class="kanban-col">
        <div class="kanban-col-header">
            <span>DONE (Selesai)</span>
            <span class="badge" style="background:#D1FAE5; color:#065F46;"><?= count($tasks_done) ?></span>
        </div>
        
        <?php if (count($tasks_done) === 0): ?>
            <div style="font-size:0.85rem; color:#94A3B8; text-align:center; padding:1rem;">Kosong</div>
        <?php endif; ?>

        <?php foreach($tasks_done as $t): ?>
            <div class="kanban-card status-Done" style="opacity: 0.85;">
                <div class="kanban-card-title" style="text-decoration: line-through;"><?= htmlspecialchars($t['title']) ?></div>
                <div class="kanban-card-desc"><?= htmlspecialchars($t['description']) ?></div>
                <div class="kanban-card-meta">
                    <span style="color:#64748B;">Selesai Dikerjakan</span>
                </div>
                
                <?php if ($t['file_name']): ?>
                    <a href="<?= BASE_URL ?>uploads/<?= htmlspecialchars($t['file_name']) ?>" target="_blank" style="display:block; text-align:center; color:#10B981; font-weight: 600; font-size: 0.85rem; border:1px solid #10B981; border-radius:4px; padding:0.4rem; text-decoration:none;">Lihat Hasil Laporan</a>
                <?php else: ?>
                    <div style="text-align:center; font-size: 0.8rem; color: #9ca3af; font-weight:500;">Selesai Tanpa File</div>
                <?php endif; ?>
                
                <!-- Tampilkan catatan karyawan jika ada -->
                <?php if (!empty($t['user_note'])): ?>
                    <div style="margin-top:0.5rem; background:#F0FDF4; border:1px solid #BBF7D0; border-radius:4px; padding:0.4rem 0.6rem; font-size:0.8rem; color:#15803D;">
                        <strong>Catatan:</strong> <?= htmlspecialchars($t['user_note']) ?>
                    </div>
                <?php endif; ?>

                <!-- Tampilkan waktu terakhir diperbarui -->
                <?php if (!empty($t['updated_at'])): ?>
                    <div style="margin-top:0.4rem; font-size:0.75rem; color:#94A3B8; text-align:right;">
                        Diperbarui: <?= date('d M Y, H:i', strtotime($t['updated_at'])) ?>
                    </div>
                <?php endif; ?>
                
                <!-- TIDAK ADA TOMBOL UPDATE STATUS! Status telah terkunci selamanya -->
            </div>
        <?php endforeach; ?>
    </div>

</div>

<?php require_once '../../components/footer.php'; ?>
