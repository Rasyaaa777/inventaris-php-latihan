<?php
include "../../config/session.php";
include "../../config/connection.php";

if (!isset($_GET["id"])) {
    header("location: index.php");
    exit();
}

$id = mysqli_real_escape_string($link, $_GET["id"]);
$query = "SELECT * FROM barang WHERE id_barang = '$id'";
$hasil = mysqli_query($link, $query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    header("location: index.php");
    exit();
}

// Ambil semua data kategori untuk dropdown
$query_kat = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$hasil_kat = mysqli_query($link, $query_kat);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="card-form">
        <h2 class="form-title">Edit Barang</h2>

        <?php if (isset($_GET["error"])) : ?>
            <div class="error"><?php echo $_GET["error"]; ?></div>
        <?php endif; ?>

        <form method="post" action="../../backend/barang/edit.php">
            <input type="hidden" name="id_barang" value="<?php echo $data['id_barang']; ?>">

            <div class="form-group">
                <label for="id_kategori">Kategori Barang :</label>
                <select name="id_kategori" id="id_kategori" class="form-control" required>
                    <?php while ($kat = mysqli_fetch_assoc($hasil_kat)) : ?>
                        <option value="<?php echo $kat['id_kategori']; ?>" <?php echo ($kat['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                            <?php echo $kat["nama_kategori"]; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nama_barang">Nama Barang :</label>
                <input type="text" name="nama_barang" id="nama_barang" class="form-control" value="<?php echo $data['nama_barang']; ?>" required>
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok :</label>
                <input type="number" name="stok" id="stok" class="form-control" value="<?php echo $data['stok']; ?>" min="0" required>
            </div>

            <div class="form-actions">
                <input type="submit" name="submit" value="Simpan Perubahan" class="btn-simpan">
                <a href="index.php?id_kategori=<?php echo $data['id_kategori']; ?>" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
<?php
mysqli_free_result($hasil);
mysqli_free_result($hasil_kat);
mysqli_close($link);
?>
