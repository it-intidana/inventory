<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-4">
  <form action="<?= base_url('barang/keluar/update/' . $room['tbk_id']) ?>" class="mb-4" method="POST"
    enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Edit Request Barang Keluar</h4>
        </div>
        <div class="card-body">
          <div class="row">
            <?php if (!$hasInventaris) { ?>
              <div class="col-lg-6 mt-4">
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Barang</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="nama" id="pilih-barang">
                      <option selected disabled>-PILIH-</option>
                      <?php
                      $jenisBarang = [];
                      foreach ($atk as $item) {
                        $jenisBarang[$item['pc_descrip']][] = $item;
                      }
                      foreach ($jenisBarang as $jenis => $items): ?>
                        <optgroup label="<?= $jenis ?>">
                          <?php foreach ($items as $item): ?>
                            <option value="<?= $item['tb_id'] ?>" data-jenis="<?= $item['pc_descrip'] ?>"
                              <?= $room['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>>
                              <?= $item['tb_name'] ?>
                            </option>
                          <?php endforeach; ?>
                        </optgroup>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Tanggal Keluar</label>
                  <div class="col-sm-9">
                    <input class="form-control" name="date" type="date" id="date" value="<?= $room['tbk_date'] ?>"
                      min="<?= date('Y-m-d') ?>">
                  </div>
                </div>
                <div class="mb-3 row" id="pengguna">
                  <label class="col-sm-3 col-form-label text-end">User Penerima Barang</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="pengguna" id="pengguna">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($user as $item) { ?>
                        <option value="<?= $item['tu_id'] ?>" <?= in_array($item['tu_id'], $tbk_users) ? 'selected' : '' ?>>
                          <?= $item['tu_nama'] ?> - <?= $item['department_name'] ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mt-4">
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Jumlah Keluar</label>
                  <div class="col-sm-9">
                    <input class="form-control" type="number" value="<?= $room['tbk_jumlahkeluar'] ?>" name="jumlah"
                      min="1" max="100" required>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Keperluan</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" type="text" name="desc"
                      rows="3"><?= $room['tbk_keperluan'] ?></textarea>
                  </div>
                </div>
              </div>
            <?php } else { ?>
              <div class="col-lg-6 mt-4">
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Barang</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="nama" id="pilih-barang" >
                      <option selected disabled>-PILIH-</option>
                      <?php
                      $jenisBarang = [];
                      foreach ($category as $item) {
                        $jenisBarang[$item['pc_jenis']][] = $item;
                      }
                      foreach ($jenisBarang as $jenis => $items): ?>
                        <optgroup label="<?= $jenis ?>">
                          <?php foreach ($items as $item): ?>
                            <option value="<?= $item['tb_id'] ?>" data-jenis="<?= $item['pc_jenis'] ?>"
                              <?= $room['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>>
                              <?= $item['tb_name'] ?>
                            </option>
                          <?php endforeach; ?>
                        </optgroup>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Tanggal Keluar</label>
                  <div class="col-sm-9">
                    <input class="form-control" name="date" type="date" id="date" value="<?= $room['tbk_date'] ?>"
                      min="<?= date('Y-m-d') ?>">
                  </div>
                </div>
                <div class="mb-3 row" id="sampaiTanggalContainer">
                  <label class="col-sm-3 col-form-label text-end">Sampai Tanggal</label>
                  <div class="col-sm-9">
                    <input class="form-control" name="dateselesai" type="date" id="dateselesai"
                      value="<?= $room['tbk_selesai'] ?>" min="<?= date('Y-m-d') ?>">
                      <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Diisi jika untuk
                pemakaian jangka pendek</small>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mt-4">
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Jumlah Keluar</label>
                  <div class="col-sm-9">
                    <input class="form-control" type="number" id="jumlahInput" value="<?= $room['tbk_jumlahkeluar'] ?>"
                      name="jumlah" min="1" max="100" readonly>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Keperluan</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" type="text" name="desc"
                      rows="3"><?= $room['tbk_keperluan'] ?></textarea>
                  </div>
                </div>
              </div>
              <div class="container mt-5">
    <a id="addFormButton" class="btn btn-primary mb-3">+</a>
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
                            <select class="form-select no-inventaris select2" name="noinv-<?= $index + 1 ?>"
                                id="no-inventaris-<?= $index + 1 ?>">
                                <option selected disabled>-PILIH-</option>
                                <?php foreach ($inventaris as $item) { ?>
                                    <option value="<?= $item['tbi_noinv'] ?>" <?= $item['tbi_noinv'] == $inv['tbi_noinv'] ? 'selected' : '' ?>>
                                        <?= $item['tbi_noinv'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">User</label>
                            <select class="form-select select2" name="user-<?= $index + 1 ?>">
                                <option selected disabled>-PILIH-</option>
                                <?php foreach ($user as $item) { ?>
                                    <option value="<?= $item['tu_id'] ?>" <?= $item['tu_id'] == $inv['tbi_user_at'] ? 'selected' : '' ?>>
                                        <?= $item['tu_nama'] ?> - <?= $item['department_name'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
            <?php } ?>
            <div class="col-sm-12 text-end">
              <button type="submit" class="btn btn-primary px-4 me-2">Perbarui</button>
              <a href="<?= base_url('barang/keluar') ?>" class="btn btn-secondary px-4">Kembali</a>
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
  function fetchInventarisOptions(tb_id, formNumber, selectedValue) {
    $.ajax({
      url: '<?= base_url('getNoInventarisOptionsEdit') ?>',
      type: 'POST',
      data: { tb_id: tb_id },
      success: function (response) {
        let options = '<option selected disabled>-PILIH-</option>';
        response.forEach(function (item) {
          options += `<option value="${item.tbi_id}" ${item.tbi_noinv == selectedValue ? 'selected' : ''}>${item.tbi_noinv}</option>`;
        });
        document.getElementById(`no-inventaris-${formNumber}`).innerHTML = options;
      },
      error: function () {
        document.getElementById(`no-inventaris-${formNumber}`).innerHTML = '<option selected disabled>Error loading options</option>';
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    let formCount = <?= count($inventaris) ?>;
    let usedNumbers = Array.from({ length: formCount }, (_, i) => i + 1);
    let jumlahKeluar = <?= $room['tbk_jumlahkeluar'] ?>;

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
                      <select class="form-select no-inventaris select2" name="noinv-${newFormNumber}" id="no-inventaris-${newFormNumber}">
                          <option selected disabled>-PILIH-</option>
                          <?php foreach ($allInventaris as $item) { ?>
                                <option value="<?= $item['tbi_noinv'] ?>"><?= $item['tbi_noinv'] ?></option>
                          <?php } ?>
                      </select>
                  </div>
                  <div class="col-md-6 mb-3">
                      <label class="form-label">User Penerima Barang</label>
                      <select class="form-select select2" name="user-${newFormNumber}">
                          <option selected disabled>-PILIH-</option>
                          <?php foreach ($user as $item) { ?>
                                <option value="<?= $item['tu_id'] ?>"><?= $item['tu_nama'] ?> - <?= $item['department_name'] ?></option>
                          <?php } ?>
                      </select>
                  </div>
              </div>
          </div>
      </div>
    `;

      formContainer.insertAdjacentHTML('beforeend', formHtml);
      jumlahKeluar++;
      document.querySelector('input[name="jumlah"]').value = jumlahKeluar;
      const selectedOption = document.querySelector('#pilih-barang').selectedOptions[0];
      const tb_id = selectedOption ? selectedOption.value : null;
      if (tb_id) {
        fetchInventarisOptions(tb_id, newFormNumber);
      }

      $(`#no-inventaris-${newFormNumber}, select[name="user-${newFormNumber}"]`).select2({
        placeholder: '-Pilih-',
        allowClear: true
      });
    });

    document.getElementById("formContainer").addEventListener("click", function (event) {
      if (event.target.classList.contains("removeFormButton")) {
        const formId = event.target.getAttribute("data-id");
        const formElement = document.getElementById(`form-${formId}`);
        const no_inventaris = document.getElementById(`no-inventaris-${formId}`).value;

        formElement.remove();
        usedNumbers = usedNumbers.filter(number => number !== parseInt(formId));
        formCount--;

        if (formCount === 0) {
          usedNumbers = [];
        }
        jumlahKeluar--;
        document.querySelector('input[name="jumlah"]').value = jumlahKeluar;

        if (no_inventaris) {
          updateInventoryOnRemove(no_inventaris);
        }
      }
    });

    const selectedOption = document.querySelector('#pilih-barang').selectedOptions[0];
    const tb_id = selectedOption ? selectedOption.value : null;
    if (tb_id) {
      usedNumbers.forEach(number => {
        const selectedValue = document.getElementById(`no-inventaris-${number}`).value;
        fetchInventarisOptions(tb_id, number, selectedValue);
      });
    }
  });
</script>

<?= $this->endSection() ?>