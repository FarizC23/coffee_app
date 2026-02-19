<?php
session_start();
include '../db/koneksi.php';

if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    http_response_code(400);
    exit;
}

// Jangan izinkan hapus admin
$stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();
$conn->close();
?>