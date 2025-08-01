<?php
// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "databarang");
if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if ID is set
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch the item data from the database
    $query = "SELECT * FROM barang WHERE id = $id";
    $result = mysqli_query($koneksi, $query);
    $item = mysqli_fetch_assoc($result);

    if (!$item) {
        die("Data not found.");
    }
} else {
    die("ID is required for update.");
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_barang = $_POST['nama_barang'];
    $jumlah_barang = $_POST['jumlah_barang'];
    $harga = $_POST['harga'];

    // Update the item in the database
    $update_query = "UPDATE barang SET nama_barang='$nama_barang', jumlah_barang='$jumlah_barang', harga='$harga' WHERE id = $id";
    if (mysqli_query($koneksi, $update_query)) {
        header('Location: data_barang.php'); // Redirect after successful update
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Barang</title>
</head>
<body>
    <h1>Update Barang</h1>
    <form action="" method="POST">
        <label for="nama_barang">Nama Barang:</label>
        <input type="text" name="nama_barang" id="nama_barang" value="<?= $item['nama_barang'] ?>" required><br><br>

        <label for="jumlah_barang">Jumlah Barang:</label>
        <input type="number" name="jumlah_barang" id="jumlah_barang" value="<?= $item['jumlah_barang'] ?>" required><br><br>

        <label for="harga">Harga:</label>
        <input type="number" name="harga" id="harga" value="<?= $item['harga'] ?>" required><br><br>

        <button type="submit">Update</button>
    </form>
    <br>
    <a href="data_barang.php">Back to Data Barang</a>
</body>
</html>
