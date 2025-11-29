<?php
session_start();
if (!isset($_SESSION["id_user"])) {
    header("Location: login.php");
    exit;
}

// session_start();
// var_dump($_SESSION);
// exit;

require "function.php";

// Query default: tampilkan berdasarkan tanggal terbaru (JOIN kategori + user untuk nama input)
$query_data = "
    SELECT buku.*, kategori.nama_kategori, `user`.nama 
    FROM buku
    LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
    LEFT JOIN `user` ON buku.id_user = `user`.id_user
    ORDER BY buku.tanggal_input DESC
";

// Tombol cari
if (isset($_POST["cari"])) {
    $produk = search_data($_POST["keyword"]);
} else {
    $produk = query($query_data);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Buku - SIMBS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #54a55bff; font-family: Arial, sans-serif; padding-bottom: 60px; }
        .topbar { background: #f8faf8; }
        h2 { color: white; }
        table th { background:#43a047; color:black; padding:10px; }
        table td { background:white; vertical-align: middle; }
        .btn-custom { padding:6px 12px; border-radius:6px; text-decoration:none; }
        .add { background:#2e7d32; color:#fff; }
        .edit { background:#0277bd; color:#fff; }
        .hapus { background:#c62828; color:#fff; }
        .gambar-produk { width:70px; height:70px; object-fit:cover; border-radius:6px; border:1px solid #ddd; }
        .card-search { background: transparent; border: none; }
    </style>
</head>
<body>

<!-- NAV -->
<div class="container-fluid topbar shadow-sm py-3">
    <div class="container d-flex align-items-center">
        <div class="me-auto">
            <a class="h4 text-decoration-none text-dark" href="index.php">Sistem Informasi Manajemen Buku Sederhana</a>
        </div>
        <div class="me-4 d-none d-md-block">
            <a class="text-dark me-3 text-decoration-none" href="index.php">Home</a>
            <a class="text-dark me-3 text-decoration-none" href="kategori.php">Kategori</a>
        </div>
        <div class="text-end">
            <i class="bi bi-search me-2"></i>
            <span class="me-2"><?= isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'User' ?></span>
            <a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
        </div>
    </div>
</div>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Buku</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Buku</li>
            </ol>
        </nav>
    </div>

    <div class="row mb-3">
        <div class="col-md-3">
            <a href="tambah_buku.php" class="btn add btn-custom">Tambah Buku</a>
        </div>
        <div class="col-md-5 ms-auto">
            <form action="" method="post" class="d-flex card-search">
                <input class="form-control me-2" type="text" name="keyword" placeholder="Cari buku, kategori, atau nama user..." autocomplete="off">
                <button class="btn btn-primary" type="submit" name="cari"><i class="bi bi-search"></i> Cari</button>
            </form>
        </div>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:60px">No.</th>
                    <th style="width:90px">ID Buku</th>
                    <th>Judul</th>
                    <th style="min-width:240px">Deskripsi</th>
                    <th style="width:120px">Harga</th>
                    <th style="width:80px">Stok</th>
                    <th style="width:100px">Gambar</th>
                    <th style="width:130px">Kategori</th>
                    <th style="width:90px">ID User</th>
                    <th style="width:160px">Nama User</th>
                    <th style="width:120px">Tanggal Input</th>
                    <th style="width:140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php if (empty($produk)): ?>
                    <tr>
                        <td colspan="12" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produk as $row): ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= htmlspecialchars($row['id_buku']) ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td style="max-width:300px; white-space:pre-wrap;"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></td>
                            <td>Rp. <?= number_format((int)$row['harga'], 0, ',', '.') ?></td>
                            <td><?= htmlspecialchars($row['stok']) ?></td>
                            <td>
                                <?php if (!empty($row['gambar']) && file_exists('img/' . $row['gambar'])): ?>
                                    <img src="img/<?= htmlspecialchars($row['gambar']) ?>" alt="gambar" class="gambar-produk">
                                <?php else: ?>
                                    <div class="text-muted small">No image</div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['id_user'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                            <td><?= !empty($row['tanggal_input']) ? date('d-m-Y', strtotime($row['tanggal_input'])) : '-' ?></td>
                            <td>
                                <a href="edit_buku.php?id=<?= $row['id_buku'] ?>" class="btn edit btn-sm btn-custom me-1">Edit</a>
                                <a href="hapus_buku.php?id=<?= $row['id_buku'] ?>" class="btn hapus btn-sm btn-custom"
                                   onclick="return confirm('Yakin ingin menghapus buku <?= htmlspecialchars(addslashes($row['judul'])) ?>?');">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        <?php $i++; endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
