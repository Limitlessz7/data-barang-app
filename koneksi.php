<?php 
// Koneksi pertama yang benar
$koneksi = mysqli_connect("localhost", "root", "", "databarang");

if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query untuk mengambil data barang
$data = mysqli_query($koneksi, "SELECT * FROM barang");
?>
