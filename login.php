<?php
session_start();
require_once 'config/db.php';

$error = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $query = "SELECT * FROM users WHERE username='$username' AND password='$password' LIMIT 1";
    $result = mysqli_query($conn, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Docclaim v2</title>
    <style>
        body {
            background: #232a31;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: #232a31;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.5);
            padding: 40px 32px 32px 32px;
            width: 340px;
            text-align: center;
        }
        .login-box .icon {
            margin-bottom: 18px;
        }
        .login-box .icon svg {
            width: 70px;
            height: 70px;
            display: block;
            margin: 0 auto;
        }
        .login-box h2 {
            color: #fff;
            font-size: 18px;
            margin-bottom: 24px;
            font-weight: 600;
        }
        .login-box input {
            display: block;
            width: calc(100% - 0px);
            box-sizing: border-box;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 8px;
            border: none;
            background: #313841;
            color: #fff;
            font-size: 15px;
            margin-left: 0;
            margin-right: 0;
        }
        .login-box input::placeholder {
            color: #888;
        }
        .login-box button {
            width: 100%;
            display: block;
            box-sizing: border-box;
            padding: 12px;
            background: #2196f3;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
            margin-left: 0;
            margin-right: 0;
        }
        .login-box button:hover {
            background: #1976d2;
        }
        .error {
            color: #ff5252;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="icon">
            <!-- Folder SVG Icon -->
            <svg viewBox="0 0 64 64" fill="none">
                <rect x="8" y="20" width="48" height="32" rx="6" fill="#2196f3" stroke="#222" stroke-width="4"/>
                <rect x="16" y="12" width="20" height="16" rx="4" fill="#313841" stroke="#222" stroke-width="4"/>
            </svg>
        </div>
        <h2>Document v2 - RS Pelita Insani</h2>
                <?php if ($error) echo '<div class="error">'.$error.'</div>'; ?>
                <form method="post">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" name="login">Login</button>
                </form>
    </div>
</body>
</html>
