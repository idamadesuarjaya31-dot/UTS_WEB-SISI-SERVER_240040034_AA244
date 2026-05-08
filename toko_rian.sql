CREATE DATABASE toko_rian;

USE toko_rian;

CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100),
    kategori VARCHAR(50),
    harga INT,
    stok INT
);

CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_produk INT,
    jumlah_keluar INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
