<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Detail Person</h1>
</div>

<form action="<?= site_url('person_update/' . $person['NIPEG']) ?>" method="post" enctype="multipart/form-data">
  <div class="row">
    <!-- FOTO -->
  <div class="col-md-3 text-center">
    <div class="profile-pic-wrapper">
        <img id="previewImg"
            src="<?= !empty($person['P_FOTO']) && file_exists(FCPATH . 'foto/' . $person['P_FOTO']) 
                ? base_url('foto/' . $person['P_FOTO']) 
                : base_url('profile.png') ?>"
            alt="Foto Profil"
            class="img-fluid mb-2">
    </div>
</div>
    <!-- FORM -->
    <div class="col-md-9">
      <div class="row g-2">
        <?php
          $fields = [
              'NIP' => 'NIPEG',
              'Nama' => 'NAMA',
              'Mulai Kerja' => 'MULKRJ',
              'Jabatan' => 'JOBTITLE',
              'Unit Kerja'=>  'NAMAUNIT',
              'Shift Kerja' => 'shift_keterangan',
              'Status Pegawai' => 'status_keterangan',
              'ID Jabatan Atasan' => 'IDJOB_UP'
          ];
          foreach ($fields as $label => $key):
        ?>
        
          <div class="col-md-6">
            <label class="form-label"><?= $label ?></label>
            <input type="text" class="form-control" value="<?= $person[$key] ?? '' ?>" readonly>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</form>

<h5 class="mt-4">Personal Information</h5>
<ul class="nav nav-tabs mb-3" id="infoTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link active" id="biodata-tab" data-bs-toggle="tab" href="#biodata" role="tab">Biodata</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="pendidikan-tab" data-bs-toggle="tab" href="#pendidikan" role="tab">Pendidikan</a>
    <li class="nav-item" role="presentation">
    <li>
        <a class="nav-link" id="penghargaan-tab" data-bs-toggle="tab" href="#penghargaan" role="tab">Penghargaan</a>
    </li>
</ul>

<div class="tab-content" id="infoTabsContent">
    <!-- Tab Biodata -->
    <div class="tab-pane fade show active" id="biodata" role="tabpanel">
        <div class="row g-2">
            <div class="col-md-4"><label class="form-label">Tempat Lahir</label><input type="text" class="form-control" value="<?= $person['TMLHR1'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Desa/Kelurahan</label><input type="text" class="form-control" value="<?= $person['DSKLR1'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Email</label><input type="email" class="form-control" value="<?= $person['E_MAIL'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input type="date" class="form-control" value="<?= $person['TGLHR1'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Kota/Kab</label><input type="text" class="form-control" value="<?= $person['KOTA1'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">No HP</label><input type="tel" class="form-control" value="<?= $person['HP'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Jenis Kelamin</label><input type="text" class="form-control" value="<?= $person['KELMIN'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Kecamatan</label><input type="text" class="form-control" value="<?= $person['KECMT1'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Agama</label><input type="text" class="form-control" value="<?= $person['AGAMA'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Alamat</label><input type="text" class="form-control" value="<?= $person['ALMAT1'] ?>" readonly></div>
        </div>
    </div>

    <!-- Tab Pendidikan -->
    <div class="tab-pane fade" id="pendidikan" role="tabpanel">
        <div class="row g-2">
            <div class="col-md-4"><label class="form-label">Pendidikan Jenjang Terakhir</label><input type="text" class="form-control" value="<?= $person['PEND_JENJANG_TERAKHIR'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Nama Instansi</label><input type="text" class="form-control" value="<?= $person['PEND_NAMA_INSTANSI'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Jurusan</label><input type="text" class="form-control" value="<?= $person['PEND_JURUSAN'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Tahun Lulus</label><input type="text" class="form-control" value="<?= $person['PEND_TAHUN_LULUS'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">No Ijazah</label><input type="text" class="form-control" value="<?= $person['PEND_NO_IJAZAH'] ?>" readonly></div>
        </div>
    </div>

    <!-- Tab Penghargaan -->
    <div class="tab-pane fade" id="penghargaan" role="tabpanel">
        <div class="row g-2">
            <div class="col-md-4"><label class="form-label">Nama Peghargaan Terakhir</label><input type="text" class="form-control" value="<?= $person['NAMA_PENGHARGAAN_TERAKHIR'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Pemberi Penghargaan</label><input type="text" class="form-control" value="<?= $person['PEMBERI_PENGHARGAAN'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Tahun Penghargaan</label><input type="text" class="form-control" value="<?= $person['TAHUN_PENGHARGAAN'] ?>" readonly></div>
            <div class="col-md-4"><label class="form-label">Deskripsi Penghargaan</label><input type="text" class="form-control" value="<?= $person['DESKRIPSI_PENGHARGAAN'] ?>" readonly></div>
        </div>
    </div>
    </div>
    <div class="text-end mt-4">
      <?php if (session()->get('role') === 'admin'): ?>
    <a href="/person" class="btn btn-secondary">Kembali</a>
    <?php endif; ?>
    <?php if (session()->get('role') === 'user'): ?>
    <a href="<?= site_url('edit_person/' . $person['NIPEG']) ?>" class="btn btn-primary me-2">Edit</a>
<?php endif; ?>

</div>
</div> 

<?= $this->endSection() ?>
