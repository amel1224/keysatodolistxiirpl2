CREATE DATABASE IF NOT EXISTS todolist;
USE todolist;

CREATE TABLE IF NOT EXISTS tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_tugas VARCHAR(255),
    deskripsi TEXT,
    prioritas VARCHAR(50),
    tanggal_deadline DATE,
    status TINYINT(1) DEFAULT 0
);