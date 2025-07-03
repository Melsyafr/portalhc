<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Daftar Pengajuan Cuti</h1>
</div>

<?php if (session()->getFlashdata('message')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
<?php endif; ?>

<div class="table-responsive mt-3">
    <table class="table table-striped table-hover text-center align-middle">
        <thead class="table-light">
            <tr>
                <th>Nama</th>
                <th>NIPEG</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Jenis Ijin</th>
                <th>Bayar</th>
                <th>Kode SAP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($approval)) : ?>
                <?php foreach ($approval as $item): ?>
                    <tr>
                        
                        <td><?= esc($item['NAMA']) ?></td>
                        <td><?= esc($item['NIPEG']) ?></td>
                      
                         <td><?= esc($item['TGL_MULAI']) ?></td>
                        <td><?= esc($item['TGL_SELESAI']) ?></td>
                          <td><?= esc($item['JENIS_IJIN']) ?></td>
                        <td><?= esc($item['BAYAR']) ?></td>
                        <td><?= esc($item['KODE_SAP']) ?></td>
                        <td>
                            <form action="/approval/setujui/<?= $item['id'] ?>" method="post" class="d-inline">
                                <button class="btn btn-success btn-sm" onclick="return confirm('Setujui pengajuan ini?')">Setujui</button>
                            </form>

                            <form action="/approval/tolak/<?= $item['id'] ?>" method="post" class="d-inline" onsubmit="return tolakForm(this);">
                                <input type="hidden" name="alasan_penolakan" value="">
                                <button class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="8" class="text-center">Tidak ada pengajuan</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal atau Prompt Alasan Penolakan -->
<script>
function tolakForm(form) {
    var alasan = prompt('Masukkan alasan penolakan:');
    if (alasan === null || alasan.trim() === '') {
        alert('Penolakan dibatalkan karena tidak ada alasan.');
        return false; // batal submit
    }
    form.alasan_penolakan.value = alasan;
    return true; // lanjut submit
}
</script>

<?= $this->endSection() ?>
