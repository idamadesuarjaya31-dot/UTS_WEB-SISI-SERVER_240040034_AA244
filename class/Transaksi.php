<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "TEST";

require_once __DIR__ . '/../config/Database.php';

class Transaksi extends Database {

    public function transaksiKeluar($id_produk, $jumlah) {

        $conn = $this->connect();

        $cek = mysqli_query(
            $conn,
            "SELECT stok FROM produk WHERE id_produk='$id_produk'"
        );

        $data = mysqli_fetch_assoc($cek);

        $stok_lama = $data['stok'];

        if ($jumlah > $stok_lama) {

            echo "Stok tidak cukup";
            return;
        }

        $stok_baru = $stok_lama - $jumlah;

        mysqli_query(
            $conn,
            "UPDATE produk
             SET stok='$stok_baru'
             WHERE id_produk='$id_produk'"
        );

        mysqli_query(
            $conn,
            "INSERT INTO transaksi(id_produk, jumlah_keluar)
             VALUES('$id_produk','$jumlah')"
        );

        echo "Transaksi berhasil";
    }
}

?>