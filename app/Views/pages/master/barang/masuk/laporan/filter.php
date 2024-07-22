<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Laporan <?= $title ?></h4>
      </div>
      <form action="<?= base_url('barang/masuk/laporan') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="start_date" class="col-sm-3 col-form-label text-end">Tanggal Awal</label>
                <div class="col-sm-9">
                  <input class="form-control datepicker" type="text"
                    value="<?= set_value('start_date', date('01/m/Y')) ?>" id="start_date" name="start_date">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="end_date" class="col-sm-3 col-form-label text-end">Tanggal Akhir</label>
                <div class="col-sm-9">
                  <input class="form-control datepicker" type="text" value="<?= set_value('end_date', date('t/m/Y')) ?>"
                    id="end_date" name="end_date">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
            <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Barang</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="nama" required>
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
                  <label class="col-sm-3 col-form-label text-end">Vendor</label>
                  <div class="col-sm-9">
                    <select class="form-select select2" name="vendor">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($vendor as $item) { ?>
                        <option value="<?= $item['pc_descrip'] ?>" <?= set_select('vendor', $item['pc_descrip']) ?>>
                          <?= $item['pc_descrip'] ?>
                        </option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
            </div>
          </div>
          <div class="col-sm-12 text-end my-3">
            <button class="btn btn-primary px-4" type="submit">Proses</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>