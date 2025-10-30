<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Laporan <?= $title ?></h4>
      </div>
      <form action="<?= base_url('pinjam/laporan') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="start_date" class="col-sm-3 col-form-label text-end">Tanggal Awal</label>
                <div class="col-sm-9">
                  <input class="form-control" type="date" value="<?= set_value('start_date', date('Y-m-01')) ?>"
                    id="start_date" name="start_date">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="end_date" class="col-sm-3 col-form-label text-end">Tanggal Akhir</label>
                <div class="col-sm-9">
                  <input class="form-control" type="date" value="<?= set_value('end_date', date('Y-m-t')) ?>"
                    id="end_date" name="end_date">
                </div>
              </div>

            </div>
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
                <label class="col-sm-3 col-form-label text-end">Divisi</label>
                <div class="col-sm-9">
                  <select class="form-select select2" name="divisi">
                    <option value="0">Semua</option>
                    <?php foreach ($divisi as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('divisi', $item['pc_fieldcd']) ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="status" class="col-sm-3 col-form-label text-end">Status</label>
                <div class="col-sm-9">
                  <select class="form-select" name="status" id="status">
                    <option selected disabled>Pilih</option>
                    <option value="Semua" <?= set_select('status', 'Semua') ?>>Semua</option>
                    <option value="Selesai" <?= set_select('status', 'Selesai') ?>>Selesai</option>
                    <option value="Dibatalkan" <?= set_select('status', 'Dibatalkan') ?>>Dibatalkan</option>
                    <option value="Ditolak" <?= set_select('status', 'Ditolak') ?>>Ditolak</option>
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