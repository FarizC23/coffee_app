<?php
session_start();

/*
 | =====================================
 | JIKA SUDAH LOGIN, ARAHKAN SESUAI ROLE
 | =====================================
*/
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header('Location: admin.php');
            exit;
        case 'am':
            header('Location: am.php');
            exit;
        case 'barista':
            header('Location: barista.php');
            exit;
        case 'gudang':
            header('Location: gudang.php');
            exit;
        default:
            session_destroy();
            header('Location: login.php');
            exit;
    }
}

$error = '';

/*
 | =====================================
 | PROSES LOGIN
 | =====================================
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'db/koneksi.php';

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $conn->prepare(
            "SELECT id, username, password, role 
             FROM users 
             WHERE username = ? 
             LIMIT 1"
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // === CEK PASSWORD (HAPUS var_dump & exit!) ===
            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = strtolower(trim($user['role']));

                switch ($_SESSION['role']) {
                    case 'admin':
                        header('Location: admin.php');
                        exit;
                    case 'am':
                        header('Location: am.php');
                        exit;
                    case 'barista':
                        header('Location: barista.php');
                        exit;
                    case 'gudang':
                        header('Location: gudang.php');
                        exit;
                    default:
                        session_destroy();
                        $error = 'Role user tidak dikenali. Hubungi admin.';
                }

            } else {
                $error = 'Username atau password salah.';
            }
        } else {
            $error = 'Username atau password salah.';
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Coffee App</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f9f5f0;
            font-family: Arial, sans-serif;
        }
        .login-card {
            width: 320px;
            background: #fff;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid #e0d6c9;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #5D4037;
        }
        .error {
            color: #c62828;
            font-size: 13px;
            text-align: center;
            margin-bottom: 12px;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #2E1F18;
        }
        input {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            background: #f9f5f0;
        }
        input:focus {
            outline: none;
            border-color: #D4A017;
            background: white;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #5D4037;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover {
            background: #4E342E;
        }
        footer {
            text-align: center;
            font-size: 12px;
            margin-top: 16px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Login Coffee App</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" autocomplete="off" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>

    <footer>&copy; <?= date('Y') ?> Coffee App</footer>
</div>

</body>
</html>