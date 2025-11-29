<?php
require "function.php";
$kategori = query("SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#e8f5e9;">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Data Kategori</h2>
        <a href="tambah_kategori.php" class="btn btn-success">Tambah Kategori</a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Nama Kategori</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $i=1; foreach ($kategori as $k): ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($k['nama_kategori']); ?></td>
                        <td>
                            <a href="edit_kategori.php?id=<?= $k['id_kategori']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="hapus_kategori.php?id=<?= $k['id_kategori']; ?>" 
                               onclick="return confirm('Hapus kategori ini?')"
                               class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

            <a href="index.php" class="btn btn-secondary mt-3">Kembali ke Daftar Buku</a>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
