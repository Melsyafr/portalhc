<nav class="col-md-3 col-lg-2 sidebar" style="background-color: #1A4472; min-height: 100vh; overflow-y: auto;">
    <div class="d-flex flex-column h-100 p-3">
        <h4 class="fw-bold mb-0 text-center" style="color: #00A9E0;">PORTAL HC</h4>
        <p class="text-center text-white mb-4">HCIS PT. INTI</p>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/dashboard">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>

            <?php if (session()->get('role') === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" data-bs-toggle="collapse" href="#masterdataMenu" role="button" aria-expanded="false" aria-controls="masterdataMenu">
                        <i class="bi bi-folder"></i> Masterdata
                        <i class="bi bi-caret-down-fill ms-auto"></i>
                    </a>
                    <div class="collapse" id="masterdataMenu">
                        <ul class="nav flex-column ms-3">
                            <li><a class="nav-link text-white" href="/hc_tingkat_jabatan">Tingkat Jabatan</a></li>
                            <li><a class="nav-link text-white" href="/kdtkerj">Unit Kerja</a></li>
                            <li><a class="nav-link text-white" href="/jobtitle">Jabatan</a></li>
                            <li><a class="nav-link text-white" href="/hc_statuspegawai">Status Pegawai</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/approval">
                        <i class="bi bi-check-circle"></i> Approval
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/tblijin">
                        <i class="bi bi-calendar-check"></i> Data Cuti
                    </a>
                </li>
            <?php endif; ?>

            <?php if (session()->get('role') === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/person">
                        <i class="bi bi-person"></i> Person
                    </a>
                </li>
            <?php elseif (session()->get('role') === 'user'): ?>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/view_person">
                        <i class="bi bi-person"></i> Person
                    </a>
                </li>
            <?php endif; ?>

            <?php if (session()->get('role') === 'user'): ?>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/pengajuan_cuti">
                        <i class="bi bi-calendar-check"></i> Pengajuan Cuti
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/status_cuti">
                        <i class="bi bi-calendar-check"></i> Riwayat Pengajuan Cuti
                    </a>
                </li>
            <?php endif; ?>

            <li class="nav-item">
                <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/fwaktukerj">
                    <i class="bi bi-clock"></i> Jadwal Kerja
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold text-white d-flex align-items-center gap-2" href="/fharilibur">
                    <i class="bi bi-calendar3"></i> Kalender
                </a>
            </li>
        </ul>

        <div class="mt-auto pt-3 border-top border-white">
            <a class="nav-link fw-bold text-white" href="/logout">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>
</nav>
