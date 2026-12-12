<?php
require_once 'Database.php';
require_once 'MataPelajaran.php';

class Jadwal {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }

    public function cekBentrok($hari, $jam_mulai, $jam_selesai, $kecuali_id = null) {
        $sql = "SELECT id, nama_mapel, jam_mulai, jam_selesai FROM jadwal WHERE hari = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $hari);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            if ($kecuali_id && $row['id'] == $kecuali_id) {
                continue;
            }
            if ($jam_mulai < $row['jam_selesai'] && $jam_selesai > $row['jam_mulai']) {
                return $row;
            }
        }
        return false;
    }

    public function tambah($nama, $guru, $hari, $jam_mulai, $jam_selesai, $ruangan, $catatan) {
        if ($jam_selesai <= $jam_mulai) {
            return ["status" => false, "pesan" => "Gagal: Jam selesai harus lebih akhir dari jam mulai!"];
        }

        $bentrok = $this->cekBentrok($hari, $jam_mulai, $jam_selesai);
        if ($bentrok) {
            return ["status" => false, "pesan" => "Bentrok dengan {$bentrok['nama_mapel']} ({$bentrok['jam_mulai']} - {$bentrok['jam_selesai']})!"];
        }

        $stmt = $this->db->prepare("INSERT INTO jadwal (nama_mapel, guru, hari, jam_mulai, jam_selesai, ruangan, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $nama, $guru, $hari, $jam_mulai, $jam_selesai, $ruangan, $catatan);
        $stmt->execute();

        return ["status" => true, "pesan" => "Mata pelajaran berhasil ditambahkan!"];
    }

    public function ubah($id, $nama, $guru, $hari, $jam_mulai, $jam_selesai, $ruangan, $catatan) {
        if ($jam_selesai <= $jam_mulai) {
            return ["status" => false, "pesan" => "Gagal: Jam selesai harus lebih akhir dari jam mulai!"];
        }

        $bentrok = $this->cekBentrok($hari, $jam_mulai, $jam_selesai, $id);
        if ($bentrok) {
            return ["status" => false, "pesan" => "Bentrok dengan {$bentrok['nama_mapel']} ({$bentrok['jam_mulai']} - {$bentrok['jam_selesai']})!"];
        }

        $stmt = $this->db->prepare("UPDATE jadwal SET nama_mapel=?, guru=?, hari=?, jam_mulai=?, jam_selesai=?, ruangan=?, catatan=? WHERE id=?");
        $stmt->bind_param("sssssssi", $nama, $guru, $hari, $jam_mulai, $jam_selesai, $ruangan, $catatan, $id);
        $stmt->execute();

        return ["status" => true, "pesan" => "Perubahan jadwal berhasil disimpan!"];
    }

    public function ambilSemua() {
        $sql = "SELECT * FROM jadwal ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jam_mulai ASC";
        $result = $this->db->query($sql);

        $daftar = [];
        while ($row = $result->fetch_assoc()) {
            $mapel = new MataPelajaran(
                $row['nama_mapel'], $row['guru'], $row['hari'],
                $row['jam_mulai'], $row['jam_selesai'], $row['ruangan'], $row['catatan']
            );
            $mapel->id = $row['id'];
            $daftar[] = $mapel;
        }
        return $daftar;
    }

    public function hapus($id) {
        $stmt = $this->db->prepare("DELETE FROM jadwal WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
