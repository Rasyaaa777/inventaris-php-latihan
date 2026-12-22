<?php
include "../../config/session.php";
include "../../config/connection.php";

if (!isset($_GET["id"])) {
    header("location: index.php");
    exit();
}

$id = mysqli_real_escape_string($link, $_GET["id"]);
$query = "SELECT * FROM kategori WHERE id_kategori = '$id'";
$hasil = mysqli_query($link, $query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    header("location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="card-form">
        <h2 class="form-title">Edit Kategori</h2>

        <?php if (isset($_GET["error"])) : ?>
            <div class="error"><?php echo $_GET["error"]; ?></div>
        <?php endif; ?>

        <form method="post" action="../../backend/kategori/edit.php">
            <input type="hidden" name="id_kategori" value="<?php echo $data['id_kategori']; ?>">

            <div class="form-group">
                <label for="nama_kategori">Nama Kategori :</label>
                <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" value="<?php echo $data['nama_kategori']; ?>" required>
            </div>

            <div class="form-actions">
                <input type="submit" name="submit" value="Simpan Perubahan" class="btn-simpan">
                <a href="index.php" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
<?php
mysqli_free_result($hasil);
mysqli_close($link);
?>
