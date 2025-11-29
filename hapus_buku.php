<?php
require "function.php";

$id = $_GET["id"];

// Ambil data gambar dulu
$data = query("SELECT gambar FROM buku WHERE id_buku = $id");

if (!empty($data[0]["gambar"])) {
    $file = "uploads/" . $data[0]["gambar"];
    if (file_exists($file)) {
        unlink($file); // hapus file gambar
    }
}

// Hapus data buku
mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");

if (mysqli_affected_rows($conn) > 0) {
    echo "<script>
            alert('Buku berhasil dihapus');
            document.location.href='index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus buku');
            document.location.href='index.php';
          </script>";
}
?>