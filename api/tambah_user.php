<?php
session_start();
include '../db/koneksi.php';

// Hanya admin yang boleh
if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}

$username = $_POST['username'] ?? '';
$role = $_POST['role'] ?? '';
$lokasi = $_POST['lokasi'] ?? null;

if (!$username || !$role || !in_array($role, ['barista', 'am'])) {
    http_response_code(400);
    echo "Data tidak valid";
    exit;
}

$password_hash = password_hash('123456', PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password, role, lokasi) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $password_hash, $role, $lokasi);

if ($stmt->execute()) {
    echo "OK";
} else {
    http_response_code(500);
    echo "Gagal";
}
$stmt->close();
$conn->close();
?>