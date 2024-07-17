<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Edit Request Barang Masuk</h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('barang/masuk/update/' . $room['tbm_id']) ?>" class="mb-4" method="POST"
    enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">              
              <?php if ($room['tb_jenis'] == 'ATK - ART'): ?>
                <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Pilih Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="nama" id="pilihBarang" onchange="toggleVisibility()">
                    <option selected disabled>-PILIH-</option>
                    <?php
                    $jenisBarang = [];
                    foreach ($atk as $item) {
                      $jenisBarang[$item['tb_jenis']][] = $item;
                    }
                    foreach ($jenisBarang as $jenis => $items): ?>
                      <optgroup label="<?= $jenis ?>">
                        <?php foreach ($items as $item): ?>
                          <option value="<?= $item['tb_id'] ?>" <?= $room['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>
                            data-jenis="<?= $item['tb_jenis'] ?>">
                            <?= $item['tb_name'] ?>
                          </option>
                        <?php endforeach; ?>
                      </optgroup>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <?php endif; ?>
              <?php if ($room['tb_jenis'] !== 'ATK - ART'): ?>
                <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Pilih Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="nama" id="pilihBarang" onchange="toggleVisibility()">
                    <option selected disabled>-PILIH-</option>
                    <?php
                    $jenisBarang = [];
                    foreach ($category as $item) {
                      $jenisBarang[$item['tb_jenis']][] = $item;
                    }
                    foreach ($jenisBarang as $jenis => $items): ?>
                      <optgroup label="<?= $jenis ?>">
                        <?php foreach ($items as $item): ?>
                          <option value="<?= $item['tb_id'] ?>" <?= $room['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>
                            data-jenis="<?= $item['tb_jenis'] ?>">
                            <?= $item['tb_name'] ?>
                          </option>
                        <?php endforeach; ?>
                      </optgroup>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <?php endif; ?>
              <div class="mb-3 row" data-field="kantor" style="display:none;">
                <label class="col-sm-3 col-form-label text-end">Untuk Kantor</label>
                <div class="col-sm-9">
                  <select class="form-select" name="kantor">
                    <option value="">-Pilih-</option>
                    <?php foreach ($kantor as $item) { ?>
                      <option value="<?= $item['pb_shrtnm'] ?>" <?= $room['tbm_kantor'] == $item['pb_shrtnm'] ? 'selected' : '' ?>>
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
                    <option value="">-Pilih-</option>
                    <?php foreach ($merek as $item) { ?>
                      <option value="<?= $item['pc_descrip'] ?>" <?= $room['tbm_merek'] == $item['pc_descrip'] ? 'selected' : '' ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Tanggal Masuk Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" name="date" type="date" id="date" value="<?= $room['tbm_date'] ?>"
                    required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
            <?php if ($room['tb_jenis'] == 'ATK - ART'): ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Masuk Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" value="<?= $room['tbm_jumlahmasuk'] ?>" name="jumlah"
                    min="1" max="100" required>
                </div>
              </div>
              <?php endif; ?>
            <?php if ($room['tb_jenis'] !== 'ATK - ART'): ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Masuk Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" value="<?= $room['tbm_jumlahmasuk'] ?>" name="jumlah"
                    min="1" max="100" id="jumlahInput" readonly>
                </div>
              </div>
              <?php endif; ?>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Invoice Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['tbm_noorder'] ?>" name="ref" required>
                </div>
              </div>              
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Harga Satuan Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['tbm_satuan'] ?>" name="satuan" required>
                  <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Masukkan harga barang
                    hanya angka saja</small>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Harga Barang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['tbm_jumlahharga'] ?>" name="satuan"
                    disabled>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Notes Barang</label>
                <div class="col-sm-9">
                  <textarea class="form-control" type="text" name="desc"
                    rows="3"><?= $room['tbm_keterangan'] ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <div class="container mt-5">
            <?php if ($room['tb_jenis'] !== 'ATK - ART'): ?>
              <a id="addFormButton" class="btn btn-primary mb-3">+</a>
            <?php endif; ?>
            <div id="formContainer">
              <?php foreach ($inventaris as $index => $inv): ?>
                <div class="card mb-3" id="form-<?= $index + 1 ?>">
                  <div class="card-header">
                    <div class="row align-items-center">
                      <div class="col">
                        <h4 class="card-title">Input Data Inventaris <?= $index + 1 ?></h4>
                      </div>
                      <div class="col-auto">
                        <a type="button" class="btn btn-danger btn-md removeFormButton" data-id="<?= $index + 1 ?>">-</a>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label">No Inventaris</label>
                        <input class="form-control" type="text" name="noinv-<?= $index + 1 ?>"
                          value="<?= $inv['tbi_noinv'] ?>">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Inventaris</label>
                        <input class="form-control" type="text" name="namainv-<?= $index + 1 ?>"
                          value="<?= $inv['tbi_namainv'] ?>">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select class="form-select" name="kondisi-<?= $index + 1 ?>">
                          <option value="Baru" <?= $inv['tbi_kondisi'] == 'Baru' ? 'selected' : '' ?>>Baru</option>
                          <option value="Bekas" <?= $inv['tbi_kondisi'] == 'Bekas' ? 'selected' : '' ?>>Bekas</option>
                        </select>
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">No Seri</label>
                        <input class="form-control" type="text" name="noseri-<?= $index + 1 ?>"
                          value="<?= $inv['tbi_noseri'] ?>">
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
            <a href="<?= base_url('barang/masuk') ?>" class="btn btn-secondary px-4">Kembali</a>
          </div>
        </div>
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
    let formCount = <?= count($inventaris) ?>;
    let usedNumbers = Array.from({ length: formCount }, (_, i) => i + 1);
    let jumlahMasuk = <?= $room['tbm_jumlahmasuk'] ?>;

    document.getElementById("addFormButton").addEventListener("click", function () {
      let newFormNumber = 1;
      while (usedNumbers.includes(newFormNumber)) {
        newFormNumber++;
      }
      usedNumbers.push(newFormNumber);
      formCount++;

      const formContainer = document.getElementById("formContainer");

      const formHtml = `
            <div class="card mb-3" id="form-${newFormNumber}">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Input Data Inventaris ${newFormNumber}</h4>
                        </div>
                        <div class="col-auto">
                            <a type="button" class="btn btn-danger btn-md removeFormButton" data-id="${newFormNumber}">-</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Inventaris</label>
                            <input class="form-control" type="text" name="noinv-${newFormNumber}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nama Inventaris</label>
                            <input class="form-control" type="text" name="namainv-${newFormNumber}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kondisi</label>
                            <select class="form-select" name="kondisi-${newFormNumber}" required>
                                <option selected disabled>-PILIH-</option>
                                <option value="Baru">Baru</option>
                                <option value="Bekas">Bekas</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">No Seri</label>
                            <input class="form-control" type="text" name="noseri-${newFormNumber}" required>
                        </div>
                    </div>
                </div>
            </div>
        `;

      formContainer.insertAdjacentHTML('beforeend', formHtml);
      jumlahMasuk++;
      document.querySelector('input[name="jumlah"]').value = jumlahMasuk;
    });

    document.getElementById("formContainer").addEventListener("click", function (event) {
      if (event.target.classList.contains("removeFormButton")) {
        const formId = event.target.getAttribute("data-id");
        const formElement = document.getElementById(`form-${formId}`);
        formElement.remove();
        usedNumbers = usedNumbers.filter(number => number !== parseInt(formId));
        formCount--;

        if (formCount === 0) {
          usedNumbers = [];
        }
        jumlahMasuk--;
        document.querySelector('input[name="jumlah"]').value = jumlahMasuk;
      }
    });
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    toggleVisibility();
  });

  function toggleVisibility() {
    var selectBox = document.getElementById("pilihBarang");
    var selectedOption = selectBox.options[selectBox.selectedIndex];
    var jenisBarang = selectedOption ? selectedOption.getAttribute("data-jenis") : null;
    var kantorField = document.querySelector('div[data-field="kantor"]');

    if (jenisBarang === "NON - ATK") {
      kantorField.style.display = "flex";
    } else {
      kantorField.style.display = "none";
    }
  }
</script>
<?= $this->endSection() ?>