<?php
require "function.php";

$id = $_GET["id"];

// Hapus kategori
$query = "DELETE FROM kategori WHERE id_kategori = $id";
mysqli_query($conn, $query);

if (mysqli_affected_rows($conn) > 0) {
    echo "<script>
            alert('Kategori berhasil dihapus');
            document.location.href='kategori.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus kategori');
            document.location.href='kategori.php';
          </script>";
}
?>