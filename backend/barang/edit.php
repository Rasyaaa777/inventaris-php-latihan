<?php
include "../../config/session.php";
include "../../config/connection.php";

if (isset($_POST["submit"])) {
    $id_barang   = htmlentities(strip_tags(trim($_POST["id_barang"])));
    $id_kategori = htmlentities(strip_tags(trim($_POST["id_kategori"])));
    $nama_barang = htmlentities(strip_tags(trim($_POST["nama_barang"])));
    $stok        = htmlentities(strip_tags(trim($_POST["stok"])));

    $pesan_error = "";
    if (empty($id_kategori)) {
        $pesan_error .= "Kategori wajib dipilih!<br>";
    }
    if (empty($nama_barang)) {
        $pesan_error .= "Nama barang tidak boleh kosong!<br>";
    }
    if (!is_numeric($stok) || $stok < 0) {
        $pesan_error .= "Stok harus berupa angka (minimal 0)!<br>";
    }

    if ($pesan_error !== "") {
        $error = urlencode($pesan_error);
        header("location: ../../frontend/barang/edit.php?id={$id_barang}&error={$error}");
        exit();
    }

    $id_barang   = mysqli_real_escape_string($link, $id_barang);
    $id_kategori = mysqli_real_escape_string($link, $id_kategori);
    $nama_barang = mysqli_real_escape_string($link, $nama_barang);
    $stok        = (int) $stok;

    $query = "UPDATE barang SET id_kategori = '$id_kategori', nama_barang = '$nama_barang', stok = '$stok' WHERE id_barang = '$id_barang'";
    $result = mysqli_query($link, $query);

    if ($result) {
        $pesan = urlencode("Barang <b>$nama_barang</b> berhasil diperbarui!");
        header("location: ../../frontend/barang/index.php?id_kategori={$id_kategori}&pesan={$pesan}");
        exit();
    } else {
        die("Query gagal dijalankan: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }
} else {
    header("location: ../../frontend/barang/index.php");
    exit();
}
?>
