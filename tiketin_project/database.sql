CREATE DATABASE IF NOT EXISTS tiketbus;
USE tiketbus;

CREATE TABLE IF NOT EXISTS bus (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_bus VARCHAR(100),
  kelas VARCHAR(50),
  harga INT,
  asal VARCHAR(100),
  tujuan VARCHAR(100),
  jam_berangkat TIME,
  tanggal DATE
);

CREATE TABLE IF NOT EXISTS pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bus_id INT NOT NULL,
  kursi INT NOT NULL,
  nama_penumpang VARCHAR(150) DEFAULT NULL,
  harga INT NOT NULL,
  metode_pembayaran VARCHAR(50) DEFAULT NULL,
  STATUS ENUM('pending','paid','cancel') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (bus_id) REFERENCES bus(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  password_hash VARCHAR(255),
  fullname VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO admin_users (username, password_hash, fullname) VALUES
('admin', 'admin', 'admin1');

INSERT IGNORE INTO bus (nama_bus, kelas, harga, asal, tujuan, jam_berangkat, tanggal) VALUES
('Blue Star','Eksekutif',250000,'Jakarta','Bandung','08:00','2025-01-10'),
('Sinar Jaya','Bisnis AC',180000,'Jakarta','Semarang','10:30','2025-01-10'),
('Lorena','VIP',300000,'Bandung','Surabaya','13:00','2025-01-10'),
('Primajasa','Ekonomi AC',150000,'Jakarta','Bandung','09:00','2025-01-12');
