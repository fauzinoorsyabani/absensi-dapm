<?php
session_start();
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/auth.php';
requireAdmin();

$db = getDB();
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');
$karyawan_filter = (int)($_GET['karyawan_id'] ?? 0);

// Build query
$where = "WHERE MONTH(a.tanggal) = '$bulan' AND YEAR(a.tanggal) = '$tahun'";
if ($karyawan_filter > 0) $where .= " AND a.karyawan_id = $karyawan_filter";

$data = $db->query("
    SELECT a.*, k.nama_karyawan, k.jabatan 
    FROM absensi a 
    JOIN karyawan k ON a.karyawan_id = k.id 
    $where 
    ORDER BY a.tanggal DESC, k.nama_karyawan
");

// Rekap per karyawan bulan ini
$rekap = $db->query("
    SELECT k.nama_karyawan, k.jabatan,
        SUM(a.status='hadir') as hadir,
        SUM(a.status='izin') as izin,
        SUM(a.status='sakit') as sakit,
        SUM(a.status='alpha') as alpha,
        COUNT(*) as total
    FROM absensi a
    JOIN karyawan k ON a.karyawan_id = k.id
    WHERE MONTH(a.tanggal)='$bulan' AND YEAR(a.tanggal)='$tahun'
    GROUP BY a.karyawan_id
    ORDER BY k.nama_karyawan
");

$all_karyawan = $db->query("SELECT id, nama_karyawan FROM karyawan ORDER BY nama_karyawan");

$namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$pageTitle = 'Laporan Absensi';
include 'layout_header.php';
?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Bulan</label>
                <select name="bulan" class="form-select">
                    <?php for($i=1;$i<=12;$i++): ?>
                    <option value="<?= str_pad($i,2,'0',STR_PAD_LEFT) ?>" <?= $bulan==(str_pad($i,2,'0',STR_PAD_LEFT))?'selected':'' ?>>
                        <?= $namaBulan[$i] ?>
                    </option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Tahun</label>
                <select name="tahun" class="form-select">
                    <?php for($y=2024;$y<=2027;$y++): ?>
                    <option value="<?= $y ?>" <?= $tahun==$y?'selected':'' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Karyawan</label>
                <select name="karyawan_id" class="form-select">
                    <option value="0">-- Semua Karyawan --</option>
                    <?php while($k = $all_karyawan->fetch_assoc()): ?>
                    <option value="<?= $k['id'] ?>" <?= $karyawan_filter==$k['id']?'selected':'' ?>>
                        <?= e($k['nama_karyawan']) ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Rekap per karyawan -->
<div class="card mb-4">
    <div class="card-header">
        <h6 class="mb-0 fw-semibold">
            <i class="fas fa-chart-bar me-2 text-primary"></i>
            Rekap Kehadiran – <?= $namaBulan[(int)$bulan] . ' ' . $tahun ?>
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th class="text-center text-success">Hadir</th>
                        <th class="text-center text-warning">Izin</th>
                        <th class="text-center text-info">Sakit</th>
                        <th class="text-center text-danger">Alpha</th>
                        <th class="text-center">Total</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($r = $rekap->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="fw-semibold"><?= e($r['nama_karyawan']) ?></td>
                    <td class="text-muted small"><?= e($r['jabatan']) ?></td>
                    <td class="text-center"><span class="badge bg-success"><?= $r['hadir'] ?></span></td>
                    <td class="text-center"><span class="badge bg-warning text-dark"><?= $r['izin'] ?></span></td>
                    <td class="text-center"><span class="badge bg-info"><?= $r['sakit'] ?></span></td>
                    <td class="text-center"><span class="badge bg-danger"><?= $r['alpha'] ?></span></td>
                    <td class="text-center fw-semibold"><?= $r['total'] ?></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Detail absensi -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold">
            <i class="fas fa-list me-2 text-primary"></i>Detail Absensi
        </h6>
        <a href="cetak_laporan.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&karyawan_id=<?= $karyawan_filter ?>"
           target="_blank" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-print me-1"></i> Cetak
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($row = $data->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td class="fw-semibold"><?= e($row['nama_karyawan']) ?></td>
                    <td class="text-muted small"><?= e($row['jabatan']) ?></td>
                    <td><?= $row['jam_masuk'] ? date('H:i', strtotime($row['jam_masuk'])) : '-' ?></td>
                    <td>
                        <span class="badge badge-<?= $row['status'] ?> rounded-pill px-3 py-1">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td class="text-muted small"><?= e($row['keterangan']) ?: '-' ?></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout_footer.php'; $db->close(); ?>
