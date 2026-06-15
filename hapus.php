<?php
require "../config/koneksi.php";

$id = $_GET['id'];

// Hapus detail transaksi terlebih dahulu (karena terhubung dengan foreign key)
mysqli_query($conn, "DELETE FROM detail_transaksi WHERE id_transaksi = '$id'");

// Lalu hapus data transaksinya
mysqli_query($conn, "DELETE FROM transaksi WHERE id_transaksi = '$id'");

header("Location: index.php?status=hapus");
exit;
?>
