<?php
require "../config/koneksi.php";

$id_detail    = $_GET['id_detail'];
$id_transaksi = $_GET['id_transaksi'];

mysqli_query($conn, "DELETE FROM detail_transaksi WHERE id_detail = '$id_detail'");

header("Location: detail.php?id=$id_transaksi&status=edit");
exit;
?>
