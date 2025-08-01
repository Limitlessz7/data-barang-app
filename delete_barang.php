<?php
// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "databarang");
if (!$koneksi) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete the item from the database
    $delete_query = "DELETE FROM barang WHERE id = $id";
    if (mysqli_query($koneksi, $delete_query)) {
        header('Location: data_barang.php'); // Redirect after successful deletion
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    die("ID is required for deletion.");
}
?>
