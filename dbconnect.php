<?php
// Mengaktifkan laporan error untuk debugging koneksi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_NAME', 'db_ecommerce'); // Pastikan ini sama dengan nama DB di phpMyAdmin
define('DB_PASS', ''); // Biarkan kosong jika pakai XAMPP default

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset("utf8mb4"); // Mengatur encoding agar karakter khusus aman
} catch (mysqli_sql_exception $e) {
    // Jika koneksi gagal, tampilkan pesan error jelas
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>