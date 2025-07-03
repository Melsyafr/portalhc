<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!-- Main Content -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Tambah Jabatan</h1>
</div>

<form action="/jobtitle/store" method="post">
    <div class="container-fluid">
        <!-- Row pertama -->
        <div class="row">
            <!-- ID Job -->
            <div class="col-md-3 mb-3">
                <label class="form-label">ID Job</label>
                <input type="text" name="IDJOB" id="IDJOB" class="form-control" readonly>
            </div>
            <!-- Job Title -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Job Title</label>
                <select name="JOBTITLE" id="JOBTITLE" class="form-control" required>
                    <option value="">Pilih Job Title</option>
                    <option value="ACCOUNT MANAGER">ACCOUNT MANAGER</option>
                    <option value="JUNIOR ACCOUNT MANAGER">JUNIOR ACCOUNT MANAGER</option>
                    <option value="OFFICER SALES & MARKETING">OFFICER SALES & MARKETING</option>
                    <option value="SENIOR BUSSINES DEVELOPER">SENIOR BUSSINES DEVELOPER</option>
                    <option value="EXECUTIVE BUSSINES DEVELOPER DPK">EXECUTIVE BUSSINES DEVELOPER DPK</option>
                </select>
            </div>
            <!-- Unit Kerja -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Unit Kerja</label>
                <select name="KDKRJ" id="KDKRJ" class="form-control">
                    <option value="">Pilih Unit Kerja</option>
                    <?php foreach ($kdtkerj as $post): ?>
                        <option value="<?= $post['KDKRJ'] ?>"><?= $post['NAMAUNIT'] ?> (<?= $post['KDKRJ'] ?>)</option>

                    <?php endforeach; ?>
                </select>
            </div>
            <!-- ID Job Up -->
            <div class="col-md-3 mb-3">
                <label class="form-label">ID Job Up</label>
                <input type="text" name="IDJOB_UP" id="IDJOB_UP" class="form-control" readonly>
            </div>
        </div>

        <!-- Row kedua -->
        <div class="row">
            <!-- TMT Job Desc -->
            <div class="col-md-3 mb-3">
                <label class="form-label">TMT Job Desc</label>
                <input type="date" name="TMTJOBDESC" class="form-control">
            </div>
            <!-- TST Job Desc -->
            <div class="col-md-3 mb-3">
                <label class="form-label">TST Job Desc</label>
                <input type="date" name="TSTJOBDESC" class="form-control">
            </div>
            <!-- Tahun -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Tahun</label>
                <input type="text" name="Z_TAHUN" class="form-control" required>
            </div>
            <!-- Status -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Status</label>
                <select name="STS" class="form-select">
                    <option value="1">Aktif</option>
                    <option value="0">Non Aktif</option>
                </select>
            </div>
        </div>

        <!-- Row ketiga -->
        <div class="row">
            <!-- Tingkat Jabatan -->
            <div class="col-md-3 mb-3">
                <label class="form-label">Tingkat Jabatan</label>
                <select name="TINGKATJABATAN" id="TINGKATJABATAN" class="form-control">
                    <option value="">Pilih Tingkat Jabatan</option>
                    <?php foreach ($hc_tingkat_jabatan as $post): ?>
                       <option value="<?= $post['TINGKATJABATAN'] ?>"><?= $post['KETERANGAN'] ?> (<?= $post['TINGKATJABATAN'] ?>)</option>

                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <div class="modal-footer d-flex justify-content-end gap-2">
        <a href="/jobtitle" class="btn btn-secondary">Tutup</a>
        <button type="submit" class="btn btn-success">Simpan</button>
    </div>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const jobTitleSelect = document.getElementById('JOBTITLE');
        const idJobInput = document.getElementById('IDJOB');
        const idJobUpInput = document.getElementById('IDJOB_UP');

        const jobData = {
            "ACCOUNT MANAGER": { idjob: "JOB001", idjob_up: "JOB000" },
            "JUNIOR ACCOUNT MANAGER": { idjob: "JOB002", idjob_up: "JOB001" },
            "OFFICER SALES & MARKETING": { idjob: "JOB003", idjob_up: "JOB002" },
            "SENIOR BUSSINES DEVELOPER": { idjob: "JOB004", idjob_up: "JOB002" },
            "EXECUTIVE BUSSINES DEVELOPER DPK": { idjob: "JOB005", idjob_up: "JOB004" }
        };

        jobTitleSelect.addEventListener('change', function () {
            const selected = this.value;
            if (jobData[selected]) {
                idJobInput.value = jobData[selected].idjob;
                idJobUpInput.value = jobData[selected].idjob_up;
            } else {
                idJobInput.value = '';
                idJobUpInput.value = '';
            }
        });
    });
</script>

<?= $this->endSection() ?>
