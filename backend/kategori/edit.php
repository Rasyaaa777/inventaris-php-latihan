<?php
include "../../config/session.php";
include "../../config/connection.php";

if (isset($_POST["submit"])) {
    $id_kategori   = htmlentities(strip_tags(trim($_POST["id_kategori"])));
    $nama_kategori = htmlentities(strip_tags(trim($_POST["nama_kategori"])));

    if (empty($nama_kategori)) {
        $error = urlencode("Nama kategori tidak boleh kosong!");
        header("location: ../../frontend/kategori/edit.php?id={$id_kategori}&error={$error}");
        exit();
    }

    $id_kategori   = mysqli_real_escape_string($link, $id_kategori);
    $nama_kategori = mysqli_real_escape_string($link, $nama_kategori);

    $query = "UPDATE kategori SET nama_kategori = '$nama_kategori' WHERE id_kategori = '$id_kategori'";
    $result = mysqli_query($link, $query);

    if ($result) {
        $pesan = urlencode("Kategori <b>$nama_kategori</b> berhasil diperbarui!");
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
