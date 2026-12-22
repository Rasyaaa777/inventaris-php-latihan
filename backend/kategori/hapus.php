<?php
include "../../config/session.php";
include "../../config/connection.php";

if (isset($_GET["id"])) {
    $id = htmlentities(strip_tags(trim($_GET["id"])));
    $id = mysqli_real_escape_string($link, $id);

    $query = "DELETE FROM kategori WHERE id_kategori = '$id'";
    $result = mysqli_query($link, $query);

    if ($result) {
        $pesan = urlencode("Data kategori berhasil dihapus!");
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
