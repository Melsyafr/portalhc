<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal HC</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts (League Spartan) -->
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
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
        }

        .nav-link:hover {
            background-color: #e0e0e0; 
            color: #000; 
        }

        .nav-link.active {
            background-color: #dcdcdc; 
            color: #000; 
        }

        .nav-link i {
            margin-right: 12px;
        }

        .dropdown-menu {
            background-color: #f8f9fa; 
        }

        .caret {
            transition: transform 0.3s ease;
        }

        .collapsed .caret {
            transform: rotate(0deg);
        }

        .caret {
            transform: rotate(-180deg);
        }

        .logout-link {
            color: #dc3545; 
            text-decoration: none; 
            margin-top: auto; 
            padding: 10px 0; 
            display: block; 
        }

        .logout-link:hover {
            color: #c82333; 
            text-decoration: none; 
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .form-label {
            margin-bottom: .5rem;
            margin-top: 20px;
        }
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
                            <a class="nav-link fw-bold" href="<?= site_url('account') ?>">
                                <i class="bi bi-person-circle"></i> Akun
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="<?= site_url('dashboard') ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-bold d-flex align-items-center" href="#" data-bs-toggle="collapse" data-bs-target="#masterdataMenu" aria-expanded="false" aria-controls="masterdataMenu">
                                <i class="bi bi-folder"></i> Masterdata
                                <i class="bi bi-caret-down-fill ms-auto"></i>
                            </a>
                            <ul class="collapse list-unstyled ms-3" id="masterdataMenu">
                                <li><a class="nav-link" href="<?= site_url('fwaktukerj') ?>">Jadwal Kerja (Shift)</a></li>
                                <li><a class="nav-link" href="<?= site_url('hc_statuspegawai') ?>">Status Pegawai</a></li>
                                <li><a class="nav-link" href="<?= site_url('kdtkerj') ?>">Unit Kerja</a></li>
                                <li><a class="nav-link" href="<?= site_url('jobtitle') ?>">Jabatan</a></li>
                                <li><a class="nav-link" href="<?= site_url('hc_tingkat_jabatan') ?>">Tingkat Jabatan</a></li>
                                <li><a class="nav-link" href="<?= site_url('tblijin') ?>">Cuti</a></li>
                                <li><a class="nav-link active" href="<?= site_url('person') ?>">Person</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="<?= site_url('fharilibur') ?>">
                                <i class="bi bi-calendar3"></i> Kalender
                            </a>
                        </li>
                    </ul>
                    <div class="mt-auto">
                        <a class="logout-link fw-bold" href="<?= site_url('logout') ?>">
                            <i class="bi bi-box-arrow-left"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <h5 class="mt-4">Create Person</h5>
                <hr>
                <form action="<?= site_url('person/store') ?>" method="POST" enctype="multipart/form-data">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <input type="text" class="form-control" name="NIPEG" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan</label>
                            <select name="IDJOB" id="IDJOB" class="form-control">
                                <option value="">Pilih Jabatan</option>
                                <?php foreach ($jobtitle as $post): ?>
                                    <option value="<?= $post['IDJOB'] ?>"><?= $post['IDJOB'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" name="NAMA" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Atasan</label>
                            <input type="text" class="form-control" name="NAMA_UP" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit Kerja</label>
                            <select name="KDKERJ" id="KDKRJ" class="form-control">
                                <option value="">Pilih Unit kerja</option>
                                <?php foreach ($kdtkerj as $post): ?>
                                    <option value="<?= $post['KDKRJ'] ?>"><?= $post['KDKRJ'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan Atasan</label>
                            <input type="text" class="form-control" name="IDJOB_UP" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mulai Kerja</label>
                            <input type="date" class="form-control" name="MULKRJ" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIP Atasan</label>
                            <input type="text" class="form-control" name="NIPEG_UP" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Pegawai</label>
                            <select name="STSPEG" id="STSPEG" class="form-control">
                                <option value="">Pilih Status Pegawai</option>
                                <?php foreach ($hc_statuspegawai as $post): ?>
                                    <option value="<?= $post['STSPEG'] ?>"><?= $post['STSPEG'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kode Band</label>
                            <input type="text" class="form-control" name="KODEBAND" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shift Kerja</label>
                            <select name="KD_SHIFT" id="KD_SHIFT" class="form-control">
                                <option value="">Pilih Shift Kerja</option>
                                <?php foreach ($fwaktukerj as $post): ?>
                                    <option value="<?= $post['KD_SHIFT'] ?>"><?= $post['KD_SHIFT'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                        <label for="foto" class="form-label">Unggah Foto</label>
                        <input type="file" class="form-control" name="P_FOTO" required>
                    </div>
                    </div>

                    <h5>Personal Information</h5>
                    <div class="row">
                        <ul class="nav nav-tabs mb-3">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#biodata">Biodata</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#keluarga">Keluarga</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#profil-kompetensi">Profil Kompetensi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#pendidikan">Pendidikan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#riwayat-diklat">Riwayat Diklat</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#riwayat-jabatan">Riwayat Jabatan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#hukuman">Hukuman</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#penghargaan">Penghargaan</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="biodata">
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">Tempat Lahir</label>
                                        <input type="text" class="form-control" name="TMLHR1" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">Kelurahan</label>
                                        <input type="text" class="form-control" name="DSKLR1" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                        <select class="form-control" name="KELMIN" required>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tgl-lahir" class="form-label">Tanggal Lahir</label>
                                        <input type="date" class="form-control" name="TGLHR1" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">Kecamatan</label>
                                        <input type="text" class="form-control" name="KECMT1" required>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">Email</label>
                                        <input type="text" class="form-control" name="E_MAIL" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">Alamat</label>
                                        <input type="text" class="form-control" name="ALMAT1" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">Agama</label>
                                        <input type="text" class="form-control" name="AGAMA" required>
                                    </div>
                                   
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">No HP</label>
                                        <input type="text" class="form-control" name="HP" required>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <label for="tempat-lahir" class="form-label">Kota/Kab</label>
                                        <input type="text" class="form-control" name="KOTA1" required>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Tambah</button>
                    <a href="/person" class="btn btn-secondary">Kembali</a>
                </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>


                      