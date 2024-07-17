<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Tambah Barang Masuk</h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('barang/masuk/save') ?>" class="mb-4" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" id="pilihBarang" name="nama" required
                    onchange="toggleVisibility()">
                    <option selected disabled>-PILIH-</option>
                    <?php
                    $jenisBarang = [];
                    foreach ($category as $item) {
                      $jenisBarang[$item['tb_jenis']][] = $item;
                    }
                    foreach ($jenisBarang as $jenis => $items): ?>
                      <optgroup label="<?= $jenis ?>">
                        <?php foreach ($items as $item): ?>
                          <option value="<?= $item['tb_id'] ?>" data-jenis="<?= $item['tb_jenis'] ?>">
                            <?= $item['tb_name'] ?>
                          </option>
                        <?php endforeach; ?>
                      </optgroup>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row" data-field="kantor" style="display:none;">
                <label class="col-sm-3 col-form-label text-end">Kantor</label>
                <div class="col-sm-9">
                  <select class="form-select" name="kantor">
                    <option value="">-Pilih-</option>
                    <?php foreach ($kantor as $item) { ?>
                      <option value="<?= $item['pb_shrtnm'] ?>" <?= set_select('kantor', $item['pb_shrtnm']) ?>>
                        <?= $item['pb_brnnm'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Nama Merek Barang</label>
                <div class="col-sm-9">                  
                  <select class="form-select select2" name="merek">                    
                  <option selected disabled>-PILIH-</option>
                    <?php foreach ($merek as $item) { ?>
                      <option value="<?= $item['pc_descrip'] ?>" <?= set_select('merek', $item['pc_descrip']) ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Tanggal Masuk Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" name="date" type="date" id="date" value="<?= date('Y-m-d') ?>" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Masuk Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" id="jumlahBarangMasuk" value="<?= set_value('jumlah') ?>"
                    name="jumlah" id="jumlahInput" min="1" max="100" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Invoice</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('ref') ?>" name="ref" required>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Harga Satuan Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('satuan') ?>" name="satuan" required>
                  <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Masukkan harga barang
                    hanya angka saja</small>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Catatan Barang</label>
                <div class="col-sm-9">
                  <textarea class="form-control" type="text" value="<?= set_value('desc') ?>" name="desc"
                    rows="3"></textarea>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    <div class="container mt-5">
      <div id="formContainer"></div>
    </div>
    <div class="col-sm-12 text-end">
      <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
      <a href="<?= base_url('barang/masuk') ?>" class="btn btn-secondary px-4">Kembali</a>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function () {
    $('input[name="satuan"]').on('input', function () {
      var num = $(this).val().replace(/\./g, '');
      if (num != '' && !isNaN(num)) {
        $(this).val(formatNumber(num));
      }
    });
  });

  function formatNumber(num) {
    return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
  }
</script>
<script>
  $(document).ready(function () {
    $('.select2').select2({
      placeholder: '-Pilih-',
      allowClear: true
    });
  });
</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    let formContainer = document.getElementById("formContainer");
    let jumlahBarangMasuk = document.getElementById("jumlahBarangMasuk");
    let pilihBarang = document.getElementById("pilihBarang");
    pilihBarang.addEventListener("change", function () {
      let selectedOption = this.options[this.selectedIndex];
      let jenisBarang = selectedOption.getAttribute('data-jenis');
      if (jenisBarang === "NON - ATK") {
        formContainer.innerHTML = '';
        let jumlah = parseInt(jumlahBarangMasuk.value) || 0;
        for (let i = 1; i <= jumlah; i++) {
          formContainer.insertAdjacentHTML('beforeend', createInventarisForm(i));
        }
      } else {
        formContainer.innerHTML = '';
      }
    });

    jumlahBarangMasuk.addEventListener("input", function () {
      let jumlah = parseInt(this.value) || 0;
      formContainer.innerHTML = '';
      let selectedOption = pilihBarang.options[pilihBarang.selectedIndex];
      let jenisBarang = selectedOption.getAttribute('data-jenis');
      if (jenisBarang === "NON - ATK") {
        for (let i = 1; i <= jumlah; i++) {
          formContainer.insertAdjacentHTML('beforeend', createInventarisForm(i));
        }
      }
    });

    function createInventarisForm(number) {
      return `
            <div class="card mb-3" id="form-${number}">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Input Data Inventaris ${number}</h4>
                        </div>                        
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Inventaris</label>
                            <input class="form-control" type="text" name="noinv-${number}">
                            <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Jika tidak diisi maka sistem akan generate nomor inventaris</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Inventaris</label>
                            <input class="form-control" type="text" name="namainv-${number}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kondisi</label>
                            <select class="form-select" name="kondisi-${number}" required>
                                <option selected disabled>-PILIH-</option>
                                <option value="Baru">Baru</option>
                                <option value="Bekas">Bekas</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Seri</label>
                            <input class="form-control" type="text" name="noseri-${number}" required>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
  });
</script>
<script>
  function toggleVisibility() {
    var selectBox = document.getElementById("pilihBarang");
    var selectedOption = selectBox.options[selectBox.selectedIndex];
    var jenisBarang = selectedOption.getAttribute("data-jenis");    
    var kantorField = document.querySelector('div[data-field="kantor"]');

    if (jenisBarang === "NON - ATK") {
      kantorField.style.display = "flex";
    } else {
      kantorField.style.display = "none";
    }
  }
</script>
<script>
    document.getElementById('jumlahInput').addEventListener('input', function (event) {
      const value = parseInt(event.target.value);
      if (value < 1) {
        event.target.value = 1;
      } else if (value > 100) {
        event.target.value = 100;
      }
    });
  </script>
<?= $this->endSection() ?>c