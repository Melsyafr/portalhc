<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
  <h1 class="h2 main-title" style="margin-top: 12px;">Edit Person</h1>
</div>

<form action="<?= site_url('person_update/' . $person['NIPEG']) ?>" method="post" enctype="multipart/form-data">
<div class="row">
  <!-- FOTO -->
  <div class="col-md-3 text-center">
      <label for="profileInput" class="profile-pic-wrapper">
          <img id="previewImg"
              src="<?= !empty($person['P_FOTO']) && file_exists(FCPATH . 'uploads/' . $person['P_FOTO']) 
                  ? base_url('uploads/' . $person['P_FOTO']) 
                  : base_url('profile.png') ?>"
              alt="Foto Profil"
              class="img-fluid mb-2">
      </label>
      <input type="file" name="P_FOTO" id="profileInput" accept="image/*" onchange="previewProfile(event)">
      <small class="text-muted d-block mt-2">Klik untuk mengubah foto</small>
  </div>

  <!-- DETAIL -->
  <div class="col-md-9">
    <div class="row g-2">
      <?php
        $detailFields = [
          ['NIPEG', 'NIP'],
          ['NAMA', 'Nama'],
          ['STSPEG', 'Status Pegawai'],
          ['KD_SHIFT', 'Shift Kerja'],
          ['KDKRJ', 'Unit Kerja'],
          ['IDJOB', 'Jabatan'],
          ['MULKRJ', 'Mulai Kerja'],
           ['IDJOB_UP', 'ID Jabatan Atasan'] 
        ];
      ?>

      <?php foreach ($detailFields as [$key, $label]): ?>
  <div class="col-md-6">
    <label class="form-label"><?= $label ?></label>

    <?php if (session()->get('role') === 'admin'): ?>
      <?php if ($key === 'STSPEG'): ?>
        <select name="<?= $key ?>" class="form-control">
          <?php foreach ($hc_statuspegawai as $row): ?>
            <option value="<?= $row['STSPEG'] ?>" <?= $row['STSPEG'] === $person['STSPEG'] ? 'selected' : '' ?>>
              <?= $row['KETERANGAN'] ?>
            </option>
          <?php endforeach; ?>
        </select>
      <?php elseif ($key === 'KD_SHIFT'): ?>
        <select name="<?= $key ?>" class="form-control">
          <?php foreach ($fwaktukerj as $row): ?>
            <option value="<?= $row['KD_SHIFT'] ?>" <?= $row['KD_SHIFT'] === $person['KD_SHIFT'] ? 'selected' : '' ?>>
              <?= $row['KETERANGAN'] ?>
            </option>
          <?php endforeach; ?>
        </select>
     <?php elseif ($key === 'KDKRJ'): ?>
  <?php if (session()->get('role') === 'admin'): ?>
    <select name="<?= $key ?>" class="form-control">
      <?php foreach ($kdtkerj as $row): ?>
        <option value="<?= $row['KDKRJ'] ?>" <?= $row['KDKRJ'] === $person['KDKRJ'] ? 'selected' : '' ?>>
          <?= $row['NAMAUNIT'] ?>
        </option>
      <?php endforeach; ?>
    </select>
  <?php else: ?>
  <?php endif; ?>

    <?php elseif ($key === 'IDJOB'): ?>
  <select name="<?= $key ?>" class="form-control" id="IDJOB">
    <?php foreach ($jobtitle as $row): ?>
      <option 
        value="<?= $row['IDJOB'] ?>" 
        data-idjob-up="<?= $row['IDJOB_UP'] ?>" 
        <?= $row['IDJOB'] === $person['IDJOB'] ? 'selected' : '' ?>>
        <?= $row['JOBTITLE'] ?>
      </option>
    <?php endforeach; ?>
  </select>
          <?php elseif ($key === 'IDJOB_UP'): ?>
              <input type="text" name="<?= $key ?>" id="IDJOB_UP" class="form-control" value="<?= $person[$key] ?? '' ?>" readonly>
      <?php else: ?>
        <input type="<?= $key === 'MULKRJ' ? 'date' : 'text' ?>" class="form-control" name="<?= $key ?>" value="<?= $person[$key] ?? '' ?>">
      <?php endif; ?>

    <?php else: ?>
      <input type="hidden" name="<?= $key ?>" value="<?= $person[$key] ?? '' ?>">
      <input type="text" class="form-control" value="<?= $person[$key] ?? '' ?>" readonly>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
</div>
</div>

<script>
function previewProfile(event) {
    const reader = new FileReader();
    reader.onload = function () {
        const output = document.getElementById('previewImg');
        output.src = reader.result;
    };
    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const idjobSelect = document.getElementById('IDJOB');
    const idjobUpInput = document.getElementById('IDJOB_UP');

    function updateIDJOBUP() {
        const selectedOption = idjobSelect.options[idjobSelect.selectedIndex];
        const idjobUp = selectedOption.getAttribute('data-idjob-up');
        idjobUpInput.value = idjobUp || '';
    }

    updateIDJOBUP(); // inisialisasi
    idjobSelect.addEventListener('change', updateIDJOBUP);
});
</script>
<!-- PERSONAL INFORMATION TABS -->

