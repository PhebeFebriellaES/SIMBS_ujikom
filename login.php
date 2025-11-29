<?php
session_start();
require "function.php";

// Jika sudah login, langsung ke index
if (isset($_SESSION["id_user"])) {
    header("Location: index.php");
    exit;
}

// Jika tombol login ditekan
if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    if (login($email, $password)) {
        echo "<script>
                alert('Login berhasil!');
                document.location.href='index.php';
              </script>";
    } else {
        echo "<script>alert('Email atau password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMBS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background:#e8f5e9;
            font-family: Arial;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }
        .login-box {
            width: 420px;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 12px rgba(0,0,0,0.15);
        }
        .btn-login {
            background:#2e7d32;
            color:white;
        }
        .btn-login:hover {
            background:#1b5e20;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h3 class="text-center mb-4">Login SIMBS</h3>

    <form action="" method="POST">

        <div class="mb-3">
            <label class="form-label">Email :</label>
            <input type="email" name="email" class="form-control" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label class="form-label">Password :</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="login" class="btn btn-login w-100">Login</button>

        <p class="mt-3 text-center">
            Belum punya akun?
            <a href="register.php">Register di sini</a>
        </p>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
