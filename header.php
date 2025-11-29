<?php
// header.php
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIMBS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">SIMBS</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Buku</a></li>
        <li class="nav-item"><a class="nav-link" href="kategori.php">Kategori</a></li>
      </ul>
      <ul class="navbar-nav ms-auto">
      <?php if(isset($_SESSION['username'])): ?>
        <li class="nav-item me-2"><a class="nav-link" href="#"><i class="bi bi-person-circle"></i> <?=htmlspecialchars($_SESSION['username'])?></a></li>
        <li class="nav-item"><a class="btn btn-outline-secondary" href="logout.php">Logout</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="btn btn-primary me-2" href="login.php">Login</a></li>
        <li class="nav-item"><a class="btn btn-outline-primary" href="register.php">Register</a></li>
      <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-4">