<h5 class="mt-4">Personal Information</h5>
<ul class="nav nav-tabs mb-3" id="infoTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link active" id="biodata-tab" data-bs-toggle="tab" href="#biodata" role="tab">Biodata</a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link" id="pendidikan-tab" data-bs-toggle="tab" href="#pendidikan" role="tab">Pendidikan</a>
    <li class="nav-item" role="presentation">
    </li>
        <a class="nav-link" id="penghargaan-tab" data-bs-toggle="tab" href="#penghargaan" role="tab">Penghargaan</a>
    </li>
</ul>

<div class="tab-content" id="infoTabsContent">
  <!-- BIODATA -->
  <div class="tab-pane fade show active" id="biodata" role="tabpanel">
    <div class="row g-2">
      <?php
        $biodata = [
          ['TMLHR1', 'Tempat Lahir'],
          ['TGLHR1', 'Tanggal Lahir'],
          ['KELMIN', 'Jenis Kelamin'],
          ['AGAMA', 'Agama'],
          ['HP', 'No. HP'],
          ['E_MAIL', 'Email'],
          ['ALMAT1', 'Alamat'],
          ['DSKLR1', 'Kelurahan'],
          ['KECMT1', 'Kecamatan'],
          ['KOTA1', 'Kab/Kota']
        ];
        foreach ($biodata as [$key, $label]):
      ?>
        <div class="col-md-4">
          <label class="form-label"><?= $label ?></label>
          <?php if (session()->get('role') === 'user'): ?>
            <?php if ($key === 'TGLHR1'): ?>
              <input type="date" class="form-control" name="<?= $key ?>" value="<?= $person[$key] ?? '' ?>">
            <?php elseif ($key === 'KELMIN'): ?>
              <select class="form-control" name="<?= $key ?>">
                <option value="L" <?= ($person[$key] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= ($person[$key] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option>
              </select>
            <?php else: ?>
              <input type="text" class="form-control" name="<?= $key ?>" value="<?= $person[$key] ?? '' ?>">
            <?php endif; ?>
          <?php else: ?>
            <input type="<?= $key === 'TGLHR1' ? 'date' : 'text' ?>" class="form-control" value="<?= $person[$key] ?? '' ?>" readonly>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- PENDIDIKAN -->
  <div class="tab-pane fade" id="pendidikan" role="tabpanel">
    <div class="row g-2">
      <?php
        $pendidikan = [
          ['PEND_JENJANG_TERAKHIR', 'Jenjang Terakhir'],
          ['PEND_NAMA_INSTANSI', 'Nama Instansi'],
          ['PEND_JURUSAN', 'Jurusan'],
          ['PEND_TAHUN_LULUS', 'Tahun Lulus'],
          ['PEND_NO_IJAZAH', 'No Ijazah']
        ];
        foreach ($pendidikan as [$key, $label]):
      ?>
        <div class="col-md-4">
          <label class="form-label"><?= $label ?></label>
          <?php if (session()->get('role') === 'user'): ?>
            <input type="text" class="form-control" name="<?= $key ?>" value="<?= $person[$key] ?? '' ?>">
          <?php else: ?>
            <input type="text" class="form-control" value="<?= $person[$key] ?? '' ?>" readonly>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- PENGHARGAAN -->
  <div class="tab-pane fade" id="penghargaan" role="tabpanel">
    <div class="row g-2">
      <?php
        $penghargaan = [
          ['NAMA_PENGHARGAAN_TERAKHIR', 'Nama Penghargaan'],
          ['PEMBERI_PENGHARGAAN', 'Pemberi'],
          ['TAHUN_PENGHARGAAN', 'Tahun'],
          ['DESKRIPSI_PENGHARGAAN', 'Deskripsi']
        ];
        foreach ($penghargaan as [$key, $label]):
      ?>
        <div class="col-md-4">
          <label class="form-label"><?= $label ?></label>
          <?php if (session()->get('role') === 'user'): ?>
            <input type="text" class="form-control" name="<?= $key ?>" value="<?= $person[$key] ?? '' ?>">
          <?php else: ?>
            <input type="text" class="form-control" value="<?= $person[$key] ?? '' ?>" readonly>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- TOMBOL -->
<div class="mt-4 text-end">
    <?php if (session()->get('role') === 'admin'): ?>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="/person" class="btn btn-secondary">Kembali</a>
    <?php endif; ?>
</div>
<div class="mt-4 text-end">
    <?php if (session()->get('role') === 'user'): ?>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="/view_person" class="btn btn-secondary">Kembali</a>
    <?php endif; ?>
</div>
</form>

<script>
function previewProfile(event) {
    const reader = new FileReader();
    reader.onload = function () {
        const output = document.getElementById('previewImg');
        output.src = reader.result;
    };
    if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
    }
}
</script>

<?= $this->endSection() ?>
