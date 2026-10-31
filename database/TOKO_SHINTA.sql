CREATE DATABASE IF NOT EXISTS db_sipeg_store
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_sipeg_store;

-- 1. TABEL KARYAWAN
CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    jabatan VARCHAR(80),
    gaji_pokok DECIMAL(14,2) NOT NULL DEFAULT 0,
    tunjangan DECIMAL(14,2) NOT NULL DEFAULT 0,
    tarif_lembur DECIMAL(14,2) NOT NULL DEFAULT 0,
    no_rekening VARCHAR(60),
    status ENUM('Aktif','Nonaktif') DEFAULT 'Aktif'
);

-- 2. TABEL USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','karyawan') NOT NULL,

    FOREIGN KEY (karyawan_id)
        REFERENCES karyawan(id)
        ON DELETE SET NULL
);

-- 3. TABEL ABSENSI
CREATE TABLE absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    bulan TINYINT NOT NULL,
    tahun SMALLINT NOT NULL,
    hadir INT DEFAULT 0,
    izin INT DEFAULT 0,
    sakit INT DEFAULT 0,
    alpa INT DEFAULT 0,
    jam_lembur DECIMAL(7,2) DEFAULT 0,

    UNIQUE KEY unik_absensi (karyawan_id, bulan, tahun),

    FOREIGN KEY (karyawan_id)
        REFERENCES karyawan(id)
);

-- 4. TABEL KASBON
CREATE TABLE kasbon (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jumlah DECIMAL(14,2) NOT NULL,
    keterangan VARCHAR(255),

    status ENUM('Belum dipotong','Sudah dipotong')
        DEFAULT 'Belum dipotong',

    FOREIGN KEY (karyawan_id)
        REFERENCES karyawan(id)
);

-- 5. TABEL PENGGAJIAN
CREATE TABLE penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    bulan TINYINT NOT NULL,
    tahun SMALLINT NOT NULL,
    gaji_pokok DECIMAL(14,2) NOT NULL,
    tunjangan DECIMAL(14,2) DEFAULT 0,
    upah_lembur DECIMAL(14,2) DEFAULT 0,
    potongan DECIMAL(14,2) DEFAULT 0,
    gaji_bersih DECIMAL(14,2) NOT NULL,
    diproses_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unik_penggajian (karyawan_id, bulan, tahun),

    FOREIGN KEY (karyawan_id)
        REFERENCES karyawan(id)
);