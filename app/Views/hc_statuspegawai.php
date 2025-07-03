<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
<h1 class="h2 main-title" style="margin-top: 12px;">Status Pegawai</h1>

    <!-- Search Form -->
    <form class="search-form d-flex" role="search" action="" method="get">
        <input class="form-control me-2" type="search" placeholder="Cari status pegawai..." aria-label="Search" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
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
        <a href="/create_hc_statuspegawai" class="btn btn-success">Tambah</a>
    <?php endif ;?>
</div>

<div class="table-responsive mt-3">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-light">
        <tr>
            <th>Status Pegawai</th>
            <th>Keterangan</th>
            <th>User</th>
            <th>Tanggal Update</th>
            <th>Aksi</th> 
        </tr>
    </thead>
    <tbody>
        <?php if ($hc_statuspegawai): ?>
            <?php foreach ($hc_statuspegawai as $post): ?>
                <tr>
                    <td><?= $post['STSPEG'] ?></td>
                    <td><?= $post['KETERANGAN'] ?></td>
                    <td><?= $post['XUSER'] ?></td>
                    <td><?= $post['XUPDATE'] ?></td>
                    <td>
                        <?php if (session()->get('role') === 'admin'): ?>
                            <a href="edit_hc_statuspegawai/<?= $post['STSPEG'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form action="delete_hc_statuspegawai/<?= $post['STSPEG'] ?>" method="POST" class="d-inline">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Data tidak ditemukan</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
