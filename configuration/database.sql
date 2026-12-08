-- script untuk membuat database beserta table didalamnya

CREATE DATABASE IF NOT EXISTS anpr;

use anpr;

CREATE TABLE IF NOT EXISTS transaksi_parkir(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_transaksi VARCHAR(50) NOT NULL,
    platnomor VARCHAR(15) NOT NULL,
    jenis_kendaraan VARCHAR(20) NOT NULL,
    gambar_kendaraan VARCHAR(255) NOT NULL,
    gambar_plat VARCHAR(255) NOT NULL,
    waktu_masuk DATETIME NULL,
    waktu_keluar DATETIME NULL,
    durasi_parkir INT NULL,
    total_biaya INT NULL
);

CREATE TABLE IF NOT EXISTS pembayaran(
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    metode_pembayaran VARCHAR(20) NOT NULL,
    status_pembayaran VARCHAR(10) NOT NULL,
    uang_diterima INT NOT NULL,
    kembalian INT NOT NULL,
    waktu_pembayaran DATETIME NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi_parkir(id)
);

CREATE TABLE IF NOT EXISTS riwayat_parkir(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_transaksi VARCHAR(50) NOT NULL,
    platnomor VARCHAR(15) NOT NULL,
    jenis_kendaraan VARCHAR(20) NOT NULL,
    gambar_kendaraan VARCHAR(255) NOT NULL,
    gambar_plat VARCHAR(255) NOT NULL,
    waktu_masuk DATETIME NULL,
    waktu_keluar DATETIME NULL,
    durasi_parkir INT NULL,
    total_biaya INT NULL,
    metode_pembayaran VARCHAR(20) NOT NULL,
    status_pembayaran VARCHAR(10) NOT NULL,
    uang_diterima INT NOT NULL,
    kembalian INT NOT NULL,
    waktu_pembayaran DATETIME NOT NULL    
);



--script membuat user database khusus untuk sistem anpr

CREATE USER IF NOT EXISTS 'anprs'@'localhost' IDENTIFIED BY 'licenseplate';
GRANT ALL PRIVILEGES ON anpr.* TO 'anprs'@'localhost';
FLUSH PRIVILEGES;
