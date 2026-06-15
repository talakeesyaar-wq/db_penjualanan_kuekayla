<?php
session_start();
require "../config/koneksi.php";

if (empty($_SESSION['keranjang'])) {
    header("Location: keranjang.php");
    exit;
}

// Ambil detail produk di keranjang
$ids = implode(',', array_map('intval', array_keys($_SESSION['keranjang'])));
$result = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk IN ($ids)");

$items = [];
$total = 0;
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

$error = '';

// Proses pemesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama   = trim($_POST['nama_pelanggan']);
    $alamat = trim($_POST['alamat']);
    $no_hp  = trim($_POST['no_hp']);
    $tanggal = date('Y-m-d');

    if ($nama == '' || $alamat == '' || $no_hp == '') {
        $error = "Semua data wajib diisi.";
    } else {
        $nama_e   = mysqli_real_escape_string($conn, $nama);
        $alamat_e = mysqli_real_escape_string($conn, $alamat);
        $no_hp_e  = mysqli_real_escape_string($conn, $no_hp);

        // Cek apakah nomor HP sudah pernah terdaftar sebagai pelanggan
        $cek = mysqli_query($conn, "SELECT id_pelanggan FROM pelanggan WHERE no_hp = '$no_hp_e'");
        if ($row = mysqli_fetch_assoc($cek)) {
            $id_pelanggan = $row['id_pelanggan'];
            // Update data pelanggan jika ada perubahan nama/alamat
            mysqli_query($conn, "UPDATE pelanggan SET nama_pelanggan = '$nama_e', alamat = '$alamat_e' WHERE id_pelanggan = '$id_pelanggan'");
        } else {
            mysqli_query($conn, "INSERT INTO pelanggan (nama_pelanggan, alamat, no_hp) VALUES ('$nama_e', '$alamat_e', '$no_hp_e')");
            $id_pelanggan = mysqli_insert_id($conn);
        }

        // Buat transaksi baru
        mysqli_query($conn, "INSERT INTO transaksi (id_pelanggan, tanggal) VALUES ('$id_pelanggan', '$tanggal')");
        $id_transaksi = mysqli_insert_id($conn);

        // Simpan detail item
        foreach ($items as $item) {
            $pid = $item['id_produk'];
            $qty = $item['qty'];
            mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, qty) VALUES ('$id_transaksi', '$pid', '$qty')");
        }

        // Kosongkan keranjang
        $_SESSION['keranjang'] = [];

        header("Location: selesai.php?id=$id_transaksi");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Toko Kue Kayla</title>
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
        <div class="card order-summary">
            <h2>Ringkasan Pesanan</h2>
            <table>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <div class="total-box">Total: Rp <?= number_format($total, 0, ',', '.') ?></div>
        </div>

        <div class="card">
            <h2>Data Pemesan</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama_pelanggan" value="<?= htmlspecialchars($_POST['nama_pelanggan'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="alamat" value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                <a href="keranjang.php" class="btn btn-secondary">Kembali ke Keranjang</a>
            </form>
        </div>
    </div>
</body>
</html>
