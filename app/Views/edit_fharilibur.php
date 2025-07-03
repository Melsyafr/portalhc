<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!-- Main Content -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Edit Kalender</h1>
</div>
   <!-- Flash Messages -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <!-- Form Edit Kalender -->
                <form action="<?= base_url('fharilibur/update/'.$fharilibur['TANGGAL']) ?>" method="POST"> 

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="TANGGAL" value="<?= $fharilibur['TANGGAL'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="sts_libur" name="STS_LIBUR" required>
                            <option value="K" <?= $fharilibur['STS_LIBUR'] == 'K' ? 'selected' : '' ?>>Hari Kerja</option>
                            <option value="R" <?= $fharilibur['STS_LIBUR'] == 'R' ? 'selected' : '' ?>>Hari Libur</option>
                            <option value="*" <?= $fharilibur['STS_LIBUR'] == '*' ? 'selected' : '' ?>>Weekend</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="KETERANGAN" rows="3" required><?= $fharilibur['KETERANGAN'] ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="<?= base_url('fharilibur') ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </main>
        </div>
    </div>
<?= $this->endSection() ?>
