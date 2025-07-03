<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
                <h1 class="h2 main-title" style="margin-top: 12px;">Person</h1>
                    <!-- Search Form -->
                    <form class="d-flex" role="search" action="" method="get">
                        <input class="form-control me-2" type="search" placeholder="Cari person..." aria-label="Search" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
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
                
               
                     <div class="table-responsive mt-3">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-light">
            <tr>
                                <th>NIPEG</th>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>Jabatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if($person): ?>
                            <?php foreach ($person as $post): ?>
                            <tr>
                                <td><?= $post['NIPEG'] ?></td>
                                <td><?= $post['NAMA'] ?></td>
                                <td><?= $post['status_keterangan'] ?? $post['STSPEG'] ?></td>
                                <td><?= $post['JOBTITLE'] ?? $post['IDJOB'] ?></td>

                                <td>
                                    <a href="view_person/<?= $post['NIPEG'] ?>" class="btn btn-info btn-sm">Detail</a>
                                    <?php if (session()->get('role') === 'admin'): ?>
                                    <a href="edit_person/<?= $post['NIPEG'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="delete_person/<?= $post['NIPEG']?>" method="POST" class="d-inline">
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
