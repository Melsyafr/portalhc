<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@400;700&display=swap" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'League Spartan', sans-serif;
            background-color: #ffffff;
            color: #000;
        }
        .account-container {
            max-width: 600px;
            margin: 80px auto;
            background-color: #f8f9fa;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-label {
            font-weight: 600;
            color: #555;
        }
        .form-control {
            background-color: #e9ecef;
            border-radius: 5px;
            color: #495057;
            font-size: 1rem;
            font-weight: 500;
        }
        .form-control[readonly] {
            background-color: #e9ecef;
            opacity: 1;
        }
        .btn-primary, .btn-secondary {
            border-radius: 5px;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px 30px;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
            padding: 10px 30px;
        }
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
                            <a class="nav-link fw-bold active" href="account">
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
                                <li><a class="nav-link" href="tblijin">Cuti</a></li>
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
                        <a class="logout-link fw-bold" href="logout">
                            <i class="bi bi-box-arrow-left"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>

    <div class="account-container">
        <h2 class="text-center mb-4"> Akun </h2>
        <form>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" value="<?= session()->get('username') ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" value="********" readonly>
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <input type="text" class="form-control" id="role" value="<?= session()->get('role') ?>" readonly>
            </div>
        </form>
    </div>

    <!-- Bootstrap JS (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>