<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Inventaris</h4>
      </div>
      <form action="<?= base_url('barang/inventaris') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Barang</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="nama" required>
                    <option value="0">Semua</option>
                    <?php
                    $jenisBarang = [];
                    foreach ($category as $item) {
                      $jenisBarang[$item['pc_jenis']][] = $item;
                    }
                    foreach ($jenisBarang as $jenis => $items): ?>
                      <optgroup label="<?= $jenis ?>">
                        <?php foreach ($items as $item): ?>
                          <option value="<?= $item['tb_id'] ?>" data-jenis="<?= $item['pc_jenis'] ?>">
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
                    <option value="0">Semua</option>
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
                <label class="col-sm-3 col-form-label text-end">Merek</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="merek">
                    <option value="0">Semua</option>
                    <?php foreach ($merek as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('merek', $item['pc_fieldcd']) ?>>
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