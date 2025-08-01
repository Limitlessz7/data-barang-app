<?php
// Koneksi pertama yang benar
$koneksi = mysqli_connect("localhost", "root", "", "databarang");

if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query untuk mengambil data barang
$query = "SELECT * FROM barang";
$result = mysqli_query($koneksi, $query);

// Fetch data
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
</head>
<body>
    <h1 style="color: blueviolet;">DAFTAR BARANG</h1>
    <a href="tambah_barang.php" style="text-decoration: none;">Tambahkan barang</a>

    <table border="1">
        <tr>
            <th>id</th>
            <th>Nama Barang</th>
            <th>Jumlah Barang</th>
            <th>Harga</th>
            <th>Action</th>
        </tr>
        <?php foreach ($data as $item) { ?>
        <tr>
        <td><?=$item["id"] ?></td>
            <td><?=$item["nama_barang"] ?></td>
            <td><?=$item["jumlah_barang"] ?></td>
            <td><?=$item["harga"] ?></td>
            <td>
                <!-- Link Update -->
                <a href="update_barang.php?id=<?=$item['id']?>">Update</a> |
                <!-- Link Delete -->
                <a href="delete_barang.php?id=<?=$item['id']?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
