<?php
require "function.php";

$id = $_GET["id"];

// Ambil data kategori berdasarkan ID
$kategori = query("SELECT * FROM kategori WHERE id_kategori = $id")[0];

if (isset($_POST["submit"])) {
    $nama = htmlspecialchars($_POST["nama_kategori"]);

    $query = "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori=$id";
    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {
        echo "<script>alert('Kategori berhasil diubah'); document.location.href='kategori.php';</script>";
    } else {
        echo "<script>alert('Tidak ada perubahan.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#e8f5e9;">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Kategori</h4>
        </div>

        <div class="card-body">

            <form action="" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" 
                           value="<?= htmlspecialchars($kategori['nama_kategori']); ?>" required>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="kategori.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
