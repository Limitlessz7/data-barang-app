<?php
include "koneksi.php";

// Check if POST data is set
if (isset($_POST["nama_barang"], $_POST["jumlah_barang"], $_POST["harga"])) {
    // Sanitize input
    $id = mysqli_real_escape_string($koneksi, $_POST["id"]);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST["nama_barang"]);
    $jumlah_barang = mysqli_real_escape_string($koneksi, $_POST["jumlah_barang"]);
    $harga = mysqli_real_escape_string($koneksi, $_POST["harga"]);

    // Prepare the INSERT query
    $query = "INSERT INTO barang (nama_barang, jumlah_barang, harga) VALUES (?, ?, ?)";

    // Prepare the statement
    if ($stmt = mysqli_prepare($koneksi, $query)) {
        // Bind parameters
        mysqli_stmt_bind_param($stmt, "sis", $nama_barang, $jumlah_barang, $harga);

        // Execute the query
        if (mysqli_stmt_execute($stmt)) {
            // Redirect if successful
            header('Location: data_barang.php');
            exit();
        } else {
            // Error in executing query
            echo "Error: " . mysqli_stmt_error($stmt);
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        // Error in preparing the statement
        echo "Error preparing statement: " . mysqli_error($koneksi);
    }
} else {
    // Error if POST data is missing
    echo "Error: Missing form data!";
}

// Close the database connection
mysqli_close($koneksi);
?>
