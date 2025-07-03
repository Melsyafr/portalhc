<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3 class="mb-4">Riwayat Pengajuan Cuti</h3>

    <?php if (session()->getFlashdata('message')) : ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('message') ?>
        </div>
    <?php endif; ?>

    <?php if (isset($sisaKuota)) : ?>
        <div class="alert alert-info py-1 px-2 small" style="max-width: 300px; display: inline-block;">
    Sisa Kuota Cuti Tahunan Anda untuk tahun <?= date('Y') ?>: <strong><?= esc($sisaKuota) ?> hari</strong>
</div>

    <?php endif; ?>

    <?php if (empty($pengajuan)) : ?>
        <div class="alert alert-info">Belum ada pengajuan cuti.</div>
    <?php else : ?>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Kode Ijin</th>
                    <th>Jenis Ijin</th>
                    <th>Dibayar</th>
                    <th>Kode SAP</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Alasan Penolakan</th>
                    <th>Diajukan Pada</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pengajuan as $row) : ?>
                    <tr>
                        <td><?= esc($row['KD_IJIN'] ?? '-') ?></td>
                        <td><?= esc($row['JENIS_IJIN']) ?></td>
                        <td><?= esc($row['BAYAR']) ?></td>
                        <td><?= esc($row['KODE_SAP']) ?></td>
                        <td><?= esc($row['TGL_MULAI'] ?? '-') ?></td>
                        <td><?= esc($row['TGL_SELESAI'] ?? '-') ?></td>
                        <td>
                            <?php if ($row['STATUS'] === 'disetujui') : ?>
                                <span class="badge bg-success">Disetujui</span>
                            <?php elseif ($row['STATUS'] === 'ditolak') : ?>
                                <span class="badge bg-danger">Ditolak</span>
                            <?php else : ?>
                                <span class="badge bg-secondary">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($row['alasan_penolakan'] ?? '-') ?></td>
                        <td><?= isset($row['created_at']) ? date('d-m-Y H:i', strtotime($row['created_at'])) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>