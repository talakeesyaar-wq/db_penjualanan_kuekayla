<?php
require "../config/koneksi.php";

$id_transaksi = $_GET['id'] ?? null;

if (!$id_transaksi) {
    header("Location: index.php");
    exit;
}

// Ambil data transaksi
$query_transaksi = mysqli_query($conn, "
    SELECT t.*, p.nama_pelanggan, p.alamat, p.no_hp
    FROM transaksi t
    LEFT JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
    WHERE t.id_transaksi = '$id_transaksi'
");
$transaksi = mysqli_fetch_assoc($query_transaksi);

if (!$transaksi) {
    echo "Pesanan tidak ditemukan.";
    exit;
}

// Ambil detail item
$detail = mysqli_query($conn, "
    SELECT dt.qty, pr.nama_produk, pr.harga, (dt.qty * pr.harga) AS subtotal
    FROM detail_transaksi dt
    JOIN produk pr ON pr.id_produk = dt.id_produk
    WHERE dt.id_transaksi = '$id_transaksi'
");

$total_query = mysqli_query($conn, "
    SELECT COALESCE(SUM(dt.qty * pr.harga), 0) AS total
    FROM detail_transaksi dt
    JOIN produk pr ON pr.id_produk = dt.id_produk
    WHERE dt.id_transaksi = '$id_transaksi'
");
$total = mysqli_fetch_assoc($total_query)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Berhasil - Toko Kue Kayla</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/toko.css">
</head>
<body>
    <div class="navbar">
        <h1>🍰 Toko Kue Kayla</h1>
        <div class="menu">
            <a href="index.php">Katalog</a>
            <a href="keranjang.php">Keranjang</a>
            <a href="../index.php">Halaman Admin</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>✅ Pesanan Berhasil Dibuat!</h2>
            <p>Terima kasih, <strong><?= htmlspecialchars($transaksi['nama_pelanggan']) ?></strong>. Pesanan kamu dengan
               nomor <strong>#<?= $transaksi['id_transaksi'] ?></strong> telah kami terima pada tanggal
               <strong><?= $transaksi['tanggal'] ?></strong>.</p>
        </div>

        <div class="card order-summary">
            <h2>Detail Pesanan</h2>
            <table>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
                <?php while ($d = mysqli_fetch_assoc($detail)): ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama_produk']) ?></td>
                    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td><?= $d['qty'] ?></td>
                    <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
            <div class="total-box">Total: Rp <?= number_format($total, 0, ',', '.') ?></div>
        </div>

        <div class="card">
            <h2>Data Penerima</h2>
            <p><strong>Nama:</strong> <?= htmlspecialchars($transaksi['nama_pelanggan']) ?></p>
            <p><strong>Alamat:</strong> <?= htmlspecialchars($transaksi['alamat']) ?></p>
            <p><strong>No. HP:</strong> <?= htmlspecialchars($transaksi['no_hp']) ?></p>
        </div>

        <a href="index.php" class="btn btn-primary">Belanja Lagi</a>
    </div>
</body>
</html>
