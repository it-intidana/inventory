<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Laporan <?= $title ?></h4>
      </div>
      <form action="<?= base_url('pipeline/find') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <?php if (session()->get('user_cabang') == "001") { ?>
                <div class="mb-3 row">
                  <label for="cabang" class="col-sm-3 col-form-label text-end">Cabang</label>
                  <div class="col-sm-9">
                    <select class="form-select" name="cabang" id="cabang">
                      <option selected disabled>-PILIH-</option>
                      <option value="SME">SME</option>
                      <option value="UMKM">UMKM</option>
                      <?php foreach ($branch as $item) : ?>
                        <option value="<?= $item['pb_brncd'] ?>" <?= $item['pb_brncd'] == session()->get('user_cabang')  ? 'selected' : '' ?> <?= set_select('cabang', $item['pb_brncd']) ?>><?= $item['pb_brnnm'] ?> </option>
                      <?php endforeach ?>
                    </select>
                  </div>
                </div>
              <?php } ?>
              <div class="mb-3 row">
                <label for="start_date" class="col-sm-3 col-form-label text-end">Tanggal Awal</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" placeholder="dd/mm/yy" value="<?= $start_date ?>" id="start_date" name="start_date">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="end_date" class="col-sm-3 col-form-label text-end">Tanggal Akhir</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" placeholder="dd/mm/yy" value="<?= $end_date ?>" id="end_date" name="end_date">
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