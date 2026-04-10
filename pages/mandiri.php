<?php
session_start();
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/auth.php';
checkLogin();

// Admin diarahkan ke dashboard biasa
if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$db = getDB();
$karyawan_id = $_SESSION['karyawan_id'];
$tanggal_hari_ini = date('Y-m-d');
$jam_sekarang = date('H:i');

$msg = '';
$msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? 'hadir';
    $keterangan = trim($_POST['keterangan'] ?? '');
    
    $jam_masuk = ($status === 'hadir') ? date('H:i') : null;

    // Cek apakah sudah absen
    $check = $db->prepare("SELECT id FROM absensi WHERE karyawan_id=? AND tanggal=?");
    $check->bind_param("is", $karyawan_id, $tanggal_hari_ini);
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();

    if ($existing) {
        $msg = 'Anda sudah melakukan absensi hari ini.';
        $msgType = 'warning';
    } else {
        $stmt = $db->prepare("INSERT INTO absensi (karyawan_id, tanggal, status, jam_masuk, keterangan) VALUES (?,?,?,?,?)");
        $stmt->bind_param("issss", $karyawan_id, $tanggal_hari_ini, $status, $jam_masuk, $keterangan);
        if ($stmt->execute()) {
            $msg = 'Absen berhasil dicatat pada jam ' . $jam_sekarang;
        } else {
            $msg = 'Terjadi kesalahan sistem saat menyimpan absen.';
            $msgType = 'danger';
        }
    }
}

// Mengambil status absen hari ini untuk ditampilkan
$view = $db->prepare("SELECT * FROM absensi WHERE karyawan_id=? AND tanggal=?");
$view->bind_param("is", $karyawan_id, $tanggal_hari_ini);
$view->execute();
$absenHariIni = $view->get_result()->fetch_assoc();

$pageTitle = 'Absensi Mandiri';
include 'layout_header.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?> alert-dismissible fade show">
    <i class="fas fa-info-circle me-1"></i><?= e($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card stat-card mb-4 text-center text-white" style="background: var(--primary);">
            <div class="card-body">
                <h5 class="fw-semibold mb-1"><?= date('l, d F Y') ?></h5>
                <h1 class="display-4 fw-bold mb-0" id="liveClock"><?= date('H:i:s') ?></h1>
                <p class="mb-0 mt-2 opacity-75">Halo, <?= e($_SESSION['nama']) ?></p>
            </div>
        </div>

        <div class="card">
            <div class="card-header pb-0 border-0 bg-white text-center mt-2">
                <h6 class="fw-bold">Status Kehadiran Hari Ini</h6>
            </div>
            <div class="card-body text-center">
                <?php if ($absenHariIni): ?>
                    <div class="mb-4">
                        <?php
                            $s = $absenHariIni['status'];
                            $badge = 'secondary';
                            if($s=='hadir') $badge='success';
                            elseif($s=='izin') $badge='warning';
                            elseif($s=='sakit') $badge='info';
                            elseif($s=='alpha') $badge='danger';
                        ?>
                        <div style="font-size: 3rem;" class="text-<?= $badge ?> mb-2">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4 class="text-<?= $badge ?> text-uppercase fw-bold"><?= $s ?></h4>
                        <?php if($s == 'hadir'): ?>
                            <p class="text-muted">Jam Masuk: <?= substr($absenHariIni['jam_masuk'], 0, 5) ?></p>
                        <?php else: ?>
                            <p class="text-muted">Keterangan: <?= e($absenHariIni['keterangan']) ?: '-' ?></p>
                        <?php endif; ?>
                        
                        <div class="alert alert-light mt-3 py-2 border">
                            <small class="text-muted">Anda telah melakukan absensi hari ini.</small>
                        </div>
                    </div>
                <?php else: ?>
                    <form method="POST" id="formAbsen">
                        <input type="hidden" name="status" id="statusAbsen" value="hadir">
                        
                        <button type="button" class="btn btn-success btn-lg w-100 mb-3 py-3 rounded-3 shadow-sm fw-bold fs-5" onclick="submitAbsen('hadir')">
                            <i class="fas fa-fingerprint fs-3 d-block mb-1"></i>
                            ABSEN HADIR
                        </button>
                        
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-warning w-50 fw-semibold" onclick="submitIzinSakit('izin')">Izin</button>
                            <button type="button" class="btn btn-outline-info w-50 fw-semibold" onclick="submitIzinSakit('sakit')">Sakit</button>
                        </div>

                        <!-- Panel Keterangan untuk Izin / Sakit -->
                        <div id="panelKeterangan" class="mt-3 text-start d-none">
                            <label class="form-label small fw-semibold">Silakan isi keterangan / alasan:</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="2" placeholder="Tulis alasan di sini..."></textarea>
                            <button type="button" class="btn btn-primary w-100 mt-2" onclick="document.getElementById('formAbsen').submit()">Kirim Absen</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
$extraScript = "
<script>
    // Live Clock
    setInterval(function(){
        let now = new Date();
        document.getElementById('liveClock').innerText = now.toLocaleTimeString('id-ID');
    }, 1000);

    function submitAbsen(st) {
        document.getElementById('statusAbsen').value = st;
        if(confirm('Yakin ingin absen HADIR sekarang?')) {
            document.getElementById('formAbsen').submit();
        }
    }

    function submitIzinSakit(st) {
        document.getElementById('statusAbsen').value = st;
        document.getElementById('panelKeterangan').classList.remove('d-none');
        document.getElementById('keterangan').focus();
    }
</script>
";
include 'layout_footer.php';
$db->close();
?>
