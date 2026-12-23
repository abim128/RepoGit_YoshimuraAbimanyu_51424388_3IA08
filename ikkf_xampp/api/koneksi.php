<?php
// Sesuaikan username/password jika konfigurasi MySQL XAMPP Anda berbeda.
$host = 'localhost';
$db   = 'db_ikkf';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal. Periksa api/koneksi.php.']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
