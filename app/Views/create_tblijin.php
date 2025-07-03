<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ijin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'League Spartan', sans-serif;
            background-color: #ffffff;
            color: #000;
        }

        .sidebar {
            background-color: #f8f9fa;
            color: #000;
            padding-top: 20px;
            border-right: 1px solid #ddd;
        }

        .sidebar h4 {
            color: #000;
        }

        .nav-link {
            color: #000;
            transition: background-color 0.3s ease, color 0.3s ease;
            gap : 10px;
        }

        .nav-link:hover {
            background-color: #e0e0e0;
            color: #000;
        }

        .nav-link.active {
            background-color: #dcdcdc;
            color: #000;
        }

        main {
            padding: 0 40px;
            margin-left: 250px;
            min-height: 100vh;
        }

        .modal-content {
            max-width: 500px;
            background-color: #f2f2f2;
            padding: 20px;
            border-radius: 8px;
            margin: 40px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-align: center;
        }

        .modal-footer .btn {
            margin-right: 10px; 
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar vh-100 position-fixed">
                <div class="d-flex flex-column h-100">
                    <h4 class="text-center fw-bold mb-4">PORTAL HC</h4>
                    <ul class="nav flex-column mb-auto">
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="account">
                                <i class="bi bi-person-circle"></i> Akun
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="dashboard">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-bold d-flex align-items-center" href="#" data-bs-toggle="collapse" data-bs-target="#masterdataMenu" aria-expanded="false" aria-controls="masterdataMenu">
                                <i class="bi bi-folder"></i> Masterdata
                                <i class="bi bi-caret-down-fill ms-auto"></i>
                            </a>
                            <ul class="collapse list-unstyled ms-3" id="masterdataMenu">
                                <li><a class="nav-link" href="fwaktukerj">Jadwal Kerja (Shift)</a></li>
                                <li><a class="nav-link" href="hc_statuspegawai">Status Pegawai</a></li>
                                <li><a class="nav-link" href="kdtkerj">Unit Kerja</a></li>
                                <li><a class="nav-link" href="jobtitle">Jabatan</a></li>
                                <li><a class="nav-link" href="hc_tingkat_jabatan">Tingkat Jabatan</a></li>
                                <li><a class="nav-link active" href="tblijin">Cuti</a></li>
                                <li><a class="nav-link" href="person">Person</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="fharilibur">
                                <i class="bi bi-calendar3"></i> Kalender
                            </a>
                        </li>
                    </ul>
                    <div class="mt-auto">
                        <a class="logout-link fw-bold" href="login">
                            <i class="bi bi-box-arrow-left"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="modal-content">
                    <h1>Tambah Ijin</h1>
                    <form action="/tblijin_store" method="POST">
                        <div class="mb-3">
                            <label for="kd_ijin" class="form-label">Kode Ijin</label>
                            <input type="text" name="KD_IJIN" id="kd_ijin" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_ijin" class="form-label">Jenis Ijin</label>
                            <input type="text" name="JENIS_IJIN" id="jenis_ijin" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="bayar" class="form-label">Bayar</label>
                            <select name="BAYAR" id="bayar" class="form-select">
                                <option value="B">B</option>
                                <option value="T">T</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="kode_sap" class="form-label">Kode SAP</label>
                            <input type="text" name="KODE_SAP" id="kode_sap" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <a href="/tblijin" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan</button>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
