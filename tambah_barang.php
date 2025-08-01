<?php
include "koneksi.php";
?>
<form action="proses.php" method="post">
<label for="id">id</label> <input id="id" name="id"> <br>
<label for="nama_barang">nama barang</label> <input id="nama_barang" name="nama_barang"> <br>
<label for="jumlah_barang">jumlah barang</label> <input id="jumlah_barang" name="jumlah_barang"> <br>
<label for="harga">harga</label> <input id="harga" name="harga">
<button type="submit">submit</button>
</form>