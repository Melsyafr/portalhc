<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <h2 class="text-center mb-4">🗓️ Kalender Kerja</h2>

    <?php if (session()->get('role') === 'admin'): ?>
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Upload Data Kalender</h5>
            <form action="<?= base_url('fharilibur/uploadExcel') ?>" method="post" enctype="multipart/form-data" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="file" class="form-control form-control-sm" name="excel_file" accept=".xls, .xlsx" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary btn-sm w-100" type="submit">Upload</button>
                </div>
                <div class="col-md-4">
                    <a href="<?= base_url('format_excel_kosong.xlsx') ?>" target="_blank" class="btn btn-outline-secondary btn-sm w-100">📥 Unduh Format Excel</a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="<?= base_url('fharilibur/search') ?>" method="get" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="startDate" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" name="startDate" id="startDate" required>
                </div>
                <div class="col-md-5">
                    <label for="endDate" class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" name="endDate" id="endDate" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100" type="submit">🔍 Cari</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Lihat Kalender Tahun:</h5>
            <form action="<?= base_url('fharilibur') ?>" method="get" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <select name="tahun" id="selectTahun" class="form-select form-select-sm">
                        <?php
                        $currentYear = date('Y'); // Tahun saat ini (2025)
                        $startYear = 2020; // Contoh tahun awal
                        $endYear = $currentYear + 5; // Hingga 5 tahun ke depan

                        for ($y = $startYear; $y <= $endYear; $y++) {
                            $selected = ($y == ($tahun ?? $currentYear)) ? 'selected' : '';
                            echo "<option value='{$y}' {$selected}>{$y}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-info btn-sm w-100" type="submit">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center" id="kalenderTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <?php if (session()->get('role') === 'admin'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="kalenderBody">
                        <?php if ($fharilibur): ?>
                            <?php 
                                $totalKerja = 0;
                                $totalLibur = 0;
                                $totalWeekend = 0;
                            ?>
                            <?php foreach ($fharilibur as $index => $post): ?>
                                <?php
                                    $badge = '';
                                    if ($post['STS_LIBUR'] === 'K') {
                                        $badge = '<span class="badge bg-success">Hari Kerja</span>';
                                        $totalKerja++;
                                    } elseif ($post['STS_LIBUR'] === 'R') {
                                        $badge = '<span class="badge bg-danger">Hari Libur</span>';
                                        $totalLibur++;
                                    } elseif ($post['STS_LIBUR'] === '*') {
                                        $badge = '<span class="badge bg-secondary">Weekend</span>';
                                        $totalWeekend++;
                                    }
                                ?>
                                <tr class="data-row" data-index="<?= $index ?>" title="<?= $post['KETERANGAN'] ?>">
                                    <td><?= date('d-m-Y', strtotime($post['TANGGAL'])) ?></td>
                                    <td><?= $badge ?></td>
                                    <td><?= $post['KETERANGAN'] ?></td>
                                    <td>
                                        <?php if (session()->get('role') === 'admin'): ?>
                                            <a href="<?= base_url('edit_fharilibur/'.$post['TANGGAL']) ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">Tidak ada data untuk ditampilkan</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="row text-center mt-4">
                <div class="col-md-4">
                    <div class="alert alert-success">Total Hari Kerja: <strong><?= $totalKerja ?></strong></div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-danger">Total Hari Libur: <strong><?= $totalLibur ?></strong></div>
                </div>
                <div class="col-md-4">
                    <div class="alert alert-secondary">Total Weekend: <strong><?= $totalWeekend ?></strong></div>
                </div>
            </div>

            <?php if (count($fharilibur) > 9): ?>
            <div class="text-center mt-3">
                <button id="prevBtn" class="btn btn-outline-secondary btn-sm">‹ Sebelumnya</button>
                <span id="pageIndicator" class="mx-2">Halaman 1</span>
                <button id="nextBtn" class="btn btn-outline-secondary btn-sm">Selanjutnya ›</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const rows = document.querySelectorAll(".data-row");
    const rowsPerPage = 9;
    let currentPage = 1;
    const totalPages = Math.ceil(rows.length / rowsPerPage);
    const prevBtn = document.getElementById("prevBtn");
    const nextBtn = document.getElementById("nextBtn");
    const pageIndicator = document.getElementById("pageIndicator");

    function showPage(page) {
        rows.forEach((row, index) => {
            row.style.display = (index >= (page - 1) * rowsPerPage && index < page * rowsPerPage) ? "" : "none";
        });
        pageIndicator.textContent = "Halaman " + page;
        prevBtn.disabled = page === 1;
        nextBtn.disabled = page === totalPages;
    }

    if (rows.length > 0) {
        showPage(currentPage);
        prevBtn.addEventListener("click", function () {
            if (currentPage > 1) {
                currentPage--;
                showPage(currentPage);
            }
        });

        nextBtn.addEventListener("click", function () {
            if (currentPage < totalPages) {
                currentPage++;
                showPage(currentPage);
            }
        });
    }
});
</script>

<style>
    .data-row:hover {
        cursor: pointer;
        background-color: #f1f1f1;
    }
</style>

<?= $this->endSection() ?>