<?php
// Koneksi ke database db_tokokitab_x menggunakan PDO.
$host = 'localhost';
$dbname = 'db_tokokitab_x';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    // Pesan ringkas untuk pengguna; detail error tidak ditampilkan di halaman.
    die('Koneksi database gagal. Pastikan MySQL berjalan dan database telah diimpor.');
}
