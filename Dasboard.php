<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "class/Produk.php";

$produk = new Produk();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Inventory</title>
</head>
<body>

<h2>Dashboard Inventory Produk</h2>

<?php
$produk->tampilProduk();
?>

</body>
</html>