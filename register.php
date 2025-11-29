<?php
session_start();
require "function.php";

// Jika sudah login → tidak boleh register lagi
if (isset($_SESSION["id_user"])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["register"])) {
    if (register($_POST) > 0) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                document.location.href='login.php';
              </script>";
    } else {
        echo "<script>alert('Registrasi gagal!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - SIMBS</title>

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
        .register-box {
            width: 450px;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 12px rgba(0,0,0,0.15);
        }
        .btn-register {
            background:#2e7d32;
            color:white;
        }
        .btn-register:hover {
            background:#1b5e20;
        }
    </style>
</head>

<body>

<div class="register-box">

    <h3 class="text-center mb-4">Register Akun SIMBS</h3>

    <form action="" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama :</label>
            <input type="text" name="nama" class="form-control" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label class="form-label">Email :</label>
            <input type="email" name="email" class="form-control" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label class="form-label">Password :</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" name="register" class="btn btn-register w-100">Register</button>

        <p class="mt-3 text-center">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </p>

    </form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
