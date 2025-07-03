<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!-- Main Content -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Tambah Jadwal Kerja Kerja</h1>
</div>

<form action="<?= site_url('fwaktukerj_store') ?>" method="post">
    <div class="mb-3">
        <label for="kodeShift" class="form-label">Kode Shift</label>
          <input type="text" class="form-control" name="KD_SHIFT" id="kd_shift" required>
    </div>

    <div class="mb-3">
        <label for="keterangan" class="form-label">Keterangan</label>
        <input type="text" class="form-control" name="KETERANGAN" id="keterangan" required>
    </div>

    <div class="mb-3">
        <label for="waktuAwal" class="form-label">Waktu Awal</label>
        <input type="time" class="form-control" name="WAKTU_AWAL" id="waktuAwal" required>
    </div>

    <div class="mb-3">
        <label for="waktuAkhir" class="form-label">Waktu Akhir</label>
        <input type="time" class="form-control" name="WAKTU_AKHIR" id="waktuAkhir" required>
    </div>

    <div class="mb-3">
        <label for="toleransi" class="form-label">Toleransi</label>
        <input type="time" class="form-control" name="TOLERANSI" id="toleransi" required>
    </div>

    <div class="mb-3">
        <label for="berlaku" class="form-label">Berlaku</label>
        <select class="form-select" name="BERLAKU" required>
            <option value="1">Ya</option>
            <option value="0">Tidak</option>
        </select>
    </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Tambah</button>
        <a href="/fwaktukerj" class="btn btn-secondary">Kembali</a>
    </div>
</form>
<?= $this->endSection() ?>
