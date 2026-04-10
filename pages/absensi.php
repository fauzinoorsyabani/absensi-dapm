<?php
/**
 * HALAMAN PENCATATAN ABSENSI (LOGIKA UTAMA APLIKASI)
 * Nasya, bagian ini adalah yang paling penting untuk dijelaskan saat sidang!
 * 
 * PENJELASAN ALUR PENCATATAN:
 * 1. PROSES PENYARINGAN (FILTER): 
 *    Sistem akan mengambil tanggal yang dipilih admin (lewat input tanggal). 
 *    Jika tidak memilih, otomatis menggunakan tanggal hari ini (date('Y-m-d')).
 * 
 * 2. PENAMPILAN DATA (READ):
 *    Sistem menampilkan seluruh nama karyawan dan mencocokkannya dengan 
 *    data di tabel 'absensi' untuk tanggal tersebut.
 * 
 * 3. PROSES SIMPAN (UPSERT - Update or Insert):
 *    Ini adalah logika "pintar" di mana sistem mengecek:
 *    - Jika karyawan SUDAH ABSEN di tanggal itu, maka sistem akan meng-UPDATE (mengubah) datanya.
 *    - Jika karyawan BELUM ABSEN, maka sistem akan meng-INSERT (menambah) data baru.
 *    Sehingga tidak akan terjadi data ganda pada tanggal yang sama.
 */

session_start();
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/auth.php';
requireAdmin();

$db = getDB();
$msg = '';
$msgType = 'success';
$today = date('Y-m-d');
$tanggal = $_GET['tanggal'] ?? $today;

/**
 * LOGIKA PENYIMPANAN DATA (EKSEKUSI DATABASE)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tgl = $_POST['tanggal'] ?? $today;
    $absensi = $_POST['absensi'] ?? [];

    foreach ($absensi as $karyawan_id => $data) {
        $karyawan_id = (int)$karyawan_id;
        $status = $data['status'] ?? 'alpha';
        // Jam masuk hanya disimpan jika statusnya 'hadir'
        $jam_masuk = ($status === 'hadir' && !empty($data['jam_masuk'])) ? $data['jam_masuk'] : null;
        $keterangan = trim($data['keterangan'] ?? '');

        // LANGKAH 1: Cari tahu apakah data sudah ada di database
        $check = $db->prepare("SELECT id FROM absensi WHERE karyawan_id=? AND tanggal=?");
        $check->bind_param("is", $karyawan_id, $tgl);
        $check->execute();
        $existing = $check->get_result()->fetch_assoc();

        if ($existing) {
            // LANGKAH 2a: Jika ADA, perbarui (UPDATE)
            $stmt = $db->prepare("UPDATE absensi SET status=?, jam_masuk=?, keterangan=? WHERE id=?");
            $stmt->bind_param("sssi", $status, $jam_masuk, $keterangan, $existing['id']);
            $stmt->execute();
        } else {
            // LANGKAH 2b: Jika TIDAK ADA, tambah baru (INSERT)
            $stmt = $db->prepare("INSERT INTO absensi (karyawan_id, tanggal, status, jam_masuk, keterangan) VALUES (?,?,?,?,?)");
            $stmt->bind_param("issss", $karyawan_id, $tgl, $status, $jam_masuk, $keterangan);
            $stmt->execute();
        }
    }
    $msg = 'Absensi tanggal ' . date('d/m/Y', strtotime($tgl)) . ' berhasil disimpan!';
    $tanggal = $tgl;
}

/**
 * MENAMPILKAN DATA UNTUK FORM
 * Kita mengambil daftar seluruh karyawan dan menggabungkannya dengan data absensi 
 * (jika sudah ada) untuk ditampilkan kembali ke form input.
 */
$karyawan_list = $db->query("SELECT * FROM karyawan ORDER BY nama_karyawan");
$absensi_hari = [];

// Mengambil data absen yang sudah ada pada tanggal terpilih agar form terisi otomatis (Pre-fill)
$res = $db->prepare("SELECT * FROM absensi WHERE tanggal=?");
$res->bind_param("s", $tanggal);
$res->execute();
$rows = $res->get_result();
while($r = $rows->fetch_assoc()) {
    $absensi_hari[$r['karyawan_id']] = $r;
}

$pageTitle = 'Absensi Harian';
include 'layout_header.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?> alert-dismissible fade show">
    <i class="fas fa-check-circle me-1"></i><?= e($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold"><i class="fas fa-calendar-check me-2 text-primary"></i>Input Absensi Harian</h6>
            <!-- Filter tanggal -->
            <form method="GET" class="d-flex gap-2 align-items-center">
                <label class="form-label mb-0 small">Tanggal:</label>
                <input type="date" name="tanggal" class="form-control form-control-sm"
                       value="<?= e($tanggal) ?>" max="<?= $today ?>">
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th style="min-width:200px;">Status</th>
                            <th style="min-width:110px;">Jam Masuk</th>
                            <th style="min-width:150px;">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $no=1; while($k = $karyawan_list->fetch_assoc()):
                        $abs = $absensi_hari[$k['id']] ?? null;
                        $status = $abs['status'] ?? 'hadir';
                        $jam = $abs['jam_masuk'] ?? '';
                        $ket = $abs['keterangan'] ?? '';
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td class="fw-semibold"><?= e($k['nama_karyawan']) ?></td>
                        <td class="text-muted small"><?= e($k['jabatan']) ?></td>
                        <td>
                            <div class="d-flex gap-1 flex-wrap">
                            <?php foreach(['hadir','izin','sakit','alpha'] as $s):
                                $colors = ['hadir'=>'success','izin'=>'warning','sakit'=>'info','alpha'=>'danger'];
                            ?>
                            <div class="form-check form-check-inline mb-0">
                                <input class="form-check-input" type="radio"
                                       name="absensi[<?= $k['id'] ?>][status]"
                                       id="s_<?= $k['id'].'_'.$s ?>"
                                       value="<?= $s ?>" <?= $status===$s ? 'checked' : '' ?>
                                       onchange="toggleJam(<?= $k['id'] ?>, this.value)">
                                <label class="form-check-label badge badge-<?= $s ?> px-2"
                                       for="s_<?= $k['id'].'_'.$s ?>">
                                    <?= ucfirst($s) ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                            </div>
                        </td>
                        <td>
                            <input type="time" name="absensi[<?= $k['id'] ?>][jam_masuk]"
                                   class="form-control form-control-sm jam-input-<?= $k['id'] ?>"
                                   value="<?= e($jam) ?>"
                                   <?= $status !== 'hadir' ? 'disabled' : '' ?>>
                        </td>
                        <td>
                            <input type="text" name="absensi[<?= $k['id'] ?>][keterangan]"
                                   class="form-control form-control-sm"
                                   value="<?= e($ket) ?>" placeholder="Opsional">
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Absensi
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScript = "
<script>
function toggleJam(id, status) {
    const input = document.querySelector('.jam-input-' + id);
    if (status === 'hadir') {
        input.disabled = false;
        if (!input.value) input.value = new Date().toTimeString().slice(0,5);
    } else {
        input.disabled = true;
        input.value = '';
    }
}
</script>";
include 'layout_footer.php';
$db->close();
?>
