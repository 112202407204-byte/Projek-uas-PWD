<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Menu Restoran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>📋 Daftar Menu Restoran</h2>

    <a href="tambah.php" class="tambah">+ Tambah Menu</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM menu");
        while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['nama_menu']; ?></td>
            <td><?= $data['kategori']; ?></td>
            <td>Rp <?= number_format($data['harga'], 0, ',', '.'); ?></td>
            <td><?= $data['stok']; ?></td>

            <!-- STATUS BADGE -->
            <td>
                <?php if ($data['status'] == 'Tersedia') { ?>
                    <span class="status-tersedia">Tersedia</span>
                <?php } else { ?>
                    <span class="status-habis">Habis</span>
                <?php } ?>
            </td>

            <td>
                <a href="edit.php?id=<?= $data['id_menu']; ?>" class="edit">Edit</a>
                <a href="hapus.php?id=<?= $data['id_menu']; ?>" 
                   class="hapus"
                   onclick="return confirm('Yakin ingin menghapus menu ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
