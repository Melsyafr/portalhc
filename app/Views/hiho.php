<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Unit Kerja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 p-4 bg-white shadow rounded" style="max-width: 800px;">
        <h1 class="text-center mb-4">Detail Unit Kerja</h1>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kode Kerja</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['KDKRJ'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Takah</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TAKAH'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Direktorat</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['DIREKT'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Divisi</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['DIVISI'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Bagian</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['BAGIAN'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Urusan</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['URUSAN'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Status</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['STS'] == '1' ? 'Aktif' : 'Non Aktif' ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tahun</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TAHUN'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kode Kerja UP</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['KDKRJ_UP'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">TMT Unit</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TMT_UNIT'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">TST Unit</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TST_UNIT'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tingkat</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['TINGKAT'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Unit</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['NAMAUNIT'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Flag</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['FLAG'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">SAP Singkatan</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['SAPSINGK'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">CJ Number</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['CJNUMBER'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Cost Center</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['COST_CENTER'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Flag GL</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['FLAG_GL'] ?>" readonly>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">SAP Divisi</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['SAPDIVISI'] ?>" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">GL Account</label>
                <input type="text" class="form-control" value="<?= $kdtkerj['GL_ACCOUNT'] ?>" readonly>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="/kdtkerj" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
