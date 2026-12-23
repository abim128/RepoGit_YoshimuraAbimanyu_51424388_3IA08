<?php
require 'koneksi.php';
$data = json_decode(file_get_contents('php://input'), true) ?? [];
$nama = trim($data['nama'] ?? '');
$telepon = trim($data['telepon'] ?? '');
$ikan = trim($data['ikan'] ?? '');
$jumlah = filter_var($data['jumlah'] ?? null, FILTER_VALIDATE_INT);
$alamat = trim($data['alamat'] ?? '');
$catatan = trim($data['catatan'] ?? '');

if ($nama === '' || $telepon === '' || $ikan === '' || !$jumlah || $jumlah < 1 || $alamat === '') {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Data pesanan belum lengkap.']);
    exit;
}
$stmt = $pdo->prepare('INSERT INTO pesanan (nama, telepon, ikan, jumlah, alamat, catatan) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->execute([$nama, $telepon, $ikan, $jumlah, $alamat, $catatan]);
echo json_encode(['success' => true, 'message' => 'Pesanan tersimpan.']);
