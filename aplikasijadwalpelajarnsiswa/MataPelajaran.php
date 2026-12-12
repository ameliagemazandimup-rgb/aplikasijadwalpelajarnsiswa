<?php
require_once 'Icon.php';

class MataPelajaran {
    public $id;
    public $nama;
    public $nama_mapel;
    public $guru;
    public $hari;
    public $jam_mulai;
    public $jam_selesai;
    public $ruangan;
    public $catatan;

    public function __construct($nama, $guru, $hari, $jam_mulai, $jam_selesai, $ruangan = '-', $catatan = '') {
        $this->nama = $nama;
        $this->nama_mapel = $nama;
        $this->guru = $guru;
        $this->hari = $hari;
        $this->jam_mulai = $jam_mulai;
        $this->jam_selesai = $jam_selesai;
        $this->ruangan = $ruangan ?: '-';
        $this->catatan = $catatan;
    }

    private function getTemaWarna() {
        $tema = [
            'Senin'  => ['bg' => '#eff6ff', 'border' => '#2563eb', 'teks' => '#1e40af'],
            'Selasa' => ['bg' => '#f5f3ff', 'border' => '#7c3aed', 'teks' => '#5b21b6'],
            'Rabu'   => ['bg' => '#ecfdf5', 'border' => '#059669', 'teks' => '#065f46'],
            'Kamis'  => ['bg' => '#fffbeb', 'border' => '#d97706', 'teks' => '#92400e'],
            'Jumat'  => ['bg' => '#fdf2f8', 'border' => '#db2777', 'teks' => '#9d174d'],
            'Sabtu'  => ['bg' => '#ecfeff', 'border' => '#0891b2', 'teks' => '#155e75']
        ];
        return $tema[$this->hari] ?? ['bg' => '#f8fafc', 'border' => '#475569', 'teks' => '#1e293b'];
    }

    public function tampilkanBlokJadwal() {
        $w = $this->getTemaWarna();
        $jam = "{$this->jam_mulai} - {$this->jam_selesai}";
        $punyaPr = !empty($this->catatan) ? '1' : '0';
        
        $dataJson = htmlspecialchars(json_encode([
            'id' => $this->id, 'nama' => $this->nama, 'guru' => $this->guru,
            'hari' => $this->hari, 'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_selesai, 'ruangan' => $this->ruangan, 'catatan' => $this->catatan
        ]), ENT_QUOTES, 'UTF-8');

        $badgeCatatan = !empty($this->catatan) 
            ? "<label class='block-note' title='Centang jika PR/catatan selesai'>
                    <input type='checkbox' class='cek-pr' data-id='{$this->id}' onchange='togglePR(this)'>
                    <span class='teks-pr'>" . Icon::get('note', 12) . " {$this->catatan}</span>
               </label>" 
            : "";

        return "
        <div class='timetable-block' 
             data-search='" . strtolower($this->nama . ' ' . $this->guru . ' ' . $this->ruangan) . "' 
             data-hari='{$this->hari}' 
             data-mulai='{$this->jam_mulai}' 
             data-selesai='{$this->jam_selesai}'
             data-pr='{$punyaPr}'
             style='background: {$w['bg']}; border-left: 5px solid {$w['border']};'>
            <div class='live-slot'></div>
            <div class='block-header'>
                <span class='block-time' style='color: {$w['teks']};'>" . Icon::get('clock', 12) . " {$jam}</span>
                <div class='block-actions'>
                    <button type='button' class='block-edit' onclick='bukaModalEdit({$dataJson})' title='Edit'>" . Icon::get('edit', 13) . "</button>
                    <a href='?hapus={$this->id}' onclick='return confirm(\"Hapus {$this->nama}?\")' class='block-del' title='Hapus'>" . Icon::get('trash', 13) . "</a>
                </div>
            </div>
            <div class='block-title'>{$this->nama}</div>
            <div class='block-meta'>" . Icon::get('user', 12) . " {$this->guru}</div>
            <div class='block-meta'>" . Icon::get('pin', 12) . " Ruang {$this->ruangan}</div>
            {$badgeCatatan}
        </div>";
    }
}
