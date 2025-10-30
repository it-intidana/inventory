<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<form action="<?= base_url('barang/masuk/update/' . $room['tbm_id']) ?>" class="mb-4" method="POST"
    enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="col-lg-12 mt-3">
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
                  <input class="form-control" name="date" type="date" id="date" value="<?= $room['tbm_date'] ?>"
                    required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">No Memo</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= $room['tbm_noorder'] ?>" name="ref" required>
                </div>
              </div> 
            </div>
          </div>
        </div>
      </div>
    </div>

<div class="row mt-3"> 
    <div class="col-lg-12">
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
                  <select class="form-select select2" name="nama" id="pilihBarang" onchange="toggleVisibility()">
                    <option selected disabled>-PILIH-</option>
                    <?php
                    $jenisBarang = [];
                    foreach ($category as $item) {
                      $jenisBarang[$item['pc_jenis']][] = $item;
                    }
                    foreach ($jenisBarang as $jenis => $items): ?>
                      <optgroup label="<?= $jenis ?>">
                        <?php foreach ($items as $item): ?>
                          <option value="<?= $item['tb_id'] ?>" <?= $room['tb_id'] == $item['tb_id'] ? 'selected' : '' ?>
                            data-jenis="<?= $item['pc_jenis'] ?>">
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
                  <select class="form-select select2" name="kantor">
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
                <label class="col-sm-3 col-form-label text-end">Merek</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="merek">
                    <option value="">-Pilih-</option>
                    <?php foreach ($merek as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= $room['tbm_merek'] == $item['pc_fieldcd'] ? 'selected' : '' ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Vendor</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="vendor">
                    <option value="">-Pilih-</option>
                    <?php foreach ($vendor as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= $room['tbm_vendor'] == $item['pc_fieldcd'] ? 'selected' : '' ?>>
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
                  <input class="form-control" type="number" value="<?= $room['tbm_jumlahmasuk'] ?>" name="jumlah" id="jumlahBarangMasuk"
                    min="1" max="100" required>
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
                <label class="col-sm-3 col-form-label text-end">Catatan Barang</label>
                <div class="col-sm-9">
                  <textarea class="form-control" type="text" name="desc"
                    rows="3"><?= $room['tbm_keterangan'] ?></textarea>
                </div>
              </div>
            </div>
          </div>          
          <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
            <a href="<?= base_url('barang/masuk') ?>" class="btn btn-secondary px-4">Kembali</a>
          </div>
        </div>
      </div>
    </div>
  </form>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function () {    
    $('input[name="satuan"]').each(function () {
      var num = $(this).val().replace(/\./g, '');
      if (num != '' && !isNaN(num)) {
        $(this).val(formatNumber(num));
      }
    });
    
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
  document.getElementById('jumlahBarangMasuk').addEventListener('input', function (event) {
    const value = parseInt(event.target.value);
    if (value < 1) {
      event.target.value = 1;
    } else if (value > 100) {
      event.target.value = 100;
    }
  });
</script>
<?= $this->endSection() ?>