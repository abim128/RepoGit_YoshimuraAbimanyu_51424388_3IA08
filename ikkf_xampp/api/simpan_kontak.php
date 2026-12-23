<?php
require 'koneksi.php';
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$nama = trim($data['nama'] ?? '');
$email = trim($data['email'] ?? '');
$pesan = trim($data['pesan'] ?? '');
if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $pesan === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Nama, email, atau pesan tidak valid.']);
    exit;
}
$stmt = $pdo->prepare('INSERT INTO pesan_kontak (nama, email, pesan) VALUES (?, ?, ?)');
$stmt->execute([$nama, $email, $pesan]);
echo json_encode(['success' => true, 'message' => 'Pesan berhasil disimpan.']);
