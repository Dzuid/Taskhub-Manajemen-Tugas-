<?php
session_start();

// Kalau sudah login, langsung arahkan ke dasbor
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Muat tampilan header
require_once '../../components/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h1>TaskHub</h1>
        <p>Aplikasi Manajemen Tugas</p>
        
        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'error'): ?>
                <div class="alert alert-error">Username atau Password salah!</div>
            <?php elseif ($_GET['msg'] === 'logout'): ?>
                <div class="alert alert-success">Anda berhasil logout.</div>
            <?php elseif ($_GET['msg'] === 'registered'): ?>
                <div class="alert alert-success">Registrasi berhasil! Silakan Login.</div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Form login, dikirim ke proses_login.php -->
        <form action="proses_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required autocomplete="off" autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Login ke Sistem</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
            Belum punya akun? <a href="register.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Daftar di sini</a>
        </div>
    </div>
</div>

<?php require_once '../../components/footer.php'; ?>
