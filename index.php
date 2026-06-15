<?php
require "../config/koneksi.php";

$query = "
    SELECT t.id_transaksi, t.tanggal, p.nama_pelanggan,
           COALESCE(SUM(dt.qty * pr.harga), 0) AS total
    FROM transaksi t
    LEFT JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
    LEFT JOIN detail_transaksi dt ON dt.id_transaksi = t.id_transaksi
    LEFT JOIN produk pr ON pr.id_produk = dt.id_produk
    GROUP BY t.id_transaksi, t.tanggal, p.nama_pelanggan
    ORDER BY t.id_transaksi ASC
";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Transaksi - Kue Kayla</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <div class="navbar">
        <h1>🍰 Penjualan Kue Kayla</h1>
        <div class="menu">
            <a href="../index.php">Dashboard</a>
            <a href="../produk/index.php">Produk</a>
            <a href="../pelanggan/index.php">Pelanggan</a>
            <a href="index.php" class="active">Transaksi</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Data Transaksi</h2>

            <?php if (isset($_GET['status'])): ?>
                <div class="alert alert-success">
                    <?php
                    if ($_GET['status'] == 'tambah') echo "Transaksi berhasil ditambahkan.";
                    if ($_GET['status'] == 'hapus') echo "Transaksi berhasil dihapus.";
                    if ($_GET['status'] == 'edit') echo "Detail transaksi berhasil diperbarui.";
                    ?>
                </div>
            <?php endif; ?>

            <div class="top-action">
                <a href="tambah.php" class="btn btn-primary">+ Tambah Transaksi</a>
            </div>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id_transaksi'] ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?></td>
                    <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td>
                        <a href="detail.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-edit">Detail</a>
                        <a href="hapus.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-delete"
                           onclick="return confirm('Yakin ingin menghapus transaksi ini beserta detailnya?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
