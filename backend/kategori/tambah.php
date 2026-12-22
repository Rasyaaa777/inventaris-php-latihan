<?php
include "../../config/session.php";
include "../../config/connection.php";

if (isset($_POST["submit"])) {
    $nama_kategori = htmlentities(strip_tags(trim($_POST["nama_kategori"])));

    if (empty($nama_kategori)) {
        $error = urlencode("Nama kategori tidak boleh kosong!");
        header("location: ../../frontend/kategori/tambah.php?error={$error}");
        exit();
    }

    $nama_kategori = mysqli_real_escape_string($link, $nama_kategori);
    $query = "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')";
    $result = mysqli_query($link, $query);

    if ($result) {
        $pesan = urlencode("Kategori <b>$nama_kategori</b> berhasil ditambahkan!");
        header("location: ../../frontend/kategori/index.php?pesan={$pesan}");
        exit();
    } else {
        die("Query gagal dijalankan: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }
} else {
    header("location: ../../frontend/kategori/index.php");
    exit();
}
?>
