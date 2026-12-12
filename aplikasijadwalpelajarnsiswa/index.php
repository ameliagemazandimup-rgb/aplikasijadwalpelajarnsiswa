<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require_once 'Auth.php';
require_once 'Jadwal.php';
require_once 'Tugas.php';
require_once 'Icon.php';

$auth   = new Auth();
$jadwal = new Jadwal();
$tugas  = new Tugas();

$auth->cekAkses();

$user_id   = $_SESSION['user_id'];
$nama_user = $_SESSION['nama'];
$role      = $_SESSION['role'];
$notif     = null;

if (isset($_POST['tambah_jadwal']) && $role == 'admin') {
    $notif = $jadwal->tambah(
        $_POST['nama'], $_POST['guru'], $_POST['hari'],
        $_POST['jam_mulai'], $_POST['jam_selesai'], $_POST['ruangan'], $_POST['catatan']
    );
}

if (isset($_GET['hapus']) && $role == 'admin') {
    $jadwal->hapus($_GET['hapus']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus_jadwal']) && $role == 'admin') {
    $jadwal->hapus($_GET['hapus_jadwal']);
    header("Location: index.php");
    exit;
}

if (isset($_POST['tambah_tugas'])) {
    $tugas->tambah($_POST['nama_mapel'], $_POST['judul_tugas'], $_POST['deadline']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['selesai_tugas'])) {
    $tugas->selesai($_GET['selesai_tugas']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['absen'])) {
    $tugas->absenHarian($user_id, $_GET['absen']);
    header("Location: index.php");
    exit;
}

$semuaJadwal  = $jadwal->ambilSemua();
$semuaTugas   = $tugas->ambilAktif();
$absenHariIni = $tugas->cekAbsenHariIni($user_id);
$totalHadir   = $tugas->totalHadir($user_id);

$hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$warnaHari = [
    'Senin'  => '#2563eb',
    'Selasa' => '#7c3aed',
    'Rabu'   => '#059669',
    'Kamis'  => '#d97706',
    'Jumat'  => '#db2777',
    'Sabtu'  => '#0891b2'
];

$mapHariIndo = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
$hariIni = $mapHariIndo[date('l')] ?? '';

$jadwalPerHari = array_fill_keys($hariList, []);
$daftarGuru = [];
foreach ($semuaJadwal as $m) {
    $jadwalPerHari[$m->hari][] = $m;
    $daftarGuru[$m->guru] = true;
}

$statusAbsenTeks = '';
if ($absenHariIni) {
    if (is_array($absenHariIni)) {
        $statusAbsenTeks = $absenHariIni['status'] ?? $absenHariIni['keterangan'] ?? 'SUDAH ABSEN';
    } else {
        $statusAbsenTeks = $absenHariIni;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EduSchedule — Dashboard Jadwal Siswa</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .btn-logout { display: block; text-align: center; background: #ef4444; color: #fff; text-decoration: none; padding: 8px; border-radius: 10px; margin-top: 12px; font-weight: 700; font-size: 12px; transition: 0.2s; }
        .btn-logout:hover { background: #dc2626; }
        .absen-box { background: linear-gradient(135deg, #2563eb, #4f46e5); color: #fff; padding: 14px; border-radius: 14px; margin-bottom: 18px; }
        .absen-btns { display: flex; gap: 6px; margin-top: 10px; }
        .absen-btns a { flex: 1; text-align: center; padding: 6px; border-radius: 8px; text-decoration: none; font-size: 11px; font-weight: 700; background: #fff; color: #1e293b; transition: 0.2s; }
        .absen-btns a:hover { transform: translateY(-2px); }
        .tugas-box { background: #f8fafc; border-left: 4px solid #f59e0b; padding: 10px 12px; border-radius: 10px; margin-bottom: 8px; font-size: 12px; }
        .btn-done { background: #10b981; color: #fff; text-decoration: none; padding: 2px 7px; border-radius: 6px; font-size: 10px; float: right; font-weight: 700; }
        .btn-cancel { background: #e2e8f0; color: #334155; border: none; padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div>
            <div class="logo">
                <div class="logo-icon">🎓</div>
                <span>EduSchedule</span>
            </div>
            <a href="index.php" class="menu-item active">📅 Jadwal Mingguan</a>
            <?php if ($role == 'admin') { ?>
                <a class="menu-item" onclick="document.getElementById('modalJadwal').classList.add('show')">➕ Tambah Pelajaran</a>
            <?php } ?>
            <a class="menu-item" onclick="document.getElementById('modalTugas').classList.add('show')">📝 Tambah Tugas / PR</a>
        </div>

        <div class="student-card">
            <span class="student-badge"><?= strtoupper($role); ?></span>
            <h4 style="font-size:14px;"><?= $nama_user; ?></h4>
            <p>Kelas XI RPL 2</p>
            <a href="logout.php" class="btn-logout">Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <div>
                <h1>Jadwal Pelajaran Mingguan</h1>
                <p>Arsitektur PHP OOP • Deteksi Bentrok & Jadwal Live Otomatis</p>
            </div>
            <div class="top-actions">
                <div class="search-wrapper">
                    <?= Icon::get('search', 15); ?>
                    <input type="text" id="cariMapel" class="search-box" placeholder="Cari mapel, guru, ruang..." onkeyup="filterJadwal()">
                </div>
                <?php if ($role == 'admin') { ?>
                    <button class="btn-add" onclick="document.getElementById('modalJadwal').classList.add('show')">+ Tambah Jadwal</button>
                <?php } ?>
            </div>
        </div>

        <?php if ($notif) { ?>
            <div class="alert <?= $notif['status'] ? 'sukses' : 'gagal'; ?>"><?= $notif['pesan']; ?></div>
        <?php } ?>

        <div class="stats-grid">
            <div class="stat-card biru">
                <div class="stat-icon">📚</div>
                <div class="stat-info"><h3><?= count($semuaJadwal); ?></h3><p>Total Sesi Pelajaran</p></div>
            </div>
            <div class="stat-card ungu">
                <div class="stat-icon">👨‍🏫</div>
                <div class="stat-info"><h3><?= count($daftarGuru); ?></h3><p>Guru Pengajar</p></div>
            </div>
            <div class="stat-card oranye">
                <div class="stat-icon">📌</div>
                <div class="stat-info"><h3><?= count($semuaTugas); ?></h3><p>Tugas / PR Aktif</p></div>
            </div>
        </div>

        <div class="timetable-wrapper">
            <div class="timetable-grid">
                <?php foreach ($hariList as $hari) { 
                    $isToday = ($hari === $hariIni);
                ?>
                <div class="day-column <?= $isToday ? 'today-column' : ''; ?>">
                    <div class="day-header" style="background: <?= $warnaHari[$hari]; ?>;">
                        <?= $hari; ?> <?= $isToday ? '⭐' : ''; ?>
                    </div>
                    <?php if (empty($jadwalPerHari[$hari])) { ?>
                        <div class="empty-day">Tidak ada jadwal</div>
                    <?php } else { 
                        foreach ($jadwalPerHari[$hari] as $m) {
                            echo $m->tampilkanBlokJadwal();
                        }
                    } ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="right-panel">
        <div class="clock-box">
            <div class="time-now" id="jamDigital"><?= date('H:i:s'); ?></div>
            <div class="date-now"><?= date('d M Y'); ?> • <?= $hariIni; ?></div>
        </div>

        <div class="absen-box">
            <div style="display:flex; justify-content:space-between; font-size:12px;">
                <strong>Presensi Harian</strong>
                <span>Hadir: <?= $totalHadir; ?>x</span>
            </div>
            <?php if ($absenHariIni) { ?>
                <div style="margin-top:8px; font-size:12px; background:rgba(255,255,255,0.2); padding:6px; border-radius:8px; text-align:center;">
                    Status hari ini: <strong><?= strtoupper($statusAbsenTeks); ?></strong>
                </div>
            <?php } else { ?>
                <div class="absen-btns">
                    <a href="?absen=Hadir">Hadir</a>
                    <a href="?absen=Izin">Izin</a>
                    <a href="?absen=Sakit">Sakit</a>
                </div>
            <?php } ?>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
            <strong style="font-size:13px;">📋 Daftar PR & Tugas</strong>
            <button onclick="document.getElementById('modalTugas').classList.add('show')" style="background:#2563eb; color:#fff; border:none; padding:3px 8px; border-radius:6px; font-size:11px; cursor:pointer; font-weight:600;">+ PR</button>
        </div>

        <?php if (empty($semuaTugas)) { ?>
            <p style="font-size:12px; color:#94a3b8; text-align:center; margin-top:15px;">Tidak ada PR aktif 🎉</p>
        <?php } else { foreach ($semuaTugas as $t) { ?>
            <div class="tugas-box">
                <a href="?selesai_tugas=<?= $t['id']; ?>" class="btn-done">✓</a>
                <strong><?= $t['nama_mapel']; ?></strong>
                <div style="color:#475569; margin:3px 0;"><?= $t['judul_tugas']; ?></div>
                <small style="color:#d97706;">⏰ <?= $t['deadline']; ?></small>
            </div>
        <?php } } ?>
    </div>

    <div id="modalJadwal" class="modal-overlay">
        <div class="modal-box">
            <h3 style="margin-bottom:15px;">➕ Tambah Jadwal Pelajaran</h3>
            <form method="POST">
                <div class="form-group"><label>Mata Pelajaran</label><input type="text" name="nama" required></div>
                <div class="form-group"><label>Guru Pengajar</label><input type="text" name="guru" required></div>
Hari
Jam Mulai
Jam Selesai

Ruangan
Catatan / Topik

Batal
Simpan Jadwal



📝 Tambah Tugas / PR

Mata Pelajaran
Judul Tugas / PR
Batas Waktu (Deadline)

Batal
Simpan Tugas



const hariSekarang = "";
function updateJamDanLive() {
const now = new Date();
const jam = String(now.getHours()).padStart(2, '0');
const menit = String(now.getMinutes()).padStart(2, '0');
const detik = String(now.getSeconds()).padStart(2, '0');
const elJam = document.getElementById('jamDigital');
if (elJam) {
elJam.innerText = jam + ":" + menit + ":" + detik;
}
const menitSekarang = now.getHours() * 60 + now.getMinutes();
document.querySelectorAll('.timetable-block').forEach(el => {
const hari = el.getAttribute('data-hari');
const mulaiStr = el.getAttribute('data-mulai');
const selesaiStr = el.getAttribute('data-selesai');
if (!mulaiStr || !selesaiStr) return;
const [jm, mm] = mulaiStr.split(':').map(Number);
const [js, ms] = selesaiStr.split(':').map(Number);
const mulai = jm * 60 + mm;
const selesai = js * 60 + ms;
const slot = el.querySelector('.live-slot');
if (hari === hariSekarang && menitSekarang >= mulai && menitSekarang <= selesai) {
el.classList.add('is-live');
if (slot) slot.innerHTML = " SEDANG BERLANGSUNG";
} else {
el.classList.remove('is-live');
if (slot) slot.innerHTML = "";
}
});
}
setInterval(updateJamDanLive, 1000);
updateJamDanLive();
function filterJadwal() {
const kata = document.getElementById('cariMapel').value.toLowerCase();
document.querySelectorAll('.timetable-block').forEach(el => {
const teks = el.getAttribute('data-search') || '';
el.style.display = teks.includes(kata) ? 'block' : 'none';
});
}
function togglePR(checkbox) {
const label = checkbox.closest('.block-note');
if (checkbox.checked) label.classList.add('pr-selesai');
else label.classList.remove('pr-selesai');
}
