<?php
session_start();
if (isset($_SESSION["user"])) {
    header("location: kategori/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Inventaris</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="card-form">
        <h2 class="form-title">Login Inventaris</h2>

        <?php if (isset($_GET["pesan"])) : ?>
            <div class="pesan"><?php echo htmlspecialchars($_GET["pesan"]); ?></div>
        <?php endif; ?>

        <?php if (isset($_GET["error"])) : ?>
            <div class="error"><?php echo htmlspecialchars($_GET["error"]); ?></div>
        <?php endif; ?>

        <form method="post" action="../backend/auth/login_proses.php">
            <div class="form-group">
                <label for="user">Username :</label>
                <input type="text" name="user" id="user" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label for="pass">Password :</label>
                <input type="password" name="pass" id="pass" class="form-control" placeholder="Masukkan password" required>
            </div>

            <div class="form-actions">
                <input type="submit" name="submit" value="Login" class="btn-simpan">
            </div>
        </form>
    </div>
</body>
</html>
