-- Database untuk Sistem Koperasi
-- Created: 2026-05-13

CREATE DATABASE IF NOT EXISTS koperasi;
USE koperasi;

-- Tabel Admin/Pengguna
CREATE TABLE IF NOT EXISTS admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin', 'manager', 'staff') DEFAULT 'staff',
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Anggota Koperasi
CREATE TABLE IF NOT EXISTS anggota (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_anggota VARCHAR(20) UNIQUE NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL,
    tempat_lahir VARCHAR(50),
    tanggal_lahir DATE,
    no_identitas VARCHAR(20) NOT NULL,
    jenis_identitas ENUM('KTP', 'SIM', 'Paspor') DEFAULT 'KTP',
    alamat TEXT NOT NULL,
    kota VARCHAR(50),
    provinsi VARCHAR(50),
    no_telepon VARCHAR(15),
    email VARCHAR(100),
    pekerjaan VARCHAR(100),
    pendidikan VARCHAR(50),
    status_anggota ENUM('aktif', 'nonaktif', 'keluar') DEFAULT 'aktif',
    tanggal_bergabung DATE NOT NULL,
    iuran_pokok DECIMAL(12,2) DEFAULT 0,
    iuran_wajib DECIMAL(12,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX(no_anggota),
    INDEX(status_anggota)
);

-- Tabel Simpanan Anggota
CREATE TABLE IF NOT EXISTS simpanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    jenis_simpanan ENUM('pokok', 'wajib', 'sukarela') NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    tanggal_simpan DATE NOT NULL,
    keterangan VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id) ON DELETE CASCADE,
    INDEX(id_anggota),
    INDEX(tanggal_simpan)
);

-- Tabel Penarikan Simpanan
CREATE TABLE IF NOT EXISTS penarikan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    tanggal_penarikan DATE NOT NULL,
    jenis_penarikan ENUM('pokok', 'wajib', 'sukarela', 'semua') NOT NULL,
    status ENUM('pending', 'disetujui', 'ditolak', 'selesai') DEFAULT 'pending',
    keterangan VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id) ON DELETE CASCADE,
    INDEX(id_anggota),
    INDEX(status),
    INDEX(tanggal_penarikan)
);

-- Tabel Pinjaman
CREATE TABLE IF NOT EXISTS pinjaman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    no_pinjaman VARCHAR(20) UNIQUE NOT NULL,
    jumlah_pinjam DECIMAL(12,2) NOT NULL,
    bunga_persen DECIMAL(5,2) DEFAULT 1,
    jangka_waktu INT NOT NULL COMMENT 'dalam bulan',
    tanggal_pinjam DATE NOT NULL,
    tanggal_jatuh_tempo DATE NOT NULL,
    status ENUM('pending', 'disetujui', 'ditolak', 'aktif', 'lunas') DEFAULT 'pending',
    cicilan_bulanan DECIMAL(12,2),
    sisa_pinjaman DECIMAL(12,2),
    jumlah_sudah_dibayar DECIMAL(12,2) DEFAULT 0,
    tujuan_pinjaman VARCHAR(200),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id) ON DELETE CASCADE,
    INDEX(id_anggota),
    INDEX(status),
    INDEX(no_pinjaman)
);

-- Tabel Pembayaran Pinjaman
CREATE TABLE IF NOT EXISTS pembayaran_pinjaman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_pinjaman INT NOT NULL,
    tanggal_bayar DATE NOT NULL,
    jumlah_bayar DECIMAL(12,2) NOT NULL,
    bunga_bayar DECIMAL(12,2) DEFAULT 0,
    pokok_bayar DECIMAL(12,2) DEFAULT 0,
    keterangan VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pinjaman) REFERENCES pinjaman(id) ON DELETE CASCADE,
    INDEX(id_pinjaman),
    INDEX(tanggal_bayar)
);

-- Tabel Transaksi Umum
CREATE TABLE IF NOT EXISTS transaksi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    jenis_transaksi ENUM('simpan', 'tarik', 'bayar_pinjaman', 'biaya', 'bonus', 'lainnya') NOT NULL,
    id_anggota INT,
    deskripsi VARCHAR(200) NOT NULL,
    debit DECIMAL(12,2) DEFAULT 0,
    kredit DECIMAL(12,2) DEFAULT 0,
    tanggal_transaksi DATE NOT NULL,
    jam_transaksi TIME,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_anggota) REFERENCES anggota(id) ON DELETE SET NULL,
    INDEX(jenis_transaksi),
    INDEX(tanggal_transaksi),
    INDEX(id_anggota)
);

-- Tabel Laporan Keuangan Bulanan
CREATE TABLE IF NOT EXISTS laporan_keuangan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bulan INT NOT NULL,
    tahun INT NOT NULL,
    total_simpanan DECIMAL(12,2) DEFAULT 0,
    total_pinjaman DECIMAL(12,2) DEFAULT 0,
    total_pendapatan DECIMAL(12,2) DEFAULT 0,
    total_beban DECIMAL(12,2) DEFAULT 0,
    saldo_akhir DECIMAL(12,2) DEFAULT 0,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_bulan_tahun (bulan, tahun),
    INDEX(tahun)
);

-- Data Default
INSERT INTO admin (username, password, nama_lengkap, email, role) VALUES 
('admin', MD5('admin123'), 'Administrator', 'admin@koperasi.com', 'admin');
