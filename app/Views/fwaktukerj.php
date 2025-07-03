<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
<h1 class="h2 main-title" style="margin-top: 12px;">Shift Kerja</h1>

    <!-- Search Form -->
    <form class="search-form d-flex" role="search" action="" method="get">
        <input class="form-control me-2" type="search" placeholder="Cari shift kerja..." aria-label="Search" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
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
        <a href="/create_fwaktukerj" class="btn btn-success">Tambah</a>
    <?php endif ;?>
</div>
    <div class="table-responsive mt-3">
        <table class="table table-striped table-hover text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode Shift</th>
                    <th>Keterangan</th>
                    <th>Waktu Awal</th>
                    <th>Waktu Akhir</th>
                    <th>Toleransi</th>
                    <th>Berlaku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($fwaktukerj): ?>
                    <?php foreach ($fwaktukerj as $post): ?>
                        <tr>
                            <td><?= $post['KD_SHIFT'] ?></td>
                            <td><?= $post['KETERANGAN'] ?></td>
                            <td><?= $post['WAKTU_AWAL'] ?></td>
                            <td><?= $post['WAKTU_AKHIR'] ?></td>
                            <td><?= $post['TOLERANSI'] ?></td>
                            <td><?= $post['BERLAKU'] == '1' ? 'Ya' : 'Tidak' ?></td>
                            <td>
                                <?php if (session()->get('role') === 'admin'): ?>
                                    <a href="edit_fwaktukerj/<?= $post['KD_SHIFT'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="delete_fwaktukerj/<?= $post['KD_SHIFT'] ?>" method="POST" class="d-inline">
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</button>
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
