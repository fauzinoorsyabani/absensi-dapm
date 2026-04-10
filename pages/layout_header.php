<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Absensi DAPM' ?> – UPK DAPM Gunungtanjung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a5276;
            --accent: #2e86c1;
            --sidebar-w: 250px;
        }
        body { background: #f4f7fb; font-family: 'Segoe UI', sans-serif; }
        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh;
            width: var(--sidebar-w); background: var(--primary);
            color: #fff; overflow-y: auto; z-index: 1000;
            transition: transform .3s;
        }
        .sidebar-brand {
            padding: 1.25rem 1rem; background: rgba(0,0,0,.15);
            text-align: center; border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand h6 { font-size: .8rem; margin: 0; opacity: .85; }
        .sidebar-brand p { font-size: .7rem; margin: 0; opacity: .65; }
        .nav-section { padding: .5rem 1rem; font-size: .7rem; opacity: .5; text-transform: uppercase; letter-spacing: 1px; margin-top: .5rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.8); padding: .6rem 1.25rem;
            border-radius: 8px; margin: 2px 8px; font-size: .875rem;
            transition: all .2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,.15); color: #fff;
        }
        .sidebar .nav-link i { width: 22px; }
        /* TOPBAR */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: 60px; background: #fff; border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; padding: 0 1.5rem;
            justify-content: space-between; z-index: 999;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        /* MAIN CONTENT */
        .main-content {
            margin-left: var(--sidebar-w); padding-top: 60px; min-height: 100vh;
        }
        .page-inner { padding: 1.75rem; }
        /* CARDS */
        .stat-card {
            background: #fff; border-radius: 12px; padding: 1.25rem;
            box-shadow: 0 2px 10px rgba(0,0,0,.06); border: none;
            transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .card-header { border-bottom: 1px solid #eef2f7; background: #fff; border-radius: 12px 12px 0 0 !important; padding: 1rem 1.25rem; }
        /* BADGE STATUS */
        .badge-hadir   { background: #d1fae5; color: #065f46; }
        .badge-izin    { background: #fef3c7; color: #92400e; }
        .badge-sakit   { background: #dbeafe; color: #1e40af; }
        .badge-alpha   { background: #fee2e2; color: #991b1b; }
        .btn-primary   { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--accent); border-color: var(--accent); }
        @media(max-width:768px){
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content, .topbar { margin-left: 0; left: 0; }
        }
    </style>
</head>
<body>
<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div style="font-size:2rem; margin-bottom:.25rem;"><i class="fas fa-building"></i></div>
        <h6>UPK DAPM</h6>
        <p>Gunungtanjung</p>
    </div>
    <nav class="py-2">
        <?php if (isAdmin()): ?>
        <div class="nav-section">Menu Utama</div>
        <a class="nav-link <?= ($pageTitle==='Dashboard')?'active':'' ?>" href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <div class="nav-section">Data</div>
        <a class="nav-link <?= ($pageTitle==='Data Karyawan')?'active':'' ?>" href="karyawan.php">
            <i class="fas fa-users"></i> Data Karyawan
        </a>
        <a class="nav-link <?= ($pageTitle==='Absensi Harian')?'active':'' ?>" href="absensi.php">
            <i class="fas fa-calendar-check"></i> Input Absensi
        </a>
        <div class="nav-section">Laporan</div>
        <a class="nav-link <?= ($pageTitle==='Laporan Absensi')?'active':'' ?>" href="laporan.php">
            <i class="fas fa-chart-bar"></i> Laporan Absensi
        </a>
        <?php endif; ?>

        <?php if (isKaryawan()): ?>
        <div class="nav-section">Absensi</div>
        <a class="nav-link <?= ($pageTitle==='Absensi Mandiri')?'active':'' ?>" href="mandiri.php">
            <i class="fas fa-fingerprint"></i> Absensi Mandiri
        </a>
        <?php endif; ?>

        <div class="nav-section">Akun</div>
        <a class="nav-link <?= ($pageTitle==='Ganti Password')?'active':'' ?>" href="profil.php">
            <i class="fas fa-key"></i> Ganti Password
        </a>
        <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<!-- TOPBAR -->
<div class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-light d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
            <i class="fas fa-bars"></i>
        </button>
        <h6 class="mb-0 fw-semibold text-dark"><?= e($pageTitle ?? 'Dashboard') ?></h6>
    </div>
    <div class="d-flex align-items-center gap-2">
        <i class="fas fa-user-circle text-secondary fs-5"></i>
        <span class="text-muted small"><?= e(currentUser()['nama'] ?? 'Admin') ?></span>
    </div>
</div>

<!-- MAIN -->
<div class="main-content">
<div class="page-inner">
