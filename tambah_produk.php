<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/class/Produk.php";

$produk = new Produk();

if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $produk->tambahProduk(
        $nama,
        $kategori,
        $harga,
        $stok
    );
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

<h2>Tambah Produk</h2>

<form method="POST">

    Nama Produk :
    <input type="text" name="nama" required>
    <br><br>

    Kategori :
    <select name="kategori">

        <option value="Laptop">
            Laptop
        </option>

        <option value="Smartphone">
            Smartphone
        </option>

    </select>

    <br><br>

    Harga :
    <input type="number" name="harga" required>
    <br><br>

    Stok :
    <input type="number" name="stok" required>
    <br><br>

    <button type="submit" name="submit">
        Simpan
    </button>

</form>

</body>
</html>