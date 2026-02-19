<?php
session_start();
include '../db/koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) exit;

// Hanya boleh hapus milik sendiri
$stmt = $conn->prepare("DELETE FROM pengajuan WHERE id = ? AND diajukan_oleh = ?");
$stmt->bind_param("is", $id, $_SESSION['username']);
$stmt->execute();
$stmt->close();
$conn->close();
?>