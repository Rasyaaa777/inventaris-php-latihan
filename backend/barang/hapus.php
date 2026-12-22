<?php
include "../../config/session.php";
include "../../config/connection.php";

if (isset($_GET["id"])) {
    $id = htmlentities(strip_tags(trim($_GET["id"])));
    $id = mysqli_real_escape_string($link, $id);

    $id_kategori = "";
    if (isset($_GET["id_kategori"])) {
        $id_kategori = urlencode(trim($_GET["id_kategori"]));
    }

    $query = "DELETE FROM barang WHERE id_barang = '$id'";
    $result = mysqli_query($link, $query);

    if ($result) {
        $pesan = urlencode("Data barang berhasil dihapus!");
        if ($id_kategori !== "") {
            header("location: ../../frontend/barang/index.php?id_kategori={$id_kategori}&pesan={$pesan}");
        } else {
            header("location: ../../frontend/barang/index.php?pesan={$pesan}");
        }
        exit();
    } else {
        die("Query gagal dijalankan: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }
} else {
    header("location: ../../frontend/barang/index.php");
    exit();
}
?>
