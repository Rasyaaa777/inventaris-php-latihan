<?php
include "../../config/session.php";
include "../../config/connection.php";

$id_kategori_pilih = "";
$judul_halaman = "Semua Barang Inventaris";

// Cek apakah user memilih kategori tertentu dari halaman kategori
if (isset($_GET["id_kategori"]) && $_GET["id_kategori"] !== "") {
    $id_kategori_pilih = mysqli_real_escape_string($link, $_GET["id_kategori"]);

    // Ambil nama kategori untuk judul halaman
    $q_kat = mysqli_query($link, "SELECT * FROM kategori WHERE id_kategori = '$id_kategori_pilih'");
    $data_kat = mysqli_fetch_assoc($q_kat);

    if ($data_kat) {
        $judul_halaman = "Barang Kategori: " . $data_kat["nama_kategori"];
    }

    // Query JOIN barang dan kategori sesuai kategori yang dipilih
    $query = "SELECT barang.*, kategori.nama_kategori 
              FROM barang 
              JOIN kategori ON barang.id_kategori = kategori.id_kategori 
              WHERE barang.id_kategori = '$id_kategori_pilih' 
              ORDER BY barang.id_barang ASC";
} else {
    // Jika membuka menu Semua Barang (tanpa filter kategori)
    $query = "SELECT barang.*, kategori.nama_kategori 
              FROM barang 
              JOIN kategori ON barang.id_kategori = kategori.id_kategori 
              ORDER BY barang.id_barang ASC";
}

$hasil = mysqli_query($link, $query);
$no = 1;

// Siapkan link tambah agar otomatis memilih kategori yang sedang dibuka
$link_tambah = "tambah.php";
if ($id_kategori_pilih !== "") {
    $link_tambah = "tambah.php?id_kategori=" . $id_kategori_pilih;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul_halaman; ?> - Inventaris</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="card">
        <div class="menu-bar">
            <div class="menu-links">
                <a href="../kategori/index.php" class="menu-item">&larr; Pilih Kategori</a>
                <a href="../barang/index.php" class="menu-item <?php echo ($id_kategori_pilih === '') ? 'active' : ''; ?>">Semua Barang</a>
            </div>
            <a href="../../backend/auth/logout.php" class="btn btn-logout">Logout (<?php echo $_SESSION["user"]; ?>)</a>
        </div>

        <div class="header-section">
            <h2><?php echo $judul_halaman; ?></h2>
            <a href="<?php echo $link_tambah; ?>" class="btn btn-tambah">+ Tambah Barang</a>
        </div>

        <?php if (isset($_GET["pesan"])) : ?>
            <div class="pesan"><?php echo $_GET["pesan"]; ?></div>
        <?php endif; ?>

        <table class="tabel-data">
            <thead>
                <tr>
                    <th class="text-center" style="width: 55px;">No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-center" style="width: 100px;">Stok</th>
                    <th class="text-center" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil) == 0) : ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada barang pada kategori ini.</td>
                </tr>
                <?php endif; ?>

                <?php while ($data = mysqli_fetch_assoc($hasil)) : ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo $data["nama_barang"]; ?></td>
                    <td><?php echo $data["nama_kategori"]; ?></td>
                    <td class="text-center"><span class="badge"><?php echo $data["stok"]; ?> unit</span></td>
                    <td class="text-center">
                        <a href="edit.php?id=<?php echo $data['id_barang']; ?>" class="btn-action btn-edit">Edit</a>
                        <a href="../../backend/barang/hapus.php?id=<?php echo $data['id_barang']; ?>&id_kategori=<?php echo $id_kategori_pilih; ?>" class="btn-action btn-hapus" onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
mysqli_free_result($hasil);
mysqli_close($link);
?>
