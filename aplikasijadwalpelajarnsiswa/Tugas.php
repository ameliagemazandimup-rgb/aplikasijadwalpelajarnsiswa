<?php
require_once 'Database.php';

class Tugas {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    public function ambilAktif() {
        $result = $this->db->query("SELECT * FROM tugas WHERE status = 'Belum' ORDER BY deadline ASC");
        $daftar = [];
        while ($row = $result->fetch_assoc()) {
            $daftar[] = $row;
        }
        return $daftar;
    }

    public function tambah($mapel, $judul, $deadline) {
        $stmt = $this->db->prepare("INSERT INTO tugas (nama_mapel, judul_tugas, deadline) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $mapel, $judul, $deadline);
        return $stmt->execute();
    }

    public function selesai($id) {
        $stmt = $this->db->prepare("UPDATE tugas SET status = 'Selesai' WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function absenHarian($user_id, $status) {
        $tgl = date('Y-m-d');
        $cek = $this->db->query("SELECT id FROM absensi WHERE user_id = '$user_id' AND tanggal = '$tgl'");
        if ($cek->num_rows == 0) {
            $stmt = $this->db->prepare("INSERT INTO absensi (user_id, tanggal, status) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $tgl, $status);
            $stmt->execute();
        }
    }

    public function cekAbsenHariIni($user_id) {
        $tgl = date('Y-m-d');
        $res = $this->db->query("SELECT status FROM absensi WHERE user_id = '$user_id' AND tanggal = '$tgl'");
        return $res->fetch_assoc();
    }

    public function totalHadir($user_id) {
        return $this->db->query("SELECT id FROM absensi WHERE user_id = '$user_id' AND status = 'Hadir'")->num_rows;
    }
}
?>
