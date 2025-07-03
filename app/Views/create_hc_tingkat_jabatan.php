<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Tambah Tingkat Jabatan</h1>
</div>

<form action="/hc_tingkat_jabatan/store" method="POST">
    <div class="mb-3">
        <label for="pilih-tingkat" class="form-label">Pilih Tingkat Jabatan</label>
        <select class="form-control" id="pilih-tingkat" onchange="isiFormOtomatis(this.value)" required>
            <option value="">-- Pilih --</option>
            <option value="000">000 - Direksi</option>
            <option value="001">001 - Kepala SBU</option>
            <option value="002">002 - Kepala Divisi</option>
            <option value="003">003 - Kepala Bagian</option>
            <option value="004">004 - Kepala Urusan</option>
            <option value="005">005 - Kepala Seksi</option>
            <option value="006">006 - Staff</option>
            <option value="007">007 - Ahli Tingkat </option>
        </select>
    </div>

    <div class="mb-3">
        <label for="tingkatjabatan" class="form-label">Tingkat Jabatan</label>
        <input type="text" class="form-control" id="tingkatjabatan" name="TINGKATJABATAN" required readonly>
    </div>

    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <input type="text" class="form-control" id="keterangan" name="KETERANGAN" required readonly>
    </div>

    <div class="mb-3">
        <label for="xuser" class="form-label">User</label>
        <input type="text" class="form-control" id="xuser" name="XUSER" value="<?= session('username') ?? 'SDMINTI' ?>" required readonly>
    </div>

    <div class="mb-3">
        <label for="xupdate" class="form-label">Update</label>
        <input type="datetime-local" class="form-control" id="xupdate" name="XUPDATE" required readonly>
    </div>

    <div class="modal-footer d-flex justify-content-end gap-2">
        <a href="/jobtitle" class="btn btn-secondary">Tutup</a>
        <button type="submit" class="btn btn-success">Simpan</button>
    </div>
</form>

<script>
function isiFormOtomatis(kode) {
    const dataJabatan = {
        "000": { tingkatjabatan: "000", keterangan: "Direksi" },
        "001": { tingkatjabatan: "001", keterangan: "Kepala SBU" },
        "002": { tingkatjabatan: "002", keterangan: "Kepala Divisi" },
        "003": { tingkatjabatan: "003", keterangan: "Kepala Bagian " },
        "004": { tingkatjabatan: "004", keterangan: "Kepala Urusan" },
        "005": { tingkatjabatan: "005", keterangan: "Kepala Seksi " },
        "006": { tingkatjabatan: "006", keterangan: "Staff" },
        "007": { tingkatjabatan: "007", keterangan: "Ahli Tingkat " },
    };

    if (dataJabatan[kode]) {
        document.getElementById('tingkatjabatan').value = dataJabatan[kode].tingkatjabatan;
        document.getElementById('keterangan').value = dataJabatan[kode].keterangan;
        document.getElementById('xupdate').value = new Date().toISOString().slice(0, 16);
    } else {
        document.getElementById('tingkatjabatan').value = "";
        document.getElementById('keterangan').value = "";
        document.getElementById('xupdate').value = "";
    }
}
</script>

<?= $this->endSection() ?>
