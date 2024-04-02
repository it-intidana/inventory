<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Laporan <?= $title ?></h4>
      </div>
      <form action="<?= base_url('document/find') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="start_date" class="col-sm-3 col-form-label text-end">Tanggal Awal</label>
                <div class="col-sm-9">
                  <input class="form-control datepicker" type="text" value="<?= set_value('start_date', date('01/m/Y')) ?>" id="start_date" name="start_date">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="end_date" class="col-sm-3 col-form-label text-end">Tanggal Akhir</label>
                <div class="col-sm-9">
                  <input class="form-control datepicker" type="text" value="<?= set_value('end_date', date('t/m/Y')) ?>" id="end_date" name="end_date">
                </div>
              </div>
              <!-- <div class="mb-3 row">
                <label for="referensi" class="col-sm-3 col-form-label text-end">No Referensi</label>
                <div class="col-sm-9">
                  <select class="form-select" name="referensi" id="referensi">
                    <option selected disabled>Pilih</option>
                    <option value="0" <?= set_select('referensi', '0') ?>>Semua</option>
                    <?php foreach ($rooms as $item) { ?>
                      <option value="<?= $item['td_id'] ?>" <?= set_select('referensi', $item['td_id']) ?>><?= $item['td_referensi'] ?></option>
                    <?php   } ?>
                  </select>
                </div>
              </div> -->
            </div>
            <div class="col-lg-6 mt-4">
              <!-- <div class="mb-3 row">
                <label for="divisi" class="col-sm-3 col-form-label text-end">Divisi</label>
                <div class="col-sm-9">
                <select class="form-select" name="divisi" id="divisi">
                    <option selected disabled>Pilih</option>
                    <option value="0" <?= set_select('divisi', '0') ?>>Semua</option>
                    <?php foreach ($rooms as $item) { ?>
                      <option value="<?= $item['td_id'] ?>" <?= set_select('divisi', $item['td_id']) ?>><?= $item['td_divisi'] ?></option>
                    <?php   } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="category" class="col-sm-3 col-form-label text-end">Category</label>
                <div class="col-sm-9">
                  <select class="form-select" name="category" id="category">
                    <option selected disabled>Pilih</option>
                    <option value="0" <?= set_select('category', '0') ?>>Semua</option>
                    <?php foreach ($rooms as $item) { ?>
                      <option value="<?= $item['td_id'] ?>" <?= set_select('category', $item['td_id']) ?>><?= $item['td_category'] ?></option>
                    <?php   } ?>
                  </select>
                </div>
              </div> -->
              <div class="mb-3 row">
                <label for="status" class="col-sm-3 col-form-label text-end">Status</label>
                <div class="col-sm-9">
                  <select class="form-select" name="status" id="status">
                    <option selected disabled>Pilih</option>
                    <option value="Semua" <?= set_select('status', 'Semua') ?>>Semua</option>
                    <option value="Selesai" <?= set_select('status', 'Selesai') ?>>Selesai</option>
                    <option value="Dibatalkan" <?= set_select('status', 'Dibatalkan') ?>>Dibatalkan</option>
                    <option value="Reject" <?= set_select('status', 'Reject') ?>>Reject</option>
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