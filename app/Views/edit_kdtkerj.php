<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 border-bottom">
  <h1 class="h2 main-title" style="margin-top: 12px;">Edit Unit Kerja</h1>
</div>

<form action="<?= site_url('kdtkerj_update/' . $kdtkerj['KDKRJ']) ?>" method="post">
  <div class="row">
    <!-- Kode Unit Kerja -->
    <div class="col-md-3 mb-3">
      <label for="kdkrj" class="form-label">Kode Unit Kerja</label>
      <input type="text" class="form-control" id="kdkrj" name="KDKRJ" value="<?= esc($kdtkerj['KDKRJ']) ?>" readonly>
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
      <select class="form-control" id="divisi" name="DIVISI" onchange="updateBagian(); autoIsiField();">
        <option value="">-- Pilih Divisi --</option>
      </select>
    </div>

    <!-- Bagian -->
    <div class="col-md-3 mb-3">
      <label for="bagian" class="form-label">Bagian</label>
      <select class="form-control" id="bagian" name="BAGIAN" onchange="autoIsiField();">
        <option value="">-- Pilih Bagian --</option>
      </select>
    </div>

    <!-- Nama Unit -->
    <div class="col-md-3 mb-3">
      <label for="namaunit" class="form-label">Nama Unit</label>
      <input type="text" class="form-control" id="namaunit" name="NAMAUNIT" value="<?= esc($kdtkerj['NAMAUNIT']) ?>" readonly>
    </div>

    <!-- Kode Kerja Atasan -->
    <div class="col-md-3 mb-3">
      <label for="kdkrj_up" class="form-label">Kode Kerja Atasan</label>
      <input type="text" class="form-control" id="kdkrj_up" name="KDKRJ_UP" value="<?= esc($kdtkerj['KDKRJ_UP']) ?>" readonly>
    </div>

    <!-- Status -->
    <div class="col-md-3 mb-3">
      <label class="form-label">Status</label>
      <select name="STS" class="form-control">
        <option value="1" <?= $kdtkerj['STS'] == 1 ? 'selected' : '' ?>>Aktif</option>
        <option value="0" <?= $kdtkerj['STS'] == 0 ? 'selected' : '' ?>>Non Aktif</option>
      </select>
    </div>

    <!-- Tahun -->
    <div class="col-md-3 mb-3">
      <label class="form-label">Tahun</label>
      <input type="text" name="TAHUN" class="form-control" value="<?= esc($kdtkerj['TAHUN']) ?>">
    </div>

    <!-- TMT Unit -->
    <div class="col-md-3 mb-3">
      <label class="form-label">TMT Unit</label>
      <input type="date" name="TMT_UNIT" class="form-control" value="<?= esc($kdtkerj['TMT_UNIT']) ?>">
    </div>

    <!-- TST Unit -->
    <div class="col-md-3 mb-3">
      <label class="form-label">TST Unit</label>
      <input type="date" name="TST_UNIT" class="form-control" value="<?= esc($kdtkerj['TST_UNIT']) ?>">
    </div>

    <!-- Tingkat Jabatan -->
    <div class="col-md-3 mb-3">
      <label class="form-label">Tingkat Jabatan</label>
      <select name="TINGKAT" class="form-control">
        <option value="">Pilih Tingkat Jabatan</option>
        <?php foreach ($hc_tingkat_jabatan as $post): ?>
          <<option value="<?= esc($post['TINGKATJABATAN']) ?>" <?= $post['TINGKATJABATAN'] == $kdtkerj['TINGKAT'] ? 'selected' : '' ?>>
  <?= esc($post['KETERANGAN']) ?> (<?= esc($post['TINGKATJABATAN']) ?>)
</option>

        <?php endforeach; ?>
      </select>
    </div>

    <!-- SAP Singkatan -->
    <div class="col-md-3 mb-3">
      <label for="sapsingk" class="form-label">SAP Singkatan</label>
      <input type="text" class="form-control" id="sapsingk" name="SAPSINGK" value="<?= esc($kdtkerj['SAPSINGK']) ?>" readonly>
    </div>

    <!-- CJ Number -->
    <div class="col-md-3 mb-3">
      <label for="cjnumber" class="form-label">CJ Number</label>
      <input type="text" class="form-control" id="cjnumber" name="CJNUMBER" value="<?= esc($kdtkerj['CJNUMBER']) ?>" readonly>
    </div>

    <!-- Cost Center -->
    <div class="col-md-3 mb-3">
      <label for="cost_center" class="form-label">Cost Center</label>
      <input type="text" class="form-control" id="cost_center" name="COST_CENTER" value="<?= esc($kdtkerj['COST_CENTER']) ?>" readonly>
    </div>


    <!-- Flag GL -->
    <div class="col-md-3 mb-3">
      <label for="flag_gl" class="form-label">Flag GL</label>
      <input type="text" class="form-control" id="flag_gl" name="FLAG_GL" value="<?= esc($kdtkerj['FLAG_GL']) ?>" readonly>
    </div>

    <!-- SAP Divisi -->
    <div class="col-md-3 mb-3">
      <label for="sapdivisi" class="form-label">SAP Divisi</label>
      <input type="text" class="form-control" id="sapdivisi" name="SAPDIVISI" value="<?= esc($kdtkerj['SAPDIVISI']) ?>" readonly>
    </div>

    <!-- GL Account -->
    <div class="col-md-3 mb-3">
      <label for="gl_account" class="form-label">GL Account</label>
      <input type="text" class="form-control" id="gl_account" name="GL_ACCOUNT" value="<?= esc($kdtkerj['GL_ACCOUNT']) ?>" readonly>
    </div>
  </div>

                        <button type="submit" class="btn btn-warning">Update</button>
                        <a href="/kdtkerj" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </main>
        </div>
    </div>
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
                        }
                    }
                }
            }
        }
    };

    // Populating Direktorat dropdown and triggering auto field fill on page load
    document.addEventListener("DOMContentLoaded", () => {
        const direktoratSelect = document.getElementById("direkt");
        const selectedDirektorat = "<?= old('DIREKT', $kdtkerj['DIREKT']) ?>"; // Get selected Direktorat

        Object.keys(strukturUnitKerja).forEach(dir => {
            const option = document.createElement("option");
            option.value = dir;
            option.text = dir;
            if (dir === selectedDirektorat) option.selected = true; // Set default selected
            direktoratSelect.appendChild(option);
        });

        updateDivisi(); // Call this to populate divisi dropdown if a directorate is preselected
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

        autoIsiField(); // Auto fill fields when Divisi is updated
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

        autoIsiField(); // Auto fill fields when Bagian is updated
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

        // Update the form fields
        document.getElementById("kdkrj").value = data?.KDKRJ || "";
        document.getElementById("kdkrj_up").value = data?.KDKRJ_UP || "";
        document.getElementById("namaunit").value = data?.NAMAUNIT || "";
    }


    </script>
    <?= $this->endSection() ?>