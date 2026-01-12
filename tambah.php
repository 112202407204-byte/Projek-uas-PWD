<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO menu VALUES (
        '',
        '$_POST[nama]',
        '$_POST[kategori]',
        '$_POST[harga]',
        '$_POST[stok]',
        '$_POST[status]'
    )");
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page-center">
    <div class="card-form">
        <h2>Tambah Menu Restoran</h2>

        <form method="post">
            <label>Nama Menu</label>
            <input type="text" name="nama" placeholder="Contoh: Ayam Grill BBQ" required>

            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Snack">Snack</option>
                <option value="Dessert">Dessert</option>
            </select>

            <label>Harga</label>
            <input type="number" name="harga" placeholder="Contoh: 25000" required>

            <label>Stok</label>
            <input type="number" name="stok" placeholder="Contoh: 10" required>

            <label>Status</label>
            <select name="status" required>
                <option value="Tersedia">Tersedia</option>
                <option value="Habis">Habis</option>
            </select>

            <button type="submit" name="simpan">Simpan Menu</button>
        </form>
    </div>
</div>

</body>
</html>