<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "TEST";

require_once __DIR__ . '/../config/Database.php';

class Produk extends Database {

    public function tampilProduk() {

        $conn = $this->connect();

        $query = mysqli_query($conn, "SELECT * FROM produk");

        if (!$query) {
            die("Query error : " . mysqli_error($conn));
        }

        while ($data = mysqli_fetch_assoc($query)) {

            echo "<hr>";

            echo "Nama Produk : " . $data['nama_produk'] . "<br>";
            echo "Kategori : " . $data['kategori'] . "<br>";
            echo "Harga : Rp." . $data['harga'] . "<br>";
            echo "Stok : " . $data['stok'] . "<br>";

            if ($data['stok'] < 5) {
                echo "<b style='color:red;'>Stok Menipis</b>";
            }

            echo "<br>";
        }
    }
}

?>