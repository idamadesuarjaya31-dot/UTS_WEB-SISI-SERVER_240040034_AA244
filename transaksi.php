<?php

require_once "class/Transaksi.php";

$transaksi = new Transaksi();

if (isset($_POST['submit'])) {

    $transaksi->transaksiKeluar(
        $_POST['id_produk'],
        $_POST['jumlah']
    );
}

?>

<form method="POST">

    ID Produk :
    <input type="number" name="id_produk">
    <br><br>

    Jumlah Keluar :
    <input type="number" name="jumlah">
    <br><br>

    <button type="submit" name="submit">
        Proses
    </button>

</form>
