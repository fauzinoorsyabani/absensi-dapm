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

$where = "WHERE MONTH(a.tanggal)='$bulan' AND YEAR(a.tanggal)='$tahun'";
if ($karyawan_filter > 0) $where .= " AND a.karyawan_id=$karyawan_filter";

$data = $db->query("
    SELECT a.*, k.nama_karyawan, k.jabatan 
    FROM absensi a 
    JOIN karyawan k ON a.karyawan_id = k.id 
    $where ORDER BY a.tanggal ASC, k.nama_karyawan
");
$rekap = $db->query("
    SELECT k.nama_karyawan, k.jabatan,
        SUM(a.status='hadir') as hadir, SUM(a.status='izin') as izin,
        SUM(a.status='sakit') as sakit, SUM(a.status='alpha') as alpha,
        COUNT(*) as total
    FROM absensi a JOIN karyawan k ON a.karyawan_id=k.id
    WHERE MONTH(a.tanggal)='$bulan' AND YEAR(a.tanggal)='$tahun'
    GROUP BY a.karyawan_id ORDER BY k.nama_karyawan
");

$namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi <?= $namaBulan[(int)$bulan].' '.$tahun ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #000; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h4, .header h5 { margin: 2px 0; }
        hr { border: 1px solid #000; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #666; padding: 5px 8px; }
        th { background: #ddd; text-align: center; }
        td.center { text-align: center; }
        .badge-hadir { color: #065f46; }
        .badge-izin  { color: #92400e; }
        .badge-sakit { color: #1e40af; }
        .badge-alpha { color: #991b1b; font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
<div class="no-print" style="padding:10px; background:#eee; margin-bottom:15px;">
    <button onclick="window.print()" style="padding:6px 16px; background:#1a5276; color:#fff; border:none; border-radius:4px; cursor:pointer;">
        🖨️ Cetak
    </button>
    <button onclick="window.close()" style="padding:6px 16px; margin-left:8px; background:#888; color:#fff; border:none; border-radius:4px; cursor:pointer;">
        ✕ Tutup
    </button>
</div>

<div class="header">
    <h4>UPK DAPM GUNUNGTANJUNG</h4>
    <h5>LAPORAN REKAP ABSENSI KARYAWAN</h5>
    <p>Periode: <?= $namaBulan[(int)$bulan] . ' ' . $tahun ?></p>
</div>
<hr>

<h6>Rekap Kehadiran per Karyawan</h6>
<table>
    <thead>
        <tr>
            <th>#</th><th>Nama Karyawan</th><th>Jabatan</th>
            <th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpha</th><th>Total</th>
        </tr>
    </thead>
    <tbody>
    <?php $no=1; while($r = $rekap->fetch_assoc()): ?>
    <tr>
        <td class="center"><?= $no++ ?></td>
        <td><?= e($r['nama_karyawan']) ?></td>
        <td><?= e($r['jabatan']) ?></td>
        <td class="center badge-hadir"><?= $r['hadir'] ?></td>
        <td class="center badge-izin"><?= $r['izin'] ?></td>
        <td class="center badge-sakit"><?= $r['sakit'] ?></td>
        <td class="center badge-alpha"><?= $r['alpha'] ?></td>
        <td class="center"><b><?= $r['total'] ?></b></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<h6>Detail Absensi Harian</h6>
<table>
    <thead>
        <tr>
            <th>#</th><th>Tanggal</th><th>Nama Karyawan</th><th>Jabatan</th>
            <th>Jam Masuk</th><th>Status</th><th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
    <?php $no=1; while($row = $data->fetch_assoc()): ?>
    <tr>
        <td class="center"><?= $no++ ?></td>
        <td class="center"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
        <td><?= e($row['nama_karyawan']) ?></td>
        <td><?= e($row['jabatan']) ?></td>
        <td class="center"><?= $row['jam_masuk'] ? date('H:i', strtotime($row['jam_masuk'])) : '-' ?></td>
        <td class="center badge-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></td>
        <td><?= e($row['keterangan']) ?: '-' ?></td>
    </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<div style="margin-top:40px; text-align:right;">
    <p>Gunungtanjung, <?= date('d ').$namaBulan[(int)date('m')].' '.date('Y') ?></p>
    <p>Kepala UPK DAPM Gunungtanjung</p>
    <br><br><br>
    <p>( _____________________ )</p>
</div>
</body>
</html>
<?php $db->close(); ?>
