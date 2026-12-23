<?php
require 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $rows = $pdo->query('SELECT nama, rating, komentar, DATE_FORMAT(tanggal_ulasan, "%d-%m-%Y") AS tanggal FROM ulasan ORDER BY id DESC')->fetchAll();
    echo json_encode(['success' => true, 'reviews' => $rows]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true) ?? [];
    $nama = trim($data['nama'] ?? '');
    $rating = filter_var($data['rating'] ?? null, FILTER_VALIDATE_INT);
    $komentar = trim($data['komentar'] ?? '');
    if ($nama === '' || strlen($nama) > 40 || !$rating || $rating < 1 || $rating > 5 || $komentar === '' || strlen($komentar) > 500) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Nama, rating (1-5), dan ulasan wajib diisi.']);
        exit;
    }
    $stmt = $pdo->prepare('INSERT INTO ulasan (nama, rating, komentar) VALUES (?, ?, ?)');
    $stmt->execute([$nama, $rating, $komentar]);
    echo json_encode(['success' => true, 'message' => 'Ulasan berhasil disimpan.']);
    exit;
}
http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
