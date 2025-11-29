<?php
// session_start();

// KONEKSI DATABASE
$conn = mysqli_connect("localhost", "root", "", "simbs");

// Fungsi Query
function query($query)
{
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

// SEARCH BUKU
function search_data($keyword)
{
    $keyword = addslashes($keyword);

    $query = "
        SELECT buku.*, kategori.nama_kategori, `user`.nama 
        FROM buku
        LEFT JOIN kategori ON buku.id_kategori = kategori.id_kategori
        LEFT JOIN `user` ON buku.id_user = `user`.id_user
        WHERE 
            buku.judul LIKE '%$keyword%' OR
            buku.deskripsi LIKE '%$keyword%' OR
            kategori.nama_kategori LIKE '%$keyword%' OR
            `user`.nama LIKE '%$keyword%'
        ORDER BY buku.tanggal_input DESC
    ";

    return query($query);
}

// UPLOAD GAMBAR
function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if ($namaFile == "") return "";

    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $validExt = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $validExt)) {
        echo "<script>alert('Format gambar tidak didukung');</script>";
        return false;
    }

    $namaBaru = time() . "_" . $namaFile;
    move_uploaded_file($tmpName, "img/" . $namaBaru);

    return $namaBaru;
}

// TAMBAH BUKU
function tambah_buku($data)
{
    global $conn;

    $judul = htmlspecialchars($data["judul"]);
    $deskripsi = htmlspecialchars($data["deskripsi"]);
    $harga = $data["harga"];
    $stok = $data["stok"];
    $id_kategori = $data["id_kategori"];
    $id_user = $_SESSION["id_user"];

    $gambar = uploadGambar();

    $query = "INSERT INTO buku (judul, deskripsi, harga, stok, gambar, id_kategori, id_user, tanggal_input)
              VALUES ('$judul', '$deskripsi', '$harga', '$stok', '$gambar', '$id_kategori', '$id_user', NOW())";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// EDIT BUKU
function edit_buku($data)
{
    global $conn;

    $id = $data["id_buku"];
    $judul = htmlspecialchars($data["judul"]);
    $deskripsi = htmlspecialchars($data["deskripsi"]);
    $harga = $data["harga"];
    $stok = $data["stok"];
    $id_kategori = $data["id_kategori"];
    $gambar_lama = $data["gambar_lama"];

    if ($_FILES["gambar"]["name"] != "") {
        if ($gambar_lama != "" && file_exists("img/" . $gambar_lama)) {
            unlink("img/" . $gambar_lama);
        }
        $gambar = uploadGambar();
    } else {
        $gambar = $gambar_lama;
    }

    $query = "UPDATE buku SET 
                judul='$judul',
                deskripsi='$deskripsi',
                harga='$harga',
                stok='$stok',
                gambar='$gambar',
                id_kategori='$id_kategori'
              WHERE id_buku=$id";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// HAPUS BUKU
function hapus_buku($id)
{
    global $conn;

    $data = query("SELECT gambar FROM buku WHERE id_buku=$id");
    if (!empty($data[0]["gambar"])) {
        $file = "img/" . $data[0]["gambar"];
        if (file_exists($file)) unlink($file);
    }

    mysqli_query($conn, "DELETE FROM buku WHERE id_buku=$id");
    return mysqli_affected_rows($conn);
}

// LOGIN USER
function login($email, $password){
    global $conn;

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");

    if(mysqli_num_rows($cek) === 1){
        $row = mysqli_fetch_assoc($cek);

        if(password_verify($password, $row["password"])){

            $_SESSION["id_user"] = $row["id_user"];
            $_SESSION["nama"] = $row["nama"];

            return true;
        }
    }
    return false;
}

// REGISTER USER
function register($data)
{
    global $conn;

    $nama = htmlspecialchars($data["nama"]);
    $email = htmlspecialchars($data["email"]);
    $password = password_hash($data["password"], PASSWORD_DEFAULT);

    $query = "INSERT INTO user (nama, email, password, tanggal_daftar) 
              VALUES ('$nama', '$email', '$password', NOW())";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}
