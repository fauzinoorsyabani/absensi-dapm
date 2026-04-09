<?php
session_start();
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/auth.php';
checkLogin();

$db = getDB();
$msg = '';
$msgType = 'success';
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['password_lama'] ?? '';
    $new = $_POST['password_baru'] ?? '';
    $conf = $_POST['password_konfirmasi'] ?? '';

    $stmt = $db->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user['user_id']);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if (!password_verify($old, $u['password'])) {
        $msg = 'Password lama tidak sesuai!'; $msgType = 'danger';
    } elseif (strlen($new) < 6) {
        $msg = 'Password baru minimal 6 karakter!'; $msgType = 'danger';
    } elseif ($new !== $conf) {
        $msg = 'Konfirmasi password tidak cocok!'; $msgType = 'danger';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $upd = $db->prepare("UPDATE users SET password=? WHERE id=?");
        $upd->bind_param("si", $hash, $user['user_id']);
        if ($upd->execute()) { $msg = 'Password berhasil diperbarui!'; }
        else { $msg = 'Gagal memperbarui password!'; $msgType = 'danger'; }
    }
}

$pageTitle = 'Ganti Password';
include 'layout_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-key me-2 text-primary"></i>Ganti Password</h6>
            </div>
            <div class="card-body">
                <?php if ($msg): ?>
                <div class="alert alert-<?= $msgType ?> alert-dismissible fade show py-2">
                    <?= e($msg) ?>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>

                <div class="mb-3 p-3 bg-light rounded">
                    <div class="text-muted small">Username</div>
                    <div class="fw-semibold"><?= e($user['username']) ?></div>
                    <div class="text-muted small mt-1">Nama</div>
                    <div class="fw-semibold"><?= e($user['nama']) ?></div>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="password_lama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" minlength="6" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_konfirmasi" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'layout_footer.php'; $db->close(); ?>
