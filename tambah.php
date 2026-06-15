<?php
require "../config/koneksi.php";

// Ambil data pelanggan & produk untuk dropdown
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
$produk    = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama_produk ASC");

// Simpan data produk ke array agar bisa dipakai ulang di setiap baris & untuk JS
$daftar_produk = [];
while ($p = mysqli_fetch_assoc($produk)) {
    $daftar_produk[] = $p;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pelanggan = mysqli_real_escape_string($conn, $_POST['id_pelanggan']);
    $tanggal      = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $id_produk    = $_POST['id_produk'] ?? [];
    $qty          = $_POST['qty'] ?? [];

    // Simpan data transaksi
    mysqli_query($conn, "INSERT INTO transaksi (id_pelanggan, tanggal) VALUES ('$id_pelanggan', '$tanggal')");
    $id_transaksi = mysqli_insert_id($conn);

    // Simpan detail transaksi (produk yang dibeli)
    for ($i = 0; $i < count($id_produk); $i++) {
        if ($id_produk[$i] != '' && $qty[$i] > 0) {
            $pid = mysqli_real_escape_string($conn, $id_produk[$i]);
            $q   = mysqli_real_escape_string($conn, $qty[$i]);
            mysqli_query($conn, "INSERT INTO detail_transaksi (id_transaksi, id_produk, qty) VALUES ('$id_transaksi', '$pid', '$q')");
        }
    }

    header("Location: index.php?status=tambah");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi - Kue Kayla</title>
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
            <h2>Tambah Transaksi</h2>
            <form method="POST" id="formTransaksi">
                <div class="form-group">
                    <label>Pelanggan</label>
                    <select name="id_pelanggan" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php while ($pl = mysqli_fetch_assoc($pelanggan)): ?>
                            <option value="<?= $pl['id_pelanggan'] ?>"><?= htmlspecialchars($pl['nama_pelanggan']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                </div>

                <h3 style="margin-bottom:10px;">Detail Produk</h3>
                <div id="detailContainer"></div>

                <button type="button" class="btn btn-secondary" onclick="tambahBaris()" style="margin-bottom:15px;">+ Tambah Produk</button>

                <div class="total-box">Total: Rp <span id="totalHarga">0</span></div>
                <br>
                <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

    <script>
        // Data produk dikirim dari PHP ke JavaScript
        const daftarProduk = <?= json_encode($daftar_produk) ?>;
        let baris = 0;

        function tambahBaris() {
            baris++;
            const container = document.getElementById('detailContainer');
            const div = document.createElement('div');
            div.className = 'detail-row';
            div.id = 'baris-' + baris;

            let options = '<option value="">-- Pilih Produk --</option>';
            daftarProduk.forEach(p => {
                options += `<option value="${p.id_produk}" data-harga="${p.harga}">${p.nama_produk} (Rp ${parseInt(p.harga).toLocaleString('id-ID')})</option>`;
            });

            div.innerHTML = `
                <div class="form-group">
                    <label>Produk</label>
                    <select name="id_produk[]" onchange="hitungTotal()" required>${options}</select>
                </div>
                <div class="form-group" style="max-width:120px;">
                    <label>Qty</label>
                    <input type="number" name="qty[]" min="1" value="1" onchange="hitungTotal()" oninput="hitungTotal()" required>
                </div>
                <button type="button" class="btn btn-delete" onclick="hapusBaris(${baris})">Hapus</button>
            `;
            container.appendChild(div);
        }

        function hapusBaris(no) {
            const el = document.getElementById('baris-' + no);
            if (el) el.remove();
            hitungTotal();
        }

        function hitungTotal() {
            let total = 0;
            document.querySelectorAll('#detailContainer .detail-row').forEach(row => {
                const select = row.querySelector('select');
                const qtyInput = row.querySelector('input[type=number]');
                const harga = select.options[select.selectedIndex] ? parseFloat(select.options[select.selectedIndex].dataset.harga || 0) : 0;
                const qty = parseFloat(qtyInput.value) || 0;
                total += harga * qty;
            });
            document.getElementById('totalHarga').innerText = total.toLocaleString('id-ID');
        }

        // Tambahkan satu baris produk secara default saat halaman dibuka
        tambahBaris();
    </script>
</body>
</html>
