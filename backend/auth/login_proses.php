<?php
include "../../config/connection.php";

if (isset($_POST["submit"])) {
    $user = htmlentities(strip_tags(trim($_POST["user"])));
    $pass = trim($_POST["pass"]);

    if (empty($user) || empty($pass)) {
        $error = urlencode("Username dan password wajib diisi!");
        header("location: ../../frontend/login.php?error={$error}");
        exit();
    }

    $user = mysqli_real_escape_string($link, $user);
    $pass_sha1 = sha1($pass);

    $query = "SELECT * FROM username WHERE user = '$user' AND pass = '$pass_sha1'";
    $login = mysqli_query($link, $query);
    $jumlah = mysqli_num_rows($login);

    if ($jumlah == 1) {
        $data = mysqli_fetch_assoc($login);
        session_start();
        $_SESSION["user"] = $data["user"];

        header("location: ../../frontend/kategori/index.php");
        exit();
    } else {
        $error = urlencode("Username atau password salah!");
        header("location: ../../frontend/login.php?error={$error}");
        exit();
    }
} else {
    header("location: ../../frontend/login.php");
    exit();
}
?>
