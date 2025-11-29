<?php
session_start();
require "function.php";

$id = $_GET["id"];

// ambil data buku berdasarkan id
$buku = query("
    SELECT * FROM buku 
    WHERE id_buku = $id
")[0];

// ambil kategori untuk dropdown
$kategori = query("SELECT * FROM kategori");

// proses update data
if (isset($_POST["submit"])) {

    if (edit_buku($_POST) > 0) {
        echo "<script>
                alert('Data buku berhasil diubah!');
                document.location.href='index.php';
              </script>";
    } else {
        echo "<script>alert('Tidak ada perubahan data.');</script>";
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#e8f5e9;">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Buku</h4>
        </div>

        <div class="card-body">

            <form action="" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                <input type="hidden" name="gambar_lama" value="<?= $buku['gambar']; ?>">

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" 
                           value="<?= htmlspecialchars($buku['judul']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" required><?= htmlspecialchars($buku['deskripsi']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" 
                           value="<?= $buku['harga']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" 
                           value="<?= $buku['stok']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-control" required>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k['id_kategori']; ?>" 
                                <?= ($buku['id_kategori'] == $k['id_kategori']) ? 'selected' : '' ?>>
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label> <br>

                    <?php if ($buku["gambar"]): ?>
                        <img src="img/<?= $buku['gambar']; ?>" 
                             alt="gambar" width="120" class="mb-2 border">
                        <br>
                    <?php endif; ?>

                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>