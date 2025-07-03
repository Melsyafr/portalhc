<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Detail Jabatan</h1>
</div>
<main class="px-3 py-5">
    <div class="container d-flex justify-content-center">
        <div class="w-100" style="max-width: 1000px;">
            <div class="bg-white">
                <div class="row">
 <div class="col-md-3 mb-3">
        <label class="form-label">ID Job</label>
        <input type="text" class="form-control" value="<?= $jobtitle['IDJOB'] ?>" readonly>
    </div>

   <div class="col-md-3 mb-3">
        <label class="form-label">Job Title</label>
        <input type="text" class="form-control" value="<?= $jobtitle['JOBTITLE'] ?>" readonly>
    </div>
    
 <div class="col-md-3 mb-3">
        <label class="form-label">Unit Kerja</label>
        <input type="text" class="form-control" value="<?= $jobtitle['NAMAUNIT'] ?? $jobtitle['KDKRJ'] ?>" readonly>

    </div>

    <div class="col-md-3 mb-3">
        <label class="form-label">Tahun</label>
        <input type="text" class="form-control" value="<?= $jobtitle['Z_TAHUN'] ?>" readonly>
    </div>

   <div class="col-md-3 mb-3">
        <label class="form-label">Status</label>
        <input type="text" class="form-control" value="<?= $jobtitle['STS'] == '1' ? 'Aktif' : 'Non Aktif' ?>" readonly>
    </div>

  <div class="col-md-3 mb-3">
           <label class="form-label">Tingkat Jabatan</label>
<input type="text" class="form-control" value="<?= $jobtitle['jabatan_keterangan'] ?? $jobtitle['TINGKATJABATAN'] ?>" readonly>
     </div>

 <div class="col-md-3 mb-3">
        <label class="form-label">ID Job UP</label>
        <input type="text" class="form-control" value="<?= $jobtitle['IDJOB_UP'] ?>" readonly>
    </div>

   <div class="col-md-3 mb-3">
        <label class="form-label">TMT Job Desc</label>
        <input type="text" class="form-control" value="<?= $jobtitle['TMTJOBDESC'] ?>" readonly>
    </div>

 <div class="col-md-3 mb-3">
        <label class="form-label">TST Job Desc</label>
        <input type="text" class="form-control" value="<?= $jobtitle['TSTJOBDESC'] ?>" readonly>
    </div>
     <div class="text-end mt-4">
    <a href="/kdtkerj" class="btn btn-secondary">Kembali</a>
</div>

    </div>
</main>
<?= $this->endSection() ?>
