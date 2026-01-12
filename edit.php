<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM menu WHERE id_menu='$id'"));

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE menu SET
        nama_menu = '$_POST[nama]',
        kategori  = '$_POST[kategori]',
        harga     = '$_POST[harga]',
        stok      = '$_POST[stok]',
        status    = '$_POST[status]'
        WHERE id_menu = '$id'
    ");
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-center">
    <div class="card-form">
        <h2>Edit Menu Restoran</h2>

        <form method="post">
            <label>Nama Menu</label>
            <input type="text" name="nama" value="<?= $data['nama_menu']; ?>" placeholder="Contoh: Ayam Grill BBQ" required>

            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Makanan" <?= $data['kategori']=='Makanan'?'selected':''; ?>>Makanan</option>
                <option value="Minuman" <?= $data['kategori']=='Minuman'?'selected':''; ?>>Minuman</option>
                <option value="Snack" <?= $data['kategori']=='Snack'?'selected':''; ?>>Snack</option>
                <option value="Dessert" <?= $data['kategori']=='Dessert'?'selected':''; ?>>Dessert</option>
            </select>

            <label>Harga</label> 
            <input type="number" name="harga" value="<?= $data['harga']; ?>" placeholder="Contoh: 25000" required>

            <label>Stok</label>
            <input type="number" name="stok" value="<?= $data['stok']; ?>" placeholder="Contoh: 10" required>

            <label>Status</label>
            <select name="status" required>
                <option value="Tersedia" <?= $data['status']=='Tersedia'?'selected':''; ?>>Tersedia</option>
                <option value="Habis" <?= $data['status']=='Habis'?'selected':''; ?>>Habis</option>
            </select>

            <button type="submit" name="update">Update Menu</button>
        </form>
    </div>
</div>

</body>
</html>