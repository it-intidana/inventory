<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-3">
  <form action="<?= base_url('barang/keluar/save') ?>" class="mb-4" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Tambah Barang Keluar</div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="nama" id="pilih-barang" required>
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
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Jumlah Keluar</label>
                <div class="col-sm-9">
                  <input class="form-control" type="number" value="<?= set_value('jumlah') ?>" id="jumlahBarangMasuk"
                    name="jumlah" min="1" maxlength="30" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Tanggal Keluar</label>
                <div class="col-sm-9">
                  <input class="form-control" name="date" type="date" id="date" value="<?= date('Y-m-d') ?>"
                    min="<?= date('Y-m-d') ?>">
                </div>
              </div>
              <div class="mb-3 row" id="sampaiTanggalContainer" style="display: none;">
                <label class="col-sm-3 col-form-label text-end">Sampai Tanggal</label>
                <div class="col-sm-9">
                  <input class="form-control" name="dateselesai" type="date" id="dateselesai"
                    value="<?= set_value('dateselesai') ?>" min="<?= date('Y-m-d') ?>">
                </div>
              </div>
              <div class="mb-3 row" id="pengguna" style="display: none;">
                <label class="col-sm-3 col-form-label text-end">User Penerima Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="pengguna" style="width: 100%">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($user as $item) { ?>
                      <option value="<?= $item['tu_id'] ?>" <?= set_select('pengguna', $item['tu_id']) ?>>
                        <?= $item['tu_nama'] ?> - <?= $item['department_name'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Keperluan</label>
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
      <div id="formContainer">
      </div>
    </div>
    <div class="col-sm-12 text-end">
      <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
      <a href="<?= base_url('barang/keluar') ?>" class="btn btn-secondary px-4">Kembali</a>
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

    $('#pilih-barang').on('change', function () {
      var selectedOption = $(this).find('option:selected');
      var jenis = selectedOption.data('jenis');
      var tb_id = selectedOption.val();

      if (jenis === 'ATK - ART') {
        checkTbIdInInventaris(tb_id);
      } else {
        $('#pengguna').hide();
        $('#sampaiTanggalContainer').show();
      }
    });

    function checkTbIdInInventaris(tb_id) {
      $.ajax({
        url: '<?= base_url('checkTbIdInInventaris') ?>',
        type: 'POST',
        data: { tb_id: tb_id },
        success: function (response) {
          if (response.exists) {
            $('#pengguna').hide();
          } else {
            $('#pengguna').show();
          }
        },
        error: function () {
          console.error('Error checking tb_id in t_barang_inventaris.');
          $('#pengguna').show();
        }
      });
    }
  });

</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    let formContainer = document.getElementById("formContainer");
    let jumlahBarangMasuk = document.getElementById("jumlahBarangMasuk");
    let pilihBarang = document.getElementById("pilih-barang");

    pilihBarang.addEventListener("change", function () {
      updateForms();
    });

    jumlahBarangMasuk.addEventListener("input", function () {
      updateForms();
    });

    function updateForms() {
      formContainer.innerHTML = '';
      let selectedOption = pilihBarang.options[pilihBarang.selectedIndex];
      let tb_id = selectedOption.value;
      let jumlah = parseInt(jumlahBarangMasuk.value) || 0;

      if (tb_id) {
        checkTbIdInInventaris(tb_id, function (exists) {
          if (exists) {
            for (let i = 1; i <= jumlah; i++) {
              formContainer.insertAdjacentHTML('beforeend', createInventarisForm(i));
              fetchInventarisOptions(tb_id, i);
            }
            initializeSelect2();
          }
        });
      }
    }

    function checkTbIdInInventaris(tb_id, callback) {
      $.ajax({
        url: '<?= base_url('checkTbIdInInventaris') ?>',
        type: 'POST',
        data: { tb_id: tb_id },
        success: function (response) {
          callback(response.exists);
        },
        error: function () {
          console.error('Error checking tb_id in t_barang_inventaris.');
          callback(false);
        }
      });
    }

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
                            <select class="form-select no-inventaris" name="no_inventaris_${number}" id="no-inventaris-${number}" required>
                                <option selected disabled>-PILIH-</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">User Penerima Barang</label>
                            <select class="form-select select2" name="user_${number}" id="user-${number}" required>
                                <option selected disabled>-PILIH-</option>
                                <?php foreach ($user as $item) { ?>
                                      <option value="<?= $item['tu_id'] ?>" <?= set_select('user', $item['tu_id']) ?>>
                                          <?= $item['tu_nama'] ?> - <?= $item['department_name'] ?>
                                      </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function fetchInventarisOptions(tb_id, formNumber) {
      $.ajax({
        url: '<?= base_url('getNoInventarisOptions') ?>',
        type: 'POST',
        data: { tb_id: tb_id },
        success: function (response) {
          let options = '<option selected disabled>-PILIH-</option>';
          response.forEach(function (item) {
            options += `<option value="${item.tbi_id}">${item.tbi_noinv}</option>`;
          });
          document.getElementById(`no-inventaris-${formNumber}`).innerHTML = options;
          $(`#no-inventaris-${formNumber}`).select2();
        },
        error: function () {
          document.getElementById(`no-inventaris-${formNumber}`).innerHTML = '<option selected disabled>Error loading options</option>';
        }
      });
    }

    function initializeSelect2() {
      setTimeout(() => {
        $('.select2').select2();
      }, 0);
    }

    initializeSelect2();
  });

</script>

<script>
  document.getElementById('jumlahBarangMasuk').addEventListener('input', function (event) {
    const value = parseInt(event.target.value);
    if (value < 1) {
      event.target.value = 1;
    } else if (value > 50) {
      event.target.value = 50;
    }
  });
</script>
<?= $this->endSection() ?>