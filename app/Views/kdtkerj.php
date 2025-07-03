<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
<h1 class="h2 main-title" style="margin-top: 12px;">Unit Kerja</h1>

    <!-- Search Form -->
    <form class="d-flex" role="search" action="" method="get">
        <input class="form-control me-2" type="search" placeholder="Cari unit kerja..." aria-label="Search" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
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
        <div class="mb-3">
            <a href="/create_kdtkerj" class="btn btn-success">Tambah</a>
        </div>
    <?php endif; ?>

    <div class="table-responsive mt-3">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-light">
            <tr>
                <th>Kode Unit Kerja</th>
                <th>Direktorat</th>
                <th>Divisi</th>
                <th>Bagian</th>
                <th>Tingkat Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if($kdtkerj): ?>
                <?php foreach ($kdtkerj as $post): ?>
                    <tr>
                        <td><?= $post['KDKRJ'] ?></td>
                        <td><?= $post['DIREKT'] ?></td>
                        <td><?= $post['DIVISI'] ?></td>
                        <td><?= $post['BAGIAN'] ?></td>
                        <td><?= $post['jabatan_keterangan'] ?? $post['TINGKAT'] ?></td>

                        <td>
                            <a href="view_kdtkerj/<?= $post['KDKRJ'] ?>" class="btn btn-info btn-sm">Detail</a>
                            <?php if (session()->get('role') === 'admin'): ?>
                                <a href="edit_kdtkerj/<?= $post['KDKRJ'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form action="delete_kdtkerj/<?= $post['KDKRJ'] ?>" method="POST" class="d-inline">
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
</div>
<?= $this->endSection() ?>
