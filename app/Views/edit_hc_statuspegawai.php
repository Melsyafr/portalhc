<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!-- Main Content -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Edit Status Pegawai</h1>
</div>

<form action="/hc_statuspegawai_update/<?= $hc_statuspegawai['STSPEG'] ?>" method="post">
    <!-- Dropdown untuk memilih status otomatis -->
    <div class="mb-3">
        <label for="pilih-status" class="form-label">Pilih Status</label>
        <select class="form-control" id="pilih-status" onchange="isiFormEditOtomatis(this.value)">
            <option value="">-- Pilih --</option>
            <option value="1">1 - KARYAWAN AKTIF</option>
            <option value="2">2 - PENSIUN NORMAL</option>
            <option value="3">3 - PENSIUN MENINGGAL</option>
            <option value="4">4 - PDSS</option>
            <option value="5">5 - APS</option>
            <option value="6">6 - PHK</option>
            <option value="7">7 - PENSIUN PK/HN</option>
            <option value="8">8 - DIREKSI AKTIF</option>
            <option value="9">9 - KOMISARIS AKTIF</option>
            <option value="0">0 - SALAH / HAPUS</option>
        </select>
    </div>

    <!-- Form input -->
    <div class="mb-3">
        <label for="stspeg" class="form-label">Status Pegawai</label>
        <input type="text" class="form-control" id="stspeg" name="STSPEG" value="<?= $hc_statuspegawai['STSPEG'] ?>" readonly>
    </div>
    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <input type="text" class="form-control" id="keterangan" name="KETERANGAN" value="<?= $hc_statuspegawai['KETERANGAN'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="xuser" class="form-label">User</label>
        <input type="text" class="form-control" id="xuser" name="XUSER" value="<?= $hc_statuspegawai['XUSER'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="xupdate" class="form-label">Tanggal Update</label>
        <input type="date" class="form-control" id="xupdate" name="XUPDATE" value="<?= $hc_statuspegawai['XUPDATE'] ?>" required>
    </div>

    <!-- Tombol aksi -->
    <div class="modal-footer d-flex justify-content-end gap-2">
        <a href="/hc_statuspegawai" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-success">Update</button>
    </div>
</form>

<!-- Script isi otomatis -->
<script>
function isiFormEditOtomatis(kode) {
    const dataStatus = {
        "1": {STSPEG: "1", KETERANGAN: "KARYAWAN AKTIF"},
        "2": {STSPEG: "2", KETERANGAN: "PENSIUN NORMAL"},
        "3": {STSPEG: "3", KETERANGAN: "PENSIUN MENINGGAL"},
        "4": {STSPEG: "4", KETERANGAN: "PDSS"},
        "5": {STSPEG: "5", KETERANGAN: "APS"},
        "6": {STSPEG: "6", KETERANGAN: "PHK"},
        "7": {STSPEG: "7", KETERANGAN: "PENSIUN PK/HN"},
        "8": {STSPEG: "8", KETERANGAN: "DIREKSI AKTIF"},
        "9": {STSPEG: "9", KETERANGAN: "KOMISARIS AKTIF"},
        "0": {STSPEG: "0", KETERANGAN: "SALAH / HAPUS"},
    };

    if (dataStatus[kode]) {
        document.getElementById('stspeg').value = dataStatus[kode].STSPEG;
        document.getElementById('keterangan').value = dataStatus[kode].KETERANGAN;
        document.getElementById('xuser').value = "SDMINTI";
        document.getElementById('xupdate').value = new Date().toISOString().split('T')[0];
    }
}
</script>
<?= $this->endSection() ?>
