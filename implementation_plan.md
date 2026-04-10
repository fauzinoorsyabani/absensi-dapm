# Implementasi Fitur Absensi Mandiri (Self-Service Attendance)

Fitur ini akan mengubah cara kerja aplikasi dari sekadar "pendataan oleh admin" menjadi sistem absensi mandiri, di mana setiap karyawan dapat login dengan akun masing-masing dan melakukan absen masuk secara langsung dari perangkat mereka.

## User Review Required

> [!IMPORTANT]  
> **Perubahan Struktur Database**  
> Saya akan menambahkan kolom `username` dan `password` pada tabel `karyawan`.  
> *Default password* untuk karyawan yang sudah ada akan diset otomatis sama dengan `username`-nya agar mereka bisa langsung login, namun harus diganti nanti demi keamanan. Apakah pendekatan ini sesuai?

> [!WARNING]
> **Hak Akses (Role-Based Access Control)**
> Halaman master data (Data Karyawan, Input Absensi Manual, dan Laporan) akan dibatasi hanya untuk **Admin**. Karyawan yang login hanya akan melihat halaman **Dashboard Absensi Mandiri** dan **Profil** mereka sendiri. Apakah ini sudah sesuai dengan alur yang diharapkan pembimbing?

## Proposed Changes

---

### 1. Perubahan Database & Migrasi
Menambahkan kolom kredensial login untuk entitas karyawan.

#### [MODIFY] [database.sql](file:///c:/laragon/www/absensi-dapm/database.sql)
- Menambahkan kolom `username` (VARCHAR(50), UNIQUE) pada tabel `karyawan`.
- Menambahkan kolom `password` (VARCHAR(255)) pada tabel `karyawan`.
- (Saya juga akan membuatkan skrip PHP sementara untuk menjalankan query `ALTER TABLE` secara otomatis agar database langsung terupdate tanpa perlu repot eksekusi manual via phpMyAdmin).

---

### 2. Autentikasi & Login (Sistem Multi-User)
Mengubah alur login agar bisa melayani Admin maupun Karyawan menggunakan 1 form login.

#### [MODIFY] [index.php](file:///c:/laragon/www/absensi-dapm/index.php)
- Memodifikasi pengecekan login: 
  1. Sistem akan mengecek tabel `users` (Admin) terlebih dahulu.
  2. Jika tidak ditemukan, sistem akan mengecek tabel `karyawan`.
- Menyimpan variabel `role` ('admin' atau 'karyawan') di Session. Jika karyawan, menyimpan `karyawan_id`.

#### [MODIFY] [config/auth.php](file:///c:/laragon/www/absensi-dapm/config/auth.php)
- Menambahkan fungsi helper `isAdmin()` dan `isKaryawan()`.
- Menambahkan helper `requireAdmin()` untuk mencegah karyawan mengakses halaman pengelola.

---

### 3. Halaman Absensi Mandiri
Membuat halaman khusus (kiosk/dashboard) bagi karyawan.

#### [NEW] [pages/mandiri.php](file:///c:/laragon/www/absensi-dapm/pages/mandiri.php)
- **Halaman Utama Karyawan:** Menampilkan tanggal, jam real-time, dan status absensi hari ini.
- Form sederhana dengan tombol besar **"Absen Hadir"** yang akan otomatis mencatat waktu saat tombol ditekan (`jam_masuk`).
- Menyediakan opsi izin/sakit beserta keterangan. 
- Mencegah absen berulang jika karyawan sudah melakukan absensi pada hari tersebut.

---

### 4. Update Halaman Admin & Tampilan Navigasi
Memisahkan tampilan berdasarkan role login.

#### [MODIFY] [pages/layout_header.php](file:///c:/laragon/www/absensi-dapm/pages/layout_header.php)
- Mengubah susunan Sidebar Menu berdasarkan `role` yang login. Karyawan hanya melihat "Kehadiran (mandiri)" dan "Ganti Password", sedangkan Admin melihat menu lengkap.

#### [MODIFY] [pages/karyawan.php](file:///c:/laragon/www/absensi-dapm/pages/karyawan.php) & [_form_karyawan.php](file:///c:/laragon/www/absensi-dapm/pages/_form_karyawan.php)
- Melindungi seluruh file master data dengan `requireAdmin()` (absensi.php, karyawan.php, laporan.php, dashboard.php).
- Menambah input field `username` dan `password` di form tambah/edit karyawan agar Admin bisa membuatkan akun untuk pegawainya.

## Open Questions

1. **Jam Kerja / Checkout:** Saat ini tabel absensi hanya memiliki `jam_masuk`. Apakah perlu ditambahkan fitur "Absen Pulang" (checkout) beserta `jam_pulang`, atau cukup "Hadir" saat masuk saja untuk tahap ini?
2. **Geo-location atau Foto:** Beberapa sistem mandiri mengharuskan deteksi lokasi GPS atau foto selfie. Apakah ini diperlukan sekarang, atau versi basic (klik tombol) sudah cukup sesuai instruksi?

## Verification Plan
1. Mengubah struktur tabel via skrip alter.
2. Memodifikasi CRUD Karyawan dan menambah 1 karyawan uji coba (akun karyawan).
3. Login sebagai Karyawan dan melakukan absensi lewat halaman mandiri.
4. Login kembali sebagai Admin dan memverifikasi di halaman `Laporan` atau `Absensi Harian` bahwa absensi karyawan tersebut telah masuk dengan otomatis terekam jam masuknya sesuai waktu klik.
