<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!-- Main Content -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Edit Jadwal Kerja</h1>
</div>

<form action="/update_fwaktukerj/<?= $fwaktukerj['KD_SHIFT'] ?>" method="post">
    <div class="mb-3">
        <label for="kd_shift" class="form-label">Kode Shift</label>
        <input type="text" class="form-control" id="kd_shift" name="KD_SHIFT" value="<?= $fwaktukerj['KD_SHIFT'] ?>" readonly>
    </div>
    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <input type="text" class="form-control" id="keterangan" name="KETERANGAN" value="<?= $fwaktukerj['KETERANGAN'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="waktu_awal" class="form-label">Waktu Awal</label>
        <input type="time" class="form-control" id="waktu_awal" name="WAKTU_AWAL" value="<?= $fwaktukerj['WAKTU_AWAL'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="waktu_akhir" class="form-label">Waktu Akhir</label>
        <input type="time" class="form-control" id="waktu_akhir" name="WAKTU_AKHIR" value="<?= $fwaktukerj['WAKTU_AKHIR'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="toleransi" class="form-label">Toleransi</label>
        <input type="time" class="form-control" id="toleransi" name="TOLERANSI" value="<?= $fwaktukerj['TOLERANSI'] ?>" required>
    </div>
    <div class="mb-3">
        <label for="berlaku" class="form-label">Berlaku</label>
        <select class="form-select" id="berlaku" name="BERLAKU" required>
            <option value="1" <?= $fwaktukerj['BERLAKU'] == '1' ? 'selected' : '' ?>>Ya</option>
            <option value="0" <?= $fwaktukerj['BERLAKU'] == '0' ? 'selected' : '' ?>>Tidak</option>
        </select>
    </div>

    <div class="modal-footer d-flex justify-content-end gap-2">
        <a href="/fwaktukerj" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
<?= $this->endSection() ?>
