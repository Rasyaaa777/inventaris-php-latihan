<?php
include "../../config/session.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="card-form">
        <h2 class="form-title">Tambah Kategori</h2>

        <?php if (isset($_GET["error"])) : ?>
            <div class="error"><?php echo $_GET["error"]; ?></div>
        <?php endif; ?>

        <form method="post" action="../../backend/kategori/tambah.php">
            <div class="form-group">
                <label for="nama_kategori">Nama Kategori :</label>
                <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" placeholder="Contoh: Elektronik" required>
            </div>

            <div class="form-actions">
                <input type="submit" name="submit" value="Simpan" class="btn-simpan">
                <a href="index.php" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
