<?php
header('Content-Type: application/json');
include '../db/koneksi.php';

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'] ?? null;
$status = $data['status'] ?? null;
$alasan = trim($data['alasan'] ?? '');

if (!$id || !$status) {
    echo json_encode(['error' => 'Data tidak valid']);
    exit;
}

// Validasi status berdasarkan role
session_start();
$userRole = $_SESSION['role'] ?? '';

$allowedTransitions = [
    'am' => ['disetujui', 'ditolak'],
    'gudang' => ['sedang diproses', 'sedang dikirim', 'terkirim'],
    'barista' => ['diterima']
];

if (!in_array($status, $allowedTransitions[$userRole] ?? [])) {
    echo json_encode(['error' => 'Tidak diizinkan mengubah ke status ini']);
    exit;
}

if ($status === 'ditolak' && empty($alasan)) {
    echo json_encode(['error' => 'Alasan penolakan wajib diisi']);
    exit;
}

// Update status
$stmt = $conn->prepare("UPDATE pengajuan SET status = ?, alasan = ? WHERE id = ?");
$stmt->bind_param("ssi", $status, $alasan, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Gagal update status']);
}

$stmt->close();
$conn->close();
?>