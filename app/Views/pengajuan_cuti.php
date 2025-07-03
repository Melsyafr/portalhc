<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Ajukan Cuti</h1>
</div>

<?php if (session()->getFlashdata('message')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('message') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif ?>

<div class="container mt-4">
    <form action="<?= base_url('approval/ajukan') ?>" method="post" id="formPengajuanCuti">
        <div class="mb-3">
            <label for="jenis_ijin" class="form-label">Jenis Ijin</label>
            <select class="form-control" id="jenis_ijin" name="JENIS_IJIN" required onchange="updateForm()">
                <option value="">-- Pilih Jenis Ijin --</option>
                <option value="Cuti Tahunan">Cuti Tahunan</option>
                <option value="Cuti Besar">Cuti Besar</option>
                <option value="Cuti Melahirkan">Cuti Melahirkan</option>
                <option value="Cuti Sakit">Cuti Sakit</option>
                <option value="Cuti Penting">Cuti Penting</option>
                <option value="Cuti Tanpa Gaji">Cuti Tanpa Gaji</option>
                <option value="Izin Menikah">Izin Menikah</option>
                <option value="Izin Anak Menikah">Izin Anak Menikah</option>
                <option value="Izin Khitanan / Baptis">Izin Khitanan / Baptis</option>
                <option value="Izin Keluarga Meninggal">Izin Keluarga Meninggal</option>
                <option value="Izin Haji / Umroh">Izin Haji / Umroh</option>
                <option value="Izin Tugas Belajar">Izin Tugas Belajar</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="bayar" class="form-label">Bayar</label>
            <input type="text" class="form-control" id="bayar" name="BAYAR" readonly required>
        </div>

        <div class="mb-3">
            <label for="kode_sap" class="form-label">Kode SAP</label>
            <input type="text" class="form-control" id="kode_sap" name="KODE_SAP" readonly required>
        </div>
        <div class="mb-3">
            <label for="tgl_mulai">Tanggal Mulai</label>
            <input type="date" name="TGL_MULAI" id="tgl_mulai" required>
        </div>
        <div class="mb-3">
            <label for="tgl_selesai">Tanggal Selesai</label>
            <input type="date" name="TGL_SELESAI" id="tgl_selesai" required>
        </div>
        <button type="submit" class="btn btn-primary" id="submitButton">Ajukan</button>
    </form>
</div>

<script>
    // Dapatkan sisa kuota dari PHP dan simpan di variabel JavaScript
    // Pastikan $sisaKuotaTahunan dikirim dari controller formPengajuan()
    const sisaKuotaTahunan = <?= json_encode($sisaKuotaTahunan ?? 12) ?>;

    function updateForm() {
        var jenisIjin = document.getElementById("jenis_ijin").value;
        var kodeSAP = "";
        var bayar = "";
        var submitButton = document.getElementById("submitButton");
        var tanggalMulaiInput = document.getElementById('tgl_mulai');
        var tanggalSelesaiInput = document.getElementById('tgl_selesai');

        // Reset state (aktifkan kembali tombol dan input tanggal)
        submitButton.disabled = false;
        tanggalMulaiInput.disabled = false;
        tanggalSelesaiInput.disabled = false;

        switch (jenisIjin) {
            case "Cuti Tahunan":
                kodeSAP = "1001";
                bayar = "Ya";
                // Periksa kuota cuti tahunan
                if (sisaKuotaTahunan <= 0) {
                    alert('Maaf, Anda tidak dapat mengajukan Cuti Tahunan karena kuota Anda sudah habis untuk tahun ini.');
                    submitButton.disabled = true; // Nonaktifkan tombol submit
                    tanggalMulaiInput.disabled = true; // Nonaktifkan input tanggal
                    tanggalSelesaiInput.disabled = true; // Nonaktifkan input tanggal
                }
                break;
            case "Cuti Besar":
                kodeSAP = "1002";
                bayar = "Ya";
                break;
            case "Cuti Melahirkan":
                kodeSAP = "1003";
                bayar = "Ya";
                break;
            case "Cuti Sakit":
                kodeSAP = "1004";
                bayar = "Ya";
                break;
            case "Cuti Penting":
                kodeSAP = "1005";
                bayar = "Ya";
                break;
            case "Cuti Tanpa Gaji":
                kodeSAP = "-";
                bayar = "Tidak";
                break;
            case "Izin Menikah":
                kodeSAP = "1006";
                bayar = "Ya";
                break;
            case "Izin Anak Menikah":
                kodeSAP = "1007";
                bayar = "Ya";
                break;
            case "Izin Khitanan / Baptis":
                kodeSAP = "1008";
                bayar = "Ya";
                break;
            case "Izin Keluarga Meninggal":
                kodeSAP = "1009";
                bayar = "Ya";
                break;
            case "Izin Haji / Umroh":
                kodeSAP = "1010";
                bayar = "Ya";
                break;
            case "Izin Tugas Belajar":
                kodeSAP = "1011";
                bayar = "Ya";
                break;
            default:
                kodeSAP = "";
                bayar = "";
        }

        document.getElementById("kode_sap").value = kodeSAP;
        document.getElementById("bayar").value = bayar;
    }

    // Panggil updateForm() saat halaman dimuat untuk inisialisasi awal
    document.addEventListener('DOMContentLoaded', updateForm);
</script>

<?= $this->endSection() ?>