<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Edit Tingkat Jabatan</h1>
</div>

<form action="/hc_tingkat_jabatan_update/<?= $hc_tingkat_jabatan['TINGKATJABATAN'] ?>" method="POST">
    <div class="mb-3">
        <label for="pilih-tingkat" class="form-label">Pilih Tingkat Jabatan</label>
        <select class="form-control" id="pilih-tingkat" name="TINGKATJABATAN" required>
            <option value="">-- Pilih --</option>
            <option value="000" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '000' ? 'selected' : '' ?>>000 - Direksi</option>
            <option value="001" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '001' ? 'selected' : '' ?>>001 - Kepala SBU</option>
            <option value="002" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '002' ? 'selected' : '' ?>>002 - Kepala Divisi</option>
            <option value="003" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '003' ? 'selected' : '' ?>>003 - Kepala Urusan</option>
            <option value="004" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '004' ? 'selected' : '' ?>>004 - Kepala Bagian</option>
            <option value="005" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '005' ? 'selected' : '' ?>>005 - Kepala Seksi</option>
            <option value="006" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '006' ? 'selected' : '' ?>>006 - Staf</option>
            <option value="007" <?= $hc_tingkat_jabatan['TINGKATJABATAN'] == '007' ? 'selected' : '' ?>>007 - Ahli Tingkat </option>
        </select>
    </div>

    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <input type="text" class="form-control" id="keterangan" name="KETERANGAN" value="<?= $hc_tingkat_jabatan['KETERANGAN'] ?>" required>
    </div>

    <div class="mb-3">
        <label for="xuser" class="form-label">User</label>
        <input type="text" class="form-control" id="xuser" name="XUSER" value="<?= $hc_tingkat_jabatan['XUSER'] ?>" required>
    </div>

    <div class="mb-3">
        <label for="xupdate" class="form-label">Update</label>
        <input type="datetime-local" class="form-control" id="xupdate" name="XUPDATE" value="<?= date('Y-m-d\TH:i', strtotime($hc_tingkat_jabatan['XUPDATE'])) ?>" required>
    </div>

    <div class="modal-footer d-flex justify-content-end gap-2">
        <a href="/hc_tingkat_jabatan" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-warning">Update</button>
    </div>
</form>
<?= $this->endSection() ?>
