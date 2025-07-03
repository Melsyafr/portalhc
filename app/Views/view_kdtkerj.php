<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Detail Unit Kerja</h1>
</div>
<main class="px-3 py-5">
    <div class="container d-flex justify-content-center">
        <div class="w-100" style="max-width: 1000px;">
            <div class="bg-white">
                <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Kode Kerja</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['KDKRJ'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Direktorat</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['DIREKT'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Divisi</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['DIVISI'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Bagian</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['BAGIAN'] ?>" readonly>
            </div>
        
            <div class="col-md-3 mb-3">
                <label class="form-label">Status</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['STS'] == '1' ? 'Aktif' : 'Non Aktif' ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tahun</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TAHUN'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Kode Kerja UP</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['KDKRJ_UP'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tanggal Mulai Terhitung</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TMT_UNIT'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Tanggat Selesai Terhitung </label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TST_UNIT'] ?>" readonly>
            </div>
                 <div class="col-md-3 mb-3">
           <label class="form-label">Tingkat Jabatan</label>
<input type="text" class="form-control" value="<?= $kdtkerj['jabatan_keterangan'] ?? $kdtkerj['TINGKAT'] ?>" readonly>
     </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Nama Unit</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['NAMAUNIT'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">SAP Singkatan</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['SAPSINGK'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">CJ Number</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['CJNUMBER'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Cost Center</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['COST_CENTER'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Flag GL</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['FLAG_GL'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">SAP Divisi</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['SAPDIVISI'] ?>" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">GL Account</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['GL_ACCOUNT'] ?>" readonly>
            </div>
        </div>
        <div class="text-end mt-4">
    <a href="/kdtkerj" class="btn btn-secondary">Kembali</a>
</div>

    </div>
</main>
<?= $this->endSection() ?>
