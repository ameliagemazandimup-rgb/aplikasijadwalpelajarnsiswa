<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = ""; 
    private $dbname = "db_jadwal";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        
        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }

        // Otomatis buat tabel jika belum ada di Laragon
        $this->conn->query("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama VARCHAR(100),
            username VARCHAR(50),
            password VARCHAR(255),
            role ENUM('admin', 'siswa') DEFAULT 'siswa'
        )");

        $this->conn->query("INSERT IGNORE INTO users (id, nama, username, password, role) VALUES 
            (1, 'Ketua Kelas', 'admin', '123', 'admin'),
            (2, 'Budi Santoso', 'budi', '123', 'siswa')
        ");

        $this->conn->query("CREATE TABLE IF NOT EXISTS tugas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nama_mapel VARCHAR(100),
            judul_tugas VARCHAR(150),
            deadline DATE,
            status ENUM('Belum', 'Selesai') DEFAULT 'Belum'
        )");

        $this->conn->query("CREATE TABLE IF NOT EXISTS absensi (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            tanggal DATE,
            status ENUM('Hadir', 'Izin', 'Sakit')
        )");
    }
}
?>
