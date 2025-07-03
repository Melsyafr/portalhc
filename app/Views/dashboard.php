<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<style>
    
    .dashboard-header {
        background: linear-gradient(135deg, #1A4472 15%,rgb(244, 245, 247) 75%);
        color: white;
        padding: 30px;
        margin-bottom: 30px;
    }

    .dashboard-header::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: url('<?= base_url('assets/img/logo-inti.png') ?>') no-repeat;
        background-size: contain;
        opacity: 0.1;
    }

    .info-box, .panduan-box {
        background-color: #f8f9fa;
        border-left: 5px solid #1A4472;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .info-box h4,
    .panduan-box h4 {
        color: #1A4472;
        margin-bottom: 15px;
    }

    .quote-box {
        background-color: #e9f1f9;
        border-left: 5px solid #007bff;
        padding: 15px;
        font-style: italic;
        color: #0c3c60;
    }
</style>

<div class="dashboard-header" style="margin-left: -12px; margin-right: -12px;" ;>
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h2">Selamat Datang, <?= session()->get('nama'); ?></h1>
            <p class="mb-0">Hari ini: <strong><?= date('l, d F Y'); ?></strong></p>
        </div>
        <div>
            <img src="<?= base_url('logointi2.png') ?>" alt="Logo INTI" height="50" class="me-3">
            <img src="<?= base_url('logobumn.png') ?>" alt="Logo BUMN" height="20">
        </div>
    </div>
</div>

<?php if (session()->get('role') === 'admin'): ?>
    <div class="row" >
        <div class="col-md-4 col-lg-3 mb-3">
            <a href="<?= site_url('approval') ?>" class="text-decoration-none">
                <div class="card text-white shadow-sm" style="background-color: #1A4472;">
                    <div class="card-body">
                        <h5 class="card-title mb-2">Pengajuan</h5>
                        <p class="card-text display-4"><?= isset($pendingCount) ? $pendingCount : 0 ?></p>
                    </div>
                </div>
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="info-box">
    <h4>💡 Tips Menggunakan HCIS</h4>
    <ul>
        <li>Ajukan cuti minimal H-3 sebelum tanggal mulai.</li>
        <li>Selalu cek jadwal kerja Anda.</li>
        <li>Wajib perbarui data pribadi jika ada perubahan.</li>
    </ul>
</div>


    <!-- Panduan Pengajuan Cuti -->
    <div class="panduan-box">
        <h4>📄 Panduan Pengajuan Cuti</h4>
        <ol>
            <li>Klik menu <strong>Pengajuan Cuti</strong> di sidebar.</li>
            <li>Isi formulir dengan lengkap.</li>
            <li>Klik tombol <strong>Ajukan</strong> untuk mengirim permohonan.</li>
            <li>Permohonan akan ditinjau oleh admin Human Capital.</li>
            <li>Status cuti bisa dilihat di halaman <strong>Riwayat Cuti</strong>.</li>
        </ol>
    </div>

    <!-- Motivasi -->
    <div class="quote-box">
        "Sumber daya manusia adalah aset terpenting dalam perusahaan. Jaga semangat dan terus berkembang!"
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
