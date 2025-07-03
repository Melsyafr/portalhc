<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
                <h1 class="h2 main-title" style="margin-top: 12px;">Tingkat Jabatan</h1>
                    <!-- Search Form -->
                    <form class="search-form d-flex" role="search" action="" method="get">
                        <input class="form-control me-2" type="search" placeholder="Cari tingkat jabatan..." aria-label="Search" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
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
                <div class="mb-3">
                <?php if (session()->get('role') === 'admin'): ?>
                    <a href="/create_hc_tingkat_jabatan" class="btn btn-success mb-3">Tambah</a>
                </div>  
                <?php endif ;?>
                <div class="table-responsive mt-3">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-light">
                        <thead>
                            <tr>
                                <th>Tingkat Jabatan</th>
                                <th>Keterangan</th>
                                <th>User</th>
                                <th>Update</th>
                                <th>Aksi</th> 
                            </tr>
                        </thead>
                        <tbody>
                        <?php if($hc_tingkat_jabatan): ?>
                            <?php foreach ($hc_tingkat_jabatan as $post): ?>
                            <tr>
                                <td><?= ($post['TINGKATJABATAN']) ?></td>
                                <td><?= ($post['KETERANGAN']) ?></td>
                                <td><?= ($post['XUSER']) ?></td>
                                <td><?= ($post['XUPDATE']) ?></td>
                                <td>
                                <?php if (session()->get('role') === 'admin'): ?>
                                    <a href="edit_hc_tingkat_jabatan/<?= ($post['TINGKATJABATAN']) ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="delete_hc_tingkat_jabatan/<?=($post['TINGKATJABATAN']) ?>" method="POST" class="d-inline">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tingkat jabatan ini?');">Hapus</button>
                                    </form>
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
<?= $this->endSection() ?>