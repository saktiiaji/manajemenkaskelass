CREATE DATABASE db_kas_kelas;
USE db_kas_kelas;

-- Akun yang boleh login (bendahara)
CREATE TABLE users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Siswa / mahasiswa di kelas
CREATE TABLE anggota (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    npm           VARCHAR(15)  NOT NULL UNIQUE,
    nama_lengkap  VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
);

-- Header transaksi: kapan, siapa (kosong jika bukan iuran), dan total
CREATE TABLE transaksi (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    anggota_id INT NULL,
    jumlah     INT NOT NULL,          -- total dari semua baris di transaksi_detail
    tanggal    DATE NOT NULL,
    FOREIGN KEY (anggota_id) REFERENCES anggota(id) ON DELETE RESTRICT
);

-- Rincian transaksi: jenis (masuk/keluar), keterangan, dan nominal tiap baris
CREATE TABLE transaksi_detail (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    jenis        ENUM('masuk','keluar') NOT NULL,
    keterangan   VARCHAR(200) NOT NULL,
    jumlah       INT NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE
);