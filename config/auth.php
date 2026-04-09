<?php
/**
 * Fungsi-fungsi Autentikasi dan Helper
 * File ini menangani pengecekan sesi login dan fungsi utilitas keamanan.
 */

/**
 * Memastikan user sudah login. Jika belum, akan dialihkan ke halaman login.
 * Digunakan pada halaman yang membutuhkan akses terbatas.
 */
function checkLogin() {
    // Memulai sesi jika belum dimulai
    if (session_status() === PHP_SESSION_NONE) session_start();
    
    // Jika tidak ada data user_id dalam sesi, berarti user belum login
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

/**
 * Mengecek status login user tanpa melakukan pengalihan (redirect).
 * 
 * @return bool True jika sudah login, False jika belum.
 */
function isLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['user_id']);
}

/**
 * Mengambil data user yang sedang login saat ini dari sesi.
 * 
 * @return array Data sesi user (id, username, nama, role, dll)
 */
function currentUser() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return $_SESSION ?? [];
}

/**
 * Fungsi Helper Escape (e)
 * Mencegah serangan XSS (Cross-Site Scripting) dengan membersihkan output HTML.
 * 
 * @param string|null $str String yang akan dibersihkan
 * @return string String yang sudah aman untuk ditampilkan di HTML
 */
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
