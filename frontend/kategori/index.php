<?php
include "../../config/session.php";
include "../../config/connection.php";

$query = "SELECT kategori.id_kategori, kategori.nama_kategori, COUNT(barang.id_barang) AS jumlah_jenis
          FROM kategori
          LEFT JOIN barang ON kategori.id_kategori = barang.id_kategori
          GROUP BY kategori.id_kategori, kategori.nama_kategori
          ORDER BY kategori.id_kategori ASC";
$hasil = mysqli_query($link, $query);
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kategori - Inventaris</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="card">
        <div class="menu-bar">
            <div class="menu-links">
                <a href="../kategori/index.php" class="menu-item active">Pilih Kategori</a>
                <a href="../barang/index.php" class="menu-item">Semua Barang</a>
            </div>
            <a href="../../backend/auth/logout.php" class="btn btn-logout">Logout (<?php echo $_SESSION["user"]; ?>)</a>
        </div>

        <div class="header-section">
            <h2>Pilih Kategori Barang</h2>
            <a href="tambah.php" class="btn btn-tambah">+ Tambah Kategori</a>
        </div>

        <?php if (isset($_GET["pesan"])) : ?>
            <div class="pesan"><?php echo $_GET["pesan"]; ?></div>
        <?php endif; ?>

        <table class="tabel-data">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th class="text-center" style="width: 140px;">Jumlah Jenis</th>
                    <th class="text-center" style="width: 260px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($hasil) == 0) : ?>
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kategori.</td>
                </tr>
                <?php endif; ?>

                <?php while ($data = mysqli_fetch_assoc($hasil)) : ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><b><?php echo $data["nama_kategori"]; ?></b></td>
                    <td class="text-center"><span class="badge"><?php echo $data["jumlah_jenis"]; ?> jenis</span></td>
                    <td class="text-center">
                        <a href="../barang/index.php?id_kategori=<?php echo $data['id_kategori']; ?>" class="btn-action btn-lihat">Lihat Barang &rarr;</a>
                        <a href="edit.php?id=<?php echo $data['id_kategori']; ?>" class="btn-action btn-edit">Edit</a>
                        <a href="../../backend/kategori/hapus.php?id=<?php echo $data['id_kategori']; ?>" class="btn-action btn-hapus" onclick="return confirm('Yakin ingin menghapus kategori ini beserta semua barang di dalamnya?')">Hapus</a>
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
