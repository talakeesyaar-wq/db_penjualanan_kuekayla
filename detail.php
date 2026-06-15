<?php
require "../config/koneksi.php";

$id_transaksi = $_GET['id'];

// Ambil data transaksi & pelanggan
$query_transaksi = mysqli_query($conn, "
    SELECT t.*, p.nama_pelanggan
    FROM transaksi t
    LEFT JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
    WHERE t.id_transaksi = '$id_transaksi'
");
$transaksi = mysqli_fetch_assoc($query_transaksi);

if (!$transaksi) {
    echo "Transaksi tidak ditemukan.";
    exit;
}

// Tambah item produk ke transaksi ini
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produk = mysqli_real_escape_string($conn, $_POST['id_produk']);
    $qty       = mysqli_real_escape_string($conn, $_POST['qty']);

    mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, qty) VALUES ('$id_transaksi', '$id_produk', '$qty')");

    header("Location: detail.php?id=$id_transaksi&status=edit");
    exit;
}

// Ambil detail item produk pada transaksi ini
$detail = mysqli_query($conn, "
    SELECT dt.id_detail, dt.qty, pr.nama_produk, pr.harga, (dt.qty * pr.harga) AS subtotal
    FROM detail_transaksi dt
    JOIN produk pr ON pr.id_produk = dt.id_produk
    WHERE dt.id_transaksi = '$id_transaksi'
");

// Hitung total keseluruhan
$total_query = mysqli_query($conn, "
    SELECT COALESCE(SUM(dt.qty * pr.harga), 0) AS total
    FROM detail_transaksi dt
    JOIN produk pr ON pr.id_produk = dt.id_produk
    WHERE dt.id_transaksi = '$id_transaksi'
");
$total = mysqli_fetch_assoc($total_query)['total'];

// Ambil daftar produk untuk dropdown tambah item
$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama_produk ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Transaksi - Kue Kayla</title>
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
            <h2>Detail Transaksi #<?= $transaksi['id_transaksi'] ?></h2>
            <p><strong>Pelanggan:</strong> <?= htmlspecialchars($transaksi['nama_pelanggan'] ?? '-') ?></p>
            <p><strong>Tanggal:</strong> <?= $transaksi['tanggal'] ?></p>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'edit'): ?>
                <div class="alert alert-success">Item produk berhasil ditambahkan.</div>
            <?php endif; ?>

            <table style="margin-top:15px;">
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($d = mysqli_fetch_assoc($detail)): ?>
                <tr>
                    <td><?= htmlspecialchars($d['nama_produk']) ?></td>
                    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                    <td><?= $d['qty'] ?></td>
                    <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                    <td>
                        <a href="hapus_detail.php?id_detail=<?= $d['id_detail'] ?>&id_transaksi=<?= $id_transaksi ?>"
                           class="btn btn-delete" onclick="return confirm('Hapus item ini dari transaksi?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>

            <div class="total-box" style="margin-top:10px;">Total: Rp <?= number_format($total, 0, ',', '.') ?></div>
        </div>

        <div class="card">
            <h2>Tambah Item Produk</h2>
            <form method="POST">
                <div class="detail-row">
                    <div class="form-group">
                        <label>Produk</label>
                        <select name="id_produk" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php while ($p = mysqli_fetch_assoc($produk)): ?>
                                <option value="<?= $p['id_produk'] ?>">
                                    <?= htmlspecialchars($p['nama_produk']) ?> (Rp <?= number_format($p['harga'], 0, ',', '.') ?>)
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group" style="max-width:120px;">
                        <label>Qty</label>
                        <input type="number" name="qty" min="1" value="1" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
            <a href="index.php" class="btn btn-secondary">Kembali ke Daftar Transaksi</a>
        </div>
    </div>
</body>
</html>
