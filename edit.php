<?php
require "../config/koneksi.php";

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);

    $query = "UPDATE produk SET nama_produk = '$nama', harga = '$harga' WHERE id_produk = '$id'";
    mysqli_query($conn, $query);

    header("Location: index.php?status=edit");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = '$id'");
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    echo "Produk tidak ditemukan.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Kue Kayla</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="navbar">
        <h1>🍰 Penjualan Kue Kayla</h1>
        <div class="menu">
            <a href="../index.php">Dashboard</a>
            <a href="index.php" class="active">Produk</a>
            <a href="../pelanggan/index.php">Pelanggan</a>
            <a href="../transaksi/index.php">Transaksi</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Edit Produk</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" step="0.01" name="harga" value="<?= $produk['harga'] ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>
