
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
            <!-- Main content -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
                <h1 class="h2 main-title" style="margin-top: 12px;">Jabatan</h1>

                    <!-- Search Form -->
                    <form class="d-flex" role="search" action="" method="get">
                        <input class="form-control me-2" type="search" placeholder="Cari jobtitle..." aria-label="Search" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
                        <button class="btn btn-outline-success" type="submit">Cari</button>
                    </form>
                </div>
                      <!-- Flashdata Messages -->
                      <?php if (session()->getFlashdata('message')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('message') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <div class="container mt-4">
                    <div class="mb-3">
                    <?php if (session()->get('role') === 'admin'): ?>
                        <a href="/create_jobtitle"  class="btn btn-success">Tambah</a>
                    </div>
                        <?php endif; ?>
                    
    <div class="table-responsive mt-3">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                                <th>ID JOB</th>
                                <th>Job Title</th>
                                <th>Unit Kerja</th>
                                <th>Tahun</th>
                                <th>Status</th>
                                <th>Aksi</th>
                                </tr>
                        </thead>
                        <tbody>
                        <?php if($jobtitle): ?>
                            <?php foreach ($jobtitle as $post): ?>
                            <tr>
                                <td><?= $post['IDJOB'] ?></td>
                                <td><?= $post['JOBTITLE'] ?></td>
                                <td><?= $post['NAMAUNIT'] ?? $post['KDKRJ'] ?></td>
                                <td><?= $post['Z_TAHUN'] ?></td>
                                <td><?= $post['STS'] == '1' ? 'Aktif' : 'Non Aktif' ?></td>
                                <td>
                                    <a href="view_jobtitle/<?= $post['IDJOB'] ?>" class="btn btn-info btn-sm">Detail</a>
                                    <?php if (session()->get('role') === 'admin'): ?>
                                    <a href="edit_jobtitle/<?= $post['IDJOB'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="delete_jobtitle/<?= $post['IDJOB'] ?>" method="POST" class="d-inline">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus data ini?');">Hapus</button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                    <td colspan="7" class="text-center">Data tidak ditemukan</td>
                </tr>
            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>

    <?= $this->endSection() ?>