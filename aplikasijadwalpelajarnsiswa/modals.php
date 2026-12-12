<div id="modalJadwal" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0;">Tambah Jadwal Pelajaran</h3>
        <form method="POST">
            <label style="font-size:12px; font-weight:bold;">Hari</label>
            <select name="hari" required>
                <option value="Senin">Senin</option>
                <option value="Selasa">Selasa</option>
                <option value="Rabu">Rabu</option>
                <option value="Kamis">Kamis</option>
                <option value="Jumat">Jumat</option>
                <option value="Sabtu">Sabtu</option>
            </select>
            <input type="text" name="nama_mapel" placeholder="Nama Mata Pelajaran" required>
            <input type="text" name="guru" placeholder="Nama Guru" required>
            <label style="font-size:12px; font-weight:bold;">Jam Mulai & Selesai</label>
            <div style="display:flex; gap:8px;">
                <input type="time" name="jam_mulai" required>
                <input type="time" name="jam_selesai" required>
            </div>
            <input type="text" name="ruangan" placeholder="Ruangan (cth: Lab RPL)" required>
            <input type="text" name="catatan" placeholder="Catatan singkat (opsional)">
            <div style="display:flex; gap:8px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalJadwal').classList.remove('show')" style="padding:8px 14px; border:none; border-radius:6px; cursor:pointer;">Batal</button>
                <button type="submit" name="tambah_jadwal" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="modalTugas" class="modal">
    <div class="modal-content">
        <h3 style="margin-top:0;">Tambah PR / Tugas</h3>
        <form method="POST">
            <input type="text" name="nama_mapel" placeholder="Mata Pelajaran" required>
            <input type="text" name="judul_tugas" placeholder="Detail Tugas / PR" required>
            <label style="font-size:12px; font-weight:bold;">Tanggal Deadline:</label>
            <input type="date" name="deadline" required>
            <div style="display:flex; gap:8px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalTugas').classList.remove('show')" style="padding:8px 14px; border:none; border-radius:6px; cursor:pointer;">Batal</button>
                <button type="submit" name="tambah_tugas" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
