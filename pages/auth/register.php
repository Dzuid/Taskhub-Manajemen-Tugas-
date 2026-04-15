<?php
session_start();

// Kalau sudah login, tidak perlu di sini
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once '../../components/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <h1>TaskHub</h1>
        <p>Daftar Akun Pengguna Baru</p>
        
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'exists'): ?>
            <div class="alert alert-error">Username tersebut sudah terdaftar!</div>
        <?php endif; ?>

        <!-- Form registrasi, dikirim ke proses_register.php -->
        <form action="proses_register.php" method="POST">
            <div class="form-group">
                <label for="username">Username Baru</label>
                <input type="text" id="username" name="username" class="form-control" required autocomplete="off" autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="role">Pilih Peran</label>
                <!-- Pilihan role menentukan akses pengguna setelah login -->
                <select name="role" id="role" class="form-control" required style="cursor: pointer;">
                    <option value="" disabled selected>-- Pilih Peran Anda --</option>
                    <option value="Admin">Administrator</option>
                    <option value="User">User</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Daftar</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
            Sudah punya akun? <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">Masuk di sini</a>
        </div>
    </div>
</div>

<?php require_once '../../components/footer.php'; ?>
