<?php
session_start();
require "../config/koneksi.php";

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Update qty atau hapus item dari keranjang
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        foreach ($_POST['qty'] as $id_produk => $qty) {
            $qty = (int) $qty;
            if ($qty <= 0) {
                unset($_SESSION['keranjang'][$id_produk]);
            } else {
                $_SESSION['keranjang'][$id_produk] = $qty;
            }
        }
        header("Location: keranjang.php?status=update");
        exit;
    }

    if (isset($_POST['hapus'])) {
        $id_produk = $_POST['hapus'];
        unset($_SESSION['keranjang'][$id_produk]);
        header("Location: keranjang.php?status=hapus");
        exit;
    }
}

// Ambil detail produk yang ada di keranjang
$items = [];
$total = 0;

if (!empty($_SESSION['keranjang'])) {
    $ids = implode(',', array_map('intval', array_keys($_SESSION['keranjang'])));
    $result = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk IN ($ids)");

    while ($row = mysqli_fetch_assoc($result)) {
        $qty = $_SESSION['keranjang'][$row['id_produk']];
        $subtotal = $qty * $row['harga'];
        $total += $subtotal;

        $items[] = [
            'id_produk'   => $row['id_produk'],
            'nama_produk' => $row['nama_produk'],
            'harga'       => $row['harga'],
            'qty'         => $qty,
            'subtotal'    => $subtotal,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - Toko Kue Kayla</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="stylesheet" href="../assets/toko.css">
</head>
<body>
    <div class="navbar">
        <h1>🍰 Toko Kue Kayla</h1>
        <div class="menu">
            <a href="index.php">Katalog</a>
            <a href="keranjang.php" class="active">Keranjang</a>
            <a href="../index.php">Halaman Admin</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Keranjang Belanja</h2>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'update'): ?>
                <div class="alert alert-success">Keranjang berhasil diperbarui.</div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] == 'hapus'): ?>
                <div class="alert alert-success">Item berhasil dihapus dari keranjang.</div>
            <?php endif; ?>

            <?php if (empty($items)): ?>
                <div class="empty-state">
                    <p>Keranjang kamu masih kosong.</p>
                    <br>
                    <a href="index.php" class="btn btn-primary">Lihat Katalog Produk</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <table>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td>
                                <input type="number" name="qty[<?= $item['id_produk'] ?>]" value="<?= $item['qty'] ?>" min="0" style="width:70px;">
                            </td>
                            <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            <td>
                                <button type="submit" name="hapus" value="<?= $item['id_produk'] ?>" class="btn btn-delete"
                                        onclick="return confirm('Hapus produk ini dari keranjang?')">Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>

                    <button type="submit" name="update" value="1" class="btn btn-secondary">Update Keranjang</button>

                    <div class="total-box">Total: Rp <?= number_format($total, 0, ',', '.') ?></div>
                </form>

                <br>
                <a href="index.php" class="btn btn-secondary">Tambah Produk Lain</a>
                <a href="checkout.php" class="btn btn-primary">Lanjut ke Checkout</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
