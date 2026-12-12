<?php
require_once 'Database.php';

$database = new Database();
$conn = $database->conn;

$sql = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    username VARCHAR(50),
    password VARCHAR(255),
    role ENUM('admin', 'siswa') DEFAULT 'siswa'
);

INSERT IGNORE INTO users (id, nama, username, password, role) VALUES 
(1, 'Ketua Kelas', 'admin', '123', 'admin'),
(2, 'Budi Santoso', 'budi', '123', 'siswa');

CREATE TABLE IF NOT EXISTS tugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_mapel VARCHAR(100),
    judul_tugas VARCHAR(150),
    deadline DATE,
    status ENUM('Belum', 'Selesai') DEFAULT 'Belum'
);

CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tanggal DATE,
    status ENUM('Hadir', 'Izin', 'Sakit')
);
";

if ($conn->multi_query($sql)) {
    echo "<h2>✅ BERHASIL! Tabel sudah dibuat di Laragon.</h2>";
    echo "<a href='login.php'>Klik di sini untuk Masuk ke Aplikasi</a>";
} else {
    echo "❌ Gagal: " . $conn->error;
}
?>
