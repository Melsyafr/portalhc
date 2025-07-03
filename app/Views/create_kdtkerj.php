
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
    <h1 class="h2 main-title" style="margin-top: 12px;">Tambah Unit Kerja</h1>
</div>

<form action="<?= site_url('kdtkerj/store') ?>" method="post">
  <div class="row">
    <!-- Kode Unit Kerja -->
    <div class="col-md-3 mb-3">
      <label for="kdkrj" class="form-label">Kode Unit Kerja</label>
      <input type="text" class="form-control" id="kdkrj" name="KDKRJ" readonly>
    </div>

    <!-- Direktorat -->
    <div class="col-md-3 mb-3">
      <label for="direkt" class="form-label">Direktorat</label>
      <select class="form-control" id="direkt" name="DIREKT" onchange="updateDivisi(); autoIsiField();">
        <option value="">-- Pilih Direktorat --</option>
      </select>
    </div>

    <!-- Divisi -->
    <div class="col-md-3 mb-3">
      <label for="divisi" class="form-label">Divisi</label>
      <select class="form-control" id="divisi" name="DIVISI" onchange="updateBagian(); autoIsiField();" disabled>
        <option value="">-- Pilih Divisi --</option>
      </select>
    </div>

    <!-- Bagian -->
    <div class="col-md-3 mb-3">
      <label for="bagian" class="form-label">Bagian</label>
      <select class="form-control" id="bagian" name="BAGIAN" onchange="autoIsiField();" disabled>
        <option value="">-- Pilih Bagian --</option>
      </select>
    </div>

    <!-- Nama Unit -->
    <div class="col-md-3 mb-3">
      <label for="namaunit" class="form-label">Nama Unit</label>
      <input type="text" class="form-control" id="namaunit" name="NAMAUNIT" readonly>
    </div>

    <!-- Kode Kerja Atasan -->
    <div class="col-md-3 mb-3">
      <label for="kdkrj_up" class="form-label">Kode Kerja Atasan</label>
      <input type="text" class="form-control" id="kdkrj_up" name="KDKRJ_UP" readonly>
    </div>

    <!-- Status -->
    <div class="col-md-3 mb-3">
      <label class="form-label">Status</label>
      <select name="STS" class="form-control">
        <option value="1">Aktif</option>
        <option value="0">Non Aktif</option>
      </select>
    </div>

    <!-- Tahun -->
    <div class="col-md-3 mb-3">
      <label class="form-label">Tahun</label>
      <input type="text" name="TAHUN" class="form-control">
    </div>

    <!-- TMT Unit -->
    <div class="col-md-3 mb-3">
      <label class="form-label">TMT Unit</label>
      <input type="date" name="TMT_UNIT" class="form-control">
    </div>

    <!-- TST Unit -->
    <div class="col-md-3 mb-3">
      <label class="form-label">TST Unit</label>
      <input type="date" name="TST_UNIT" class="form-control">
    </div>

    <!-- Tingkat Jabatan -->
    <div class="col-md-3 mb-3">
      <label class="form-label">Tingkat Jabatan</label>
      <select name="TINGKAT" class="form-control">
        <option value="">Pilih Tingkat Jabatan</option>
        <?php foreach ($hc_tingkat_jabatan as $post): ?>
          <option value="<?= esc($post['TINGKATJABATAN']) ?>">
            <?= esc($post['KETERANGAN']) ?> (<?= esc($post['TINGKATJABATAN']) ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- SAP Singkatan -->
    <div class="col-md-3 mb-3">
      <label for="sapsingk" class="form-label">SAP Singkatan</label>
      <input type="text" class="form-control" id="sapsingk" name="SAPSINGK" readonly>
    </div>

    <!-- CJ Number -->
    <div class="col-md-3 mb-3">
      <label for="cjnumber" class="form-label">CJ Number</label>
      <input type="text" class="form-control" id="cjnumber" name="CJNUMBER" readonly>
    </div>

    <!-- Cost Center -->
    <div class="col-md-3 mb-3">
      <label for="cost_center" class="form-label">Cost Center</label>
      <input type="text" class="form-control" id="cost_center" name="COST_CENTER" readonly>
    </div>
<!-- Flag GL -->
    <div class="col-md-3 mb-3">
      <label for="flag" class="form-label">Flag</label>
      <input type="text" class="form-control" id="flag" name="FLAG" readonly>
    </div>

    <!-- Flag GL -->
    <div class="col-md-3 mb-3">
      <label for="flag_gl" class="form-label">Flag GL</label>
      <input type="text" class="form-control" id="flag_gl" name="FLAG_GL" readonly>
    </div>

    <!-- SAP Divisi -->
    <div class="col-md-3 mb-3">
      <label for="sapdivisi" class="form-label">SAP Divisi</label>
      <input type="text" class="form-control" id="sapdivisi" name="SAPDIVISI" readonly>
    </div>

    <!-- GL Account -->
    <div class="col-md-3 mb-3">
      <label for="gl_account" class="form-label">GL Account</label>
      <input type="text" class="form-control" id="gl_account" name="GL_ACCOUNT" readonly>
    </div>
  </div>

  <div class="d-flex justify-content-end gap-2">
    <a href="<?= site_url('kdtkerj') ?>" class="btn btn-secondary">Tutup</a>
    <button type="submit" class="btn btn-success">Simpan</button>
  </div>
</form>


  <script>
  const strukturUnitKerja = {
  "Direktorat Sales Management": {
    KDKRJ: "2001",
    KDKRJ_UP: "-",
    NAMAUNIT: "Direktorat Sales Management",
    FLAG: "1",
    SAPSINGK: "DIR-SM",
    CJNUMBER: "-",
    COST_CENTER: "620000",
    FLAG_GL: "1",
    SAPDIVISI: "DIV100",
    GL_ACCOUNT: "510000",
    children: {
      "Div Corporate Secretary": {
        KDKRJ: "2002",
        KDKRJ_UP: "2001",
        NAMAUNIT: "Div Corporate Secretary",
        FLAG: "1",
        SAPSINGK: "DIV-CS",
        CJNUMBER: "CJ010",
        COST_CENTER: "620010",
        FLAG_GL: "1",
        SAPDIVISI: "DIV101",
        GL_ACCOUNT: "510100",
        children: {
          "Bagian Corporate CSR Communication": {
            KDKRJ: "2003",
            KDKRJ_UP: "2002",
            NAMAUNIT: "Bagian Corporate CSR Communication",
            FLAG: "1",
            SAPSINGK: "BAG-CSR",
            CJNUMBER: "CJ011",
            COST_CENTER: "620011",
            FLAG_GL: "1",
            SAPDIVISI: "DIV101",
            GL_ACCOUNT: "510110"
          },
          "Bagian Corporate Office": {
            KDKRJ: "2004",
            KDKRJ_UP: "2002",
            NAMAUNIT: "Bagian Corporate Office",
            FLAG: "1",
            SAPSINGK: "BAG-CO",
            CJNUMBER: "CJ012",
            COST_CENTER: "620012",
            FLAG_GL: "1",
            SAPDIVISI: "DIV101",
            GL_ACCOUNT: "510120"
          },
          "Bagian Corporate CC": {
            KDKRJ: "2005",
            KDKRJ_UP: "2002",
            NAMAUNIT: "Bagian Corporate CC",
            FLAG: "1",
            SAPSINGK: "BAG-CC",
            CJNUMBER: "CJ013",
            COST_CENTER: "620013",
            FLAG_GL: "1",
            SAPDIVISI: "DIV101",
            GL_ACCOUNT: "510130"
          }
        }
      }
    }
  },
  "Direktorat Utama": {
    KDKRJ: "1001",
    KDKRJ_UP: "-",
    NAMAUNIT: "Direktorat Utama",
    FLAG: "1",
    SAPSINGK: "DIR-UTAMA",
    CJNUMBER: "-",
    COST_CENTER: "610000",
    FLAG_GL: "1",
    SAPDIVISI: "DIV000",
    GL_ACCOUNT: "500000",
    children: {
      "Div MSDM dan Umum": {
        KDKRJ: "1006",
        KDKRJ_UP: "1001",
        NAMAUNIT: "Div MSDM dan Umum",
        FLAG: "1",
        SAPSINGK: "DIV-MSDMUMUM",
        CJNUMBER: "CJ005",
        COST_CENTER: "610030",
        FLAG_GL: "1",
        SAPDIVISI: "DIV003",
        GL_ACCOUNT: "500300",
        children: {
          "Bagian Administrasi": {
            KDKRJ: "1010",
            KDKRJ_UP: "1006",
            NAMAUNIT: "Bagian Administrasi",
            FLAG: "1",
            SAPSINGK: "BAG-ADM",
            CJNUMBER: "CJ006",
            COST_CENTER: "610031",
            FLAG_GL: "1",
            SAPDIVISI: "DIV003",
            GL_ACCOUNT: "500310"
          },
          "Bagian Seleksi & Rekruitmen": {
            KDKRJ: "1011",
            KDKRJ_UP: "1006",
            NAMAUNIT: "Bagian Seleksi & Rekruitmen",
            FLAG: "1",
            SAPSINGK: "BAG-SR",
            CJNUMBER: "CJ007",
            COST_CENTER: "610032",
            FLAG_GL: "1",
            SAPDIVISI: "DIV003",
            GL_ACCOUNT: "500320"
          },
          "Bagian IT & Infrastruktur": {
            KDKRJ: "1012",
            KDKRJ_UP: "1006",
            NAMAUNIT: "Bagian IT & Infrastruktur",
            FLAG: "1",
            SAPSINGK: "BAG-ITINFRA",
            CJNUMBER: "CJ008",
            COST_CENTER: "610033",
            FLAG_GL: "1",
            SAPDIVISI: "DIV003",
            GL_ACCOUNT: "500330"
          },
          "Bagian Logistik dan Transportasi": {
            KDKRJ: "1013",
            KDKRJ_UP: "1006",
            NAMAUNIT: "Bagian Logistik dan Transportasi",
            FLAG: "1",
            SAPSINGK: "BAG-LT",
            CJNUMBER: "CJ009",
            COST_CENTER: "610034",
            FLAG_GL: "1",
            SAPDIVISI: "DIV003",
            GL_ACCOUNT: "500340"
          }
        }
      },
      "Div Internal Audit": {
        KDKRJ: "1002",
        KDKRJ_UP: "1001",
        NAMAUNIT: "Div Internal Audit",
        FLAG: "1",
        SAPSINGK: "DIV-IA",
        CJNUMBER: "CJ001",
        COST_CENTER: "610010",
        FLAG_GL: "1",
        SAPDIVISI: "DIV001",
        GL_ACCOUNT: "500100",
        children: {
          "Bagian Audit Plan & CC": {
            KDKRJ: "1004",
            KDKRJ_UP: "1002",
            NAMAUNIT: "Bagian Audit Plan & CC",
            FLAG: "1",
            SAPSINGK: "BAG-APCC",
            CJNUMBER: "CJ003",
            COST_CENTER: "610011",
            FLAG_GL: "1",
            SAPDIVISI: "DIV001",
            GL_ACCOUNT: "500110"
          }
        }
      }
    }
  }
};


    // Populate direktorat saat halaman dimuat
    document.addEventListener("DOMContentLoaded", () => {
      const direktoratSelect = document.getElementById("direkt");
      Object.keys(strukturUnitKerja).forEach(dir => {
        const option = document.createElement("option");
        option.value = dir;
        option.text = dir;
        direktoratSelect.appendChild(option);
      });
    });

    function updateDivisi() {
      const direkt = document.getElementById("direkt").value;
      const divisiSelect = document.getElementById("divisi");
      const bagianSelect = document.getElementById("bagian");

      divisiSelect.innerHTML = `<option value="">-- Pilih Divisi --</option>`;
      bagianSelect.innerHTML = `<option value="">-- Pilih Bagian --</option>`;
      bagianSelect.disabled = true;

      if (direkt && strukturUnitKerja[direkt]?.children) {
        const divisiData = strukturUnitKerja[direkt].children;
        Object.keys(divisiData).forEach(div => {
          const option = document.createElement("option");
          option.value = div;
          option.text = div;
          divisiSelect.appendChild(option);
        });
        divisiSelect.disabled = false;
      } else {
        divisiSelect.disabled = true;
      }
    }

    function updateBagian() {
      const direkt = document.getElementById("direkt").value;
      const divisi = document.getElementById("divisi").value;
      const bagianSelect = document.getElementById("bagian");

      bagianSelect.innerHTML = `<option value="">-- Pilih Bagian --</option>`;

      if (strukturUnitKerja[direkt]?.children[divisi]?.children) {
        const bagianData = strukturUnitKerja[direkt].children[divisi].children;
        Object.keys(bagianData).forEach(bag => {
          const option = document.createElement("option");
          option.value = bag;
          option.text = bag;
          bagianSelect.appendChild(option);
        });
        bagianSelect.disabled = false;
      } else {
        bagianSelect.disabled = true;
      }
    }

    function autoIsiField() {
      const direkt = document.getElementById("direkt").value;
      const divisi = document.getElementById("divisi").value;
      const bagian = document.getElementById("bagian").value;

      let data = strukturUnitKerja[direkt];
      if (divisi && data?.children[divisi]) {
        data = data.children[divisi];
      }
      if (bagian && data?.children?.[bagian]) {
        data = data.children[bagian];
      }

      document.getElementById("kdkrj").value = data?.KDKRJ|| "";
      document.getElementById("kdkrj_up").value = data?.KDKRJ_UP || "";
      document.getElementById("namaunit").value = data?.NAMAUNIT || "";
      document.getElementById("sapsingk").value = data?.SAPSINGK || "";
      document.getElementById("cjnumber").value = data?.CJNUMBER || "";
      document.getElementById("cost_center").value = data?.COST_CENTER || "";
      document.getElementById("flag").value = data?.FLAG || "";
      document.getElementById("flag_gl").value = data?.FLAG_GL || "";
      document.getElementById("sapdivisi").value = data?.SAPDIVISI || "";
      document.getElementById("gl_account").value = data?.GL_ACCOUNT || "";
    }
  </script>

<?= $this->endSection() ?>
