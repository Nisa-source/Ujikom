CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;


CREATE TABLE kategori (
    id_kategori INT PRIMARY KEY AUTO_INCREMENT, 
    kategori VARCHAR(50) UNIQUE NOT NULL
);


CREATE TABLE user (
    id_user INT PRIMARY KEY AUTO_INCREMENT, 
    nama_user VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, 
    nama_lengkap VARCHAR(100)
);


CREATE TABLE anggota (
    id_anggota INT PRIMARY KEY AUTO_INCREMENT, 
    nama VARCHAR(100) NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(15),
    email VARCHAR(100) UNIQUE,
    tgl_lahir DATE,
    tgl_daftar DATE NOT NULL
);


CREATE TABLE denda (
    id_denda INT PRIMARY KEY AUTO_INCREMENT, 
    nominal_per_hari DECIMAL(10, 2) NOT NULL, 
    keterangan VARCHAR(100)
);

CREATE TABLE buku (
    id_buku BIGINT PRIMARY KEY AUTO_INCREMENT, 
    judul VARCHAR(255) NOT NULL,
    pengarang VARCHAR(100),
    penerbit VARCHAR(100),
    tahun YEAR,
    isbn VARCHAR(20) UNIQUE,
    tgl_input DATE NOT NULL,
    jml_halaman INT,
    id_kategori INT,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) 
);


CREATE TABLE peminjaman (
    id_pinjam BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_anggota INT NOT NULL,
    tgl_pinjam DATE NOT NULL,
    lama_pinjam INT NOT NULL,
    
    tgl_harus_kembali DATE, 
    nominal_denda_total DECIMAL(10, 2) DEFAULT 0.00,
    id_denda INT,
    id_user INT NOT NULL,
    status_pinjam ENUM('Dipinjam', 'Selesai') NOT NULL DEFAULT 'Dipinjam',
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota), 
    FOREIGN KEY (id_denda) REFERENCES denda(id_denda), 
    FOREIGN KEY (id_user) REFERENCES user(id_user) 
);


CREATE TABLE detail_pinjam (
    id_detail BIGINT PRIMARY KEY AUTO_INCREMENT, 
    id_pinjam BIGINT NOT NULL,
    id_buku BIGINT NOT NULL,
    tgl_kembali DATE, 
    FOREIGN KEY (id_pinjam) REFERENCES peminjaman(id_pinjam), 
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku), 
    UNIQUE KEY uk_pinjam_buku (id_pinjam, id_buku) 
);