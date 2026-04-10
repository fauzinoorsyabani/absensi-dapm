<?php
/**
 * HALAMAN DASHBOARD (PANEL UTAMA)
 * Halaman ini berfungsi sebagai pusat informasi (ringkasan data).
 * Fokus utamanya adalah mengolah data mentah dari database menjadi informasi statistik 
 * yang membantu manajemen dalam memantau kehadiran karyawan secara real-time.
 */

session_start();
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/auth.php';

// Proteksi: Memastikan hanya user yang sudah login yang bisa mengakses dashboard
requireAdmin();
checkLogin();

$db = getDB();
$today = date('Y-m-d'); // Mengambil tanggal hari ini (format: YYYY-MM-DD)
$bulan = date('m');     // Mengambil bulan saat ini
$tahun = date('Y');     // Mengambil tahun saat ini

/**
 * PENGAMBILAN DATA STATISTIK (HARI INI)
 * Menghitung jumlah data berdasarkan status tertentu menggunakan SQL COUNT.
 */

// Menghitung total seluruh karyawan yang terdaftar
$total_karyawan = $db->query("SELECT COUNT(*) as c FROM karyawan")->fetch_assoc()['c'];

// Menghitung jumlah karyawan yang sudah absen dengan status tertentu untuk HARI INI
$hadir  = $db->query("SELECT COUNT(*) as c FROM absensi WHERE tanggal='$today' AND status='hadir'")->fetch_assoc()['c'];
$izin   = $db->query("SELECT COUNT(*) as c FROM absensi WHERE tanggal='$today' AND status='izin'")->fetch_assoc()['c'];
$sakit  = $db->query("SELECT COUNT(*) as c FROM absensi WHERE tanggal='$today' AND status='sakit'")->fetch_assoc()['c'];
$alpha  = $db->query("SELECT COUNT(*) as c FROM absensi WHERE tanggal='$today' AND status='alpha'")->fetch_assoc()['c'];

// Logika Matematika: Karyawan yang belum absen = Total Karyawan - (Semua yang sudah absen)
$belum  = $total_karyawan - $hadir - $izin - $sakit - $alpha;

/**
 * REKAPITULASI BULAN INI (DATA AGREGASI)
 * Mengambil data akumulasi selama satu bulan penuh untuk ditampilkan dalam bentuk progress bar.
 * Menggunakan GROUP BY status untuk mengelompokkan hasil hitung per kategori.
 */
$rekap = $db->query("
    SELECT status, COUNT(*) as total 
    FROM absensi 
    WHERE MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'
    GROUP BY status
")->fetch_all(MYSQLI_ASSOC);

// Mengubah format array agar lebih mudah dipanggil berdasarkan key statusnya
$rekapMap = array_column($rekap, 'total', 'status');

/**
 * DATA TERBARU (HISTORI)
 * Menampilkan 8 data absensi terakhir yang masuk ke sistem.
 * Menggunakan JOIN untuk menghubungkan tabel 'absensi' dengan tabel 'karyawan' 
 * agar bisa menampilkan nama karyawan dan jabatannya.
 */
$recent = $db->query("
    SELECT a.*, k.nama_karyawan, k.jabatan 
    FROM absensi a 
    JOIN karyawan k ON a.karyawan_id = k.id 
    ORDER BY a.created_at DESC LIMIT 8
");

$pageTitle = 'Dashboard';
include 'layout_header.php';
?>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#dbeafe;">
                    <i class="fas fa-users text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Karyawan</div>
                    <div class="fs-4 fw-bold"><?= $total_karyawan ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#d1fae5;">
                    <i class="fas fa-check-circle" style="color:#065f46;"></i>
                </div>
                <div>
                    <div class="text-muted small">Hadir Hari Ini</div>
                    <div class="fs-4 fw-bold text-success"><?= $hadir ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fee2e2;">
                    <i class="fas fa-times-circle" style="color:#991b1b;"></i>
                </div>
                <div>
                    <div class="text-muted small">Alpha Hari Ini</div>
                    <div class="fs-4 fw-bold text-danger"><?= $alpha ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fef3c7;">
                    <i class="fas fa-clock" style="color:#92400e;"></i>
                </div>
                <div>
                    <div class="text-muted small">Belum Absen</div>
                    <div class="fs-4 fw-bold text-warning"><?= $belum ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail hari ini + Rekap bulan -->
<div class="row g-3 mb-4">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-calendar-day me-2 text-primary"></i>
                    Ringkasan Hari Ini – <?= date('d F Y') ?>
                </h6>
            </div>
            <div class="card-body">
                <?php
                $items = [
                    ['label'=>'Hadir',  'val'=>$hadir,  'cls'=>'success', 'icon'=>'check-circle'],
                    ['label'=>'Izin',   'val'=>$izin,   'cls'=>'warning', 'icon'=>'envelope'],
                    ['label'=>'Sakit',  'val'=>$sakit,  'cls'=>'info',    'icon'=>'heartbeat'],
                    ['label'=>'Alpha',  'val'=>$alpha,  'cls'=>'danger',  'icon'=>'times-circle'],
                    ['label'=>'Belum',  'val'=>$belum,  'cls'=>'secondary','icon'=>'question-circle'],
                ];
                foreach ($items as $it): ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span><i class="fas fa-<?= $it['icon'] ?> text-<?= $it['cls'] ?> me-2"></i><?= $it['label'] ?></span>
                    <span class="badge bg-<?= $it['cls'] ?> rounded-pill fs-6"><?= $it['val'] ?></span>
                </div>
                <?php endforeach; ?>
                <div class="mt-3 text-center">
                    <a href="absensi.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Input Absensi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="mb-0 fw-semibold"><i class="fas fa-chart-pie me-2 text-primary"></i>
                    Rekap Bulan <?= date('F Y') ?>
                </h6>
            </div>
            <div class="card-body">
                <?php
                $total_rekap = array_sum($rekapMap);
                $statusList = ['hadir'=>'success','izin'=>'warning','sakit'=>'info','alpha'=>'danger'];
                foreach ($statusList as $s => $cls):
                    $v = $rekapMap[$s] ?? 0;
                    $pct = $total_rekap > 0 ? round($v/$total_rekap*100) : 0;
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-capitalize"><?= ucfirst($s) ?></span>
                        <span class="fw-semibold"><?= $v ?> hari</span>
                    </div>
                    <div class="progress" style="height:10px;">
                        <div class="progress-bar bg-<?= $cls ?>" style="width:<?= $pct ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Absensi Terbaru -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="fas fa-history me-2 text-primary"></i>Absensi Terbaru</h6>
        <a href="laporan.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $recent->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['nama_karyawan']) ?></td>
                    <td class="text-muted small"><?= e($row['jabatan']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['jam_masuk'] ? date('H:i', strtotime($row['jam_masuk'])) : '-' ?></td>
                    <td>
                        <span class="badge badge-<?= $row['status'] ?> rounded-pill px-3 py-1">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout_footer.php'; $db->close(); ?>
