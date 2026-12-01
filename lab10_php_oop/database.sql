CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    tag VARCHAR(255) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES
('Belajar PHP OOP', 'Teknologi', 'publish', 'PHP,OOP', 'Class adalah cetak biru dari object.'),
('Routing dengan .htaccess', 'Teknologi', 'draft', 'PHP,Web', 'Semua request diteruskan ke index.php.');
