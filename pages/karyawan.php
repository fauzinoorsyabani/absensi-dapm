<?php
/**
 * HALAMAN MANAJEMEN KARYAWAN (CRUD)
 * Halaman ini menangani proses pengelolaan data master karyawan.
 * CRUD adalah singkatan dari Create, Read, Update, dan Delete.
 * 
 * Standar Keamanan:
 * Menggunakan 'Prepared Statements' ($db->prepare) untuk mencegah SQL INJECTION, 
 * yaitu teknik peretasan dengan memanipulasi input form.
 */

session_start();
define('BASE_URL', '..');
require_once '../config/database.php';
require_once '../config/auth.php';
requireAdmin();

$db = getDB();
$msg = '';
$msgType = 'success';

/**
 * 1. PROSES CREATE (TAMBAH DATA)
 * Mengambil data dari form modal tambah dan menyimpannya ke database.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'tambah') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (empty($password)) $password = $username; // Default if empty
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $nama = trim($_POST['nama_karyawan'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $telp = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($nama && $username) {
        $stmt = $db->prepare("INSERT INTO karyawan (username, password, nama_karyawan, jabatan, jenis_kelamin, no_telepon, alamat) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssss", $username, $password_hash, $nama, $jabatan, $jk, $telp, $alamat);
        if ($stmt->execute()) { $msg = 'Data karyawan berhasil ditambahkan!'; }
        else { $msg = 'Gagal menambahkan data (Username mungkin sudah dipakai)!'; $msgType = 'danger'; }
    }
}

/**
 * 2. PROSES UPDATE (UBAH DATA)
 * Memperbarui record yang sudah ada berdasarkan ID karyawan.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi']) && $_POST['aksi'] === 'edit') {
    $id = (int)$_POST['id'];
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    $nama = trim($_POST['nama_karyawan'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $telp = trim($_POST['no_telepon'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');

    if ($password) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE karyawan SET username=?, password=?, nama_karyawan=?, jabatan=?, jenis_kelamin=?, no_telepon=?, alamat=? WHERE id=?");
        $stmt->bind_param("sssssssi", $username, $password_hash, $nama, $jabatan, $jk, $telp, $alamat, $id);
    } else {
        $stmt = $db->prepare("UPDATE karyawan SET username=?, nama_karyawan=?, jabatan=?, jenis_kelamin=?, no_telepon=?, alamat=? WHERE id=?");
        $stmt->bind_param("ssssssi", $username, $nama, $jabatan, $jk, $telp, $alamat, $id);
    }

    if ($stmt->execute()) { $msg = 'Data karyawan berhasil diperbarui!'; }
    else { $msg = 'Gagal memperbarui data!'; $msgType = 'danger'; }
}

/**
 * 3. PROSES DELETE (HAPUS DATA)
 * Menghapus data karyawan dari sistem. 
 * Catatan: Biasanya pada database sudah diset 'ON DELETE CASCADE' agar absensi ikut terhapus.
 */
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // Melakukan pengecoran (casting) ke integer untuk memastikan keamanan ID
    $db->query("DELETE FROM karyawan WHERE id=$id");
    $msg = 'Data karyawan berhasil dihapus.';
}

/**
 * 4. PROSES READ (TAMPIL DATA)
 * Mengambil data dari database untuk ditampilkan ke dalam tabel.
 */
$daftar = $db->query("SELECT * FROM karyawan ORDER BY nama_karyawan");
$pageTitle = 'Data Karyawan';
include 'layout_header.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?> alert-dismissible fade show">
    <i class="fas fa-<?= $msgType==='success'?'check':'exclamation' ?>-circle me-1"></i><?= e($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="fas fa-users me-2 text-primary"></i>Daftar Karyawan</h6>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-1"></i> Tambah Karyawan
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>JK</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($k = $daftar->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($k['nama_karyawan']) ?></td>
                    <td><?= e($k['jabatan']) ?></td>
                    <td><?= $k['jenis_kelamin']==='L' ? '<span class="badge bg-primary">L</span>' : '<span class="badge bg-pink" style="background:#e91e8c">P</span>' ?></td>
                    <td><?= e($k['no_telepon']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning me-1" onclick='editKaryawan(<?= json_encode($k) ?>)'>
                            <i class="fas fa-edit"></i>
                        </button>
                        <a href="?hapus=<?= $k['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Hapus karyawan ini? Data absensi terkait juga akan terhapus.')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST">
        <input type="hidden" name="aksi" value="tambah">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-semibold"><i class="fas fa-user-plus me-2"></i>Tambah Karyawan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php include '_form_karyawan.php'; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Simpan</button>
            </div>
        </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id" id="editId">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-semibold"><i class="fas fa-edit me-2"></i>Edit Karyawan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php include '_form_karyawan.php'; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Perbarui</button>
            </div>
        </div>
        </form>
    </div>
</div>

<?php
$extraScript = "
<script>
function editKaryawan(data) {
    document.getElementById('editId').value = data.id;
    const m = document.getElementById('modalEdit');
    m.querySelector('[name=username]').value = data.username || '';
    m.querySelector('[name=password]').value = '';
    m.querySelector('[name=nama_karyawan]').value = data.nama_karyawan;
    m.querySelector('[name=jabatan]').value = data.jabatan;
    m.querySelector('[name=jenis_kelamin]').value = data.jenis_kelamin;
    m.querySelector('[name=no_telepon]').value = data.no_telepon;
    m.querySelector('[name=alamat]').value = data.alamat;
    new bootstrap.Modal(m).show();
}
</script>";
include 'layout_footer.php';
$db->close();
?>
