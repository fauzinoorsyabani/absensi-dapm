<?php
/**
 * Halaman Login Utama
 * Menangani proses otentikasi pengguna masuk ke sistem.
 */

session_start();
define('BASE_URL', ''); // Mendefinisikan root URL proyek

// Memuat file konfigurasi yang diperlukan
require_once 'config/database.php';
require_once 'config/auth.php';

/**
 * Proteksi Halaman:
 * Jika pengguna sudah login, langsung diarahkan ke Dashboard 
 * agar tidak bisa mengakses halaman login lagi.
 */
if (isLoggedIn()) {
    header('Location: pages/dashboard.php');
    exit;
}

$error = ''; // Variabel untuk menyimpan pesan kesalahan login

/**
 * Menangani pengiriman form (POST Request)
 * Proses ini melakukan validasi input dan verifikasi ke database.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mengambil data dari form dan membersihkan spasi di awal/akhir
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $db = getDB();
        
        // Menggunakan Prepared Statement untuk mencegah SQL Injection
        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        /**
         * Verifikasi Password:
         * Mengecek apakah user ditemukan dan password cocok dengan hash di database.
         */
        if ($user && password_verify($password, $user['password'])) {
            // Menyimpan data user ke dalam Sesi PHP untuk digunakan di seluruh aplikasi
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect ke dashboard setelah login berhasil
            header('Location: pages/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
        $db->close();
    } else {
        $error = 'Username dan password wajib diisi!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Absensi UPK DAPM Gunungtanjung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a5276;
            --accent: #2e86c1;
        }
        body {
            background: linear-gradient(135deg, #1a5276 0%, #2e86c1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            background: linear-gradient(135deg, #1a5276, #2e86c1);
            color: white;
            padding: 3.5rem 2rem;
            text-align: center;
        }
        .login-header img { width: 70px; margin-bottom: .5rem; }
        .login-body { padding: 3.5rem 2rem; }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 .2rem rgba(46,134,193,.25); }
        .btn-login { background: var(--primary); color: #fff; border: none; padding: .75rem; font-weight: 600; border-radius: 8px; }
        .btn-login:hover { background: var(--accent); color: #fff; }
        .input-group-text { background: #f0f4f8; border-right: 0; }
        .form-control { border-left: 0; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <div style="font-size:3rem;"><i class="fas fa-building"></i></div>
        <h5 class="mb-0 mt-2">UPK DAPM Gunungtanjung</h5>
        <small>Sistem Informasi Absensi Karyawan</small>
    </div>
    <div class="login-body">
        <h6 class="text-muted mb-4 text-center">Masuk ke Akun Anda</h6>

        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
            <i class="fas fa-exclamation-circle me-1"></i><?= e($error) ?>
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                           value="<?= e($_POST['username'] ?? '') ?>" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePass()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-login w-100">
                <i class="fas fa-sign-in-alt me-1"></i> Masuk
            </button>
        </form>
        <hr>
        <p class="text-center text-muted small mb-0">
            <i class="fas fa-info-circle"></i> Default: <code>admin</code> / <code>password</code>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const p = document.getElementById('password');
    const i = document.getElementById('eyeIcon');
    if (p.type === 'password') { p.type = 'text'; i.className = 'fas fa-eye-slash'; }
    else { p.type = 'password'; i.className = 'fas fa-eye'; }
}
</script>
</body>
</html>
