<?php
// Konfigurasi koneksi ke database MySQL
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "db_penjualan_kuekayla";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset agar aman untuk karakter khusus
mysqli_set_charset($conn, "utf8mb4");
?>
