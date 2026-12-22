<?php
include "../../config/session.php";
include "../../config/connection.php";

// Ambil daftar kategori untuk pilihan dropdown <select>
$query_kat = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$hasil_kat = mysqli_query($link, $query_kat);

// Tangkap id_kategori jika user datang dari kategori tertentu
$id_kategori_awal = "";
if (isset($_GET["id_kategori"])) {
    $id_kategori_awal = $_GET["id_kategori"];
}

$link_batal = "index.php";
if ($id_kategori_awal !== "") {
    $link_batal = "index.php?id_kategori=" . urlencode($id_kategori_awal);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="card-form">
        <h2 class="form-title">Tambah Barang</h2>

        <?php if (isset($_GET["error"])) : ?>
            <div class="error"><?php echo $_GET["error"]; ?></div>
        <?php endif; ?>

        <form method="post" action="../../backend/barang/tambah.php">
            <div class="form-group">
                <label for="id_kategori">Kategori Barang :</label>
                <select name="id_kategori" id="id_kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($kat = mysqli_fetch_assoc($hasil_kat)) : ?>
                        <option value="<?php echo $kat['id_kategori']; ?>" <?php echo ($kat['id_kategori'] == $id_kategori_awal) ? 'selected' : ''; ?>>
                            <?php echo $kat["nama_kategori"]; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="nama_barang">Nama Barang :</label>
                <input type="text" name="nama_barang" id="nama_barang" class="form-control" placeholder="Contoh: Proyektor Epson" required>
            </div>

            <div class="form-group">
                <label for="stok">Jumlah Stok :</label>
                <input type="number" name="stok" id="stok" class="form-control" placeholder="Contoh: 10" min="0" required>
            </div>

            <div class="form-actions">
                <input type="submit" name="submit" value="Simpan" class="btn-simpan">
                <a href="<?php echo $link_batal; ?>" class="btn-batal">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
<?php
mysqli_free_result($hasil_kat);
mysqli_close($link);
?>
