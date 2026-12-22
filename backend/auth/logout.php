<?php
session_start();
session_destroy();

$pesan = urlencode("Anda berhasil logout.");
header("location: ../../frontend/login.php?pesan={$pesan}");
exit();
?>
