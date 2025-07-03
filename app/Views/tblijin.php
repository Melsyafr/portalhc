<?= $this->extend('layout') ?> 
<?= $this->section('content') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Data Ijin Cuti</h1>

    <!-- Search Form -->
    <form class="d-flex" role="search" action="" method="get">
        <input class="form-control me-2" type="search" placeholder="Cari cuti..." aria-label="Search" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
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
                <th>Kode Ijin</th>
                <th>Nama</th>
                <th>NIPEG</th>
                <th>Jenis Ijin</th>
                <th>Bayar</th>
                <th>Kode SAP</th>
                 <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Status</th>
                <th>Alasan Penolakan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if($tblijin): ?>
                <?php foreach ($tblijin as $post): ?>
                <tr>
                    <td><?= esc($post['KD_IJIN']) ?></td>
                    <td><?= esc($post['NAMA']) ?></td>
                    <td><?= esc($post['NIPEG']) ?></td>           
                    <td><?= esc($post['JENIS_IJIN']) ?></td>
                    <td><?= esc($post['BAYAR']) ?></td>
                                 <td><?= esc($post['KODE_SAP']) ?></td>
                     <td><?= esc($post['TGL_MULAI']) ?></td>
                    <td><?= esc($post['TGL_SELESAI']) ?></td>
                    <td>
                        <?php if ($post['STATUS'] == 'disetujui'): ?>
                            <span class="badge bg-success">Disetujui</span>
                        <?php elseif ($post['STATUS'] == 'ditolak'): ?>
                            <span class="badge bg-danger">Ditolak</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($post['alasan_penolakan'] ?? '-') ?></td>
                    <td>
                        <?php if (session()->get('role') === 'admin'): ?>
    <form action="<?= site_url('delete_tblijin/' . $post['KD_IJIN']) ?>" method="post" onsubmit="return confirm('Anda yakin ingin menghapus data ini?');">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
    </form>
<?php endif; ?>

                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="11" class="text-center">Data tidak ditemukan</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
