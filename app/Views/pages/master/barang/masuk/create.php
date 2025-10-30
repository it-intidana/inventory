<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row mt-3">
  <form action="<?= base_url('barang/masuk/save') ?>" class="mb-4" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Tanggal Barang Masuk</h4>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Tanggal Masuk</label>
                <div class="col-sm-9">
                  <input class="form-control" name="date" type="date" id="date" value="<?= date('Y-m-d') ?>" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Memo</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('ref') ?>" name="ref" required>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="dataBarangContainer">
      <div class="col-lg-12 data-barang">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Data Barang</h4>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-lg-6 mt-4">
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Barang</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="nama[]" required>
                      <option selected disabled>-PILIH-</option>
                      <?php
                      $jenisBarang = [];
                      foreach ($category as $item) {
                        $jenisBarang[$item['pc_jenis']][] = $item;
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
                  <label class="col-sm-3 col-form-label text-end">Kantor</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="kantor[]">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($kantor as $item) { ?>
                        <option value="<?= $item['pb_shrtnm'] ?>" <?= set_select('kantor', $item['pb_shrtnm']) ?>>
                          <?= $item['pb_brnnm'] ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Merek</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="merek[]">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($merek as $item) { ?>
                        <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('merek', $item['pc_fieldcd']) ?>>
                          <?= $item['pc_descrip'] ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Vendor</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="vendor[]">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($vendor as $item) { ?>
                        <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('vendor', $item['pc_fieldcd']) ?>>
                          <?= $item['pc_descrip'] ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-lg-6 mt-4">
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Jumlah Masuk</label>
                  <div class="col-sm-9">
                    <input class="form-control" type="number" name="jumlah[]" min="1" max="100" required>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Harga Satuan Barang</label>
                  <div class="col-sm-9">
                    <input class="form-control" type="text" name="satuan[]" required>
                    <small class="text-danger mt-2">* Notes :</small><small class="text-muted mt-2"> Masukkan harga
                      barang hanya angka saja</small>
                  </div>
                </div>
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Catatan Barang</label>
                  <div class="col-sm-9">
                    <textarea class="form-control" name="desc[]" rows="3"></textarea>
                  </div>
                </div>
                <div class="mb-3 row">
                  <div class="col-sm-12 text-end">
                    <button type="button" class="btn btn-success btn-add" onclick="addForm()"><i class="ti ti-plus"></i></button>
                    <button type="button" class="btn btn-danger btn-remove" onclick="removeForm(this)"><i class="ti ti-trash"></i></button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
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
    $('input[name="satuan[]"]').on('input', function () {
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
  document.getElementById('jumlahBarangMasuk').addEventListener('input', function (event) {
    const value = parseInt(event.target.value);
    if (value < 1) {
      event.target.value = 1;
    } else if (value > 100) {
      event.target.value = 100;
    }
  });
</script>
<script>
  function addForm() {
    var container = document.getElementById('dataBarangContainer');
    var newForm = container.querySelector('.data-barang').cloneNode(true);
    
    newForm.querySelectorAll('input').forEach(input => input.value = '');
    newForm.querySelectorAll('textarea').forEach(textarea => textarea.value = '');
    newForm.querySelectorAll('select').forEach(select => {
      select.selectedIndex = 0;
      select.style.width = '100%';
      $(select).removeClass('select2-hidden-accessible');
      $(select).next('.select2-container').remove();
      $(select).addClass('select2 form-select');
      $(select).select2({
        placeholder: '-PILIH-',
        allowClear: true
      });
    });
    container.querySelectorAll('.data-barang').forEach(form => {
      form.querySelector('.btn-add').style.display = 'none';
    });

    $(newForm).ready(function () {
      $('input[name="satuan[]"]').on('input', function () {
        var num = $(this).val().replace(/\./g, '');
        if (num != '' && !isNaN(num)) {
          $(this).val(formatNumber(num));
        }
      });
    });
    
    function formatNumber(num) {
      return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
    }

    container.appendChild(newForm);
    newForm.querySelector('.btn-add').style.display = 'inline-block';
  }

  function removeForm(button) {
    var container = document.getElementById('dataBarangContainer');
    var formToRemove = button.closest('.data-barang');

    if (container.querySelectorAll('.data-barang').length > 1) {
      formToRemove.remove();
    }

    var forms = container.querySelectorAll('.data-barang');
    if (forms.length > 0) {
      forms[forms.length - 1].querySelector('.btn-add').style.display = 'inline-block';
    }
  }
</script>
<?= $this->endSection() ?>