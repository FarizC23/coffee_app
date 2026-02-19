<?php
session_start();

function requireRole($allowedRoles) {
    // Cek apakah user sudah login
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    // Cek apakah role valid
    $role = $_SESSION['role'] ?? '';
    if (!in_array($role, $allowedRoles)) {
        http_response_code(403);
        echo "<h2>403 - Akses Ditolak</h2>";
        echo "<p>Anda tidak memiliki izin mengakses halaman ini.</p>";
        echo '<a href="login.php">Kembali ke Login</a>';
        exit;
    }
}
?>