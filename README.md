# Sistem Informasi Absensi Karyawan

## UPK DAPM Gunungtanjung

### Dibuat oleh: Ade Wini – PKL SMK Negeri Manonjaya

---

## Cara Install di Laragon

### 1. Pindahkan folder ke htdocs

Salin folder `absensi-dapm` ke:

```
C:\laragon\www\absensi-dapm
```

### 2. Buat database

- Buka **phpMyAdmin**: http://localhost/phpmyadmin
- Klik **Import** → pilih file `database.sql`
- Klik **Go**

Atau buka **HeidiSQL** / **DBeaver** dan jalankan isi file `database.sql`.

### 3. Jalankan Laragon

- Klik **Start All** di Laragon
- Buka browser: **http://localhost/absensi-dapm**

### 4. Login default

| Username | Password |
| -------- | -------- |
| admin    | password |

> ⚠️ Segera ganti password setelah login pertama melalui menu **Ganti Password**

---

## Struktur Folder

```
absensi-dapm/
├── index.php              ← Halaman login
├── database.sql           ← Setup database (jalankan sekali)
├── config/
│   ├── database.php       ← Koneksi MySQL
│   └── auth.php           ← Helper session & keamanan
└── pages/
    ├── dashboard.php      ← Halaman utama
    ├── karyawan.php       ← Data karyawan (CRUD)
    ├── absensi.php        ← Input absensi harian
    ├── laporan.php        ← Laporan rekap absensi
    ├── cetak_laporan.php  ← Halaman cetak/print
    ├── profil.php         ← Ganti password
    ├── logout.php
    ├── layout_header.php  ← Template header + sidebar
    └── layout_footer.php  ← Template footer
```

---

## Fitur Aplikasi

- ✅ Login / Logout admin dengan keamanan password hash (bcrypt)
- ✅ Dashboard dengan statistik kehadiran hari ini & rekap bulan ini
- ✅ Manajemen data karyawan (Tambah / Edit / Hapus)
- ✅ Input absensi harian (Hadir / Izin / Sakit / Alpha) + jam masuk
- ✅ Edit ulang absensi yang sudah diinput (upsert)
- ✅ Laporan rekap per bulan dengan filter karyawan
- ✅ Cetak laporan (print-friendly)
- ✅ Ganti password admin

---

## Konfigurasi Database

Edit file `config/database.php` jika perlu:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // Laragon default: kosong
define('DB_NAME', 'db_absensi_dapm');
```

---

## Teknologi

| Komponen     | Detail                            |
| ------------ | --------------------------------- |
| Bahasa       | PHP 8.x (Native, tanpa framework) |
| Database     | MySQL via Laragon                 |
| UI           | Bootstrap 5 + Font Awesome 6      |
| Tabel        | DataTables 1.13                   |
| Server lokal | Laragon (Apache + MySQL)          |
