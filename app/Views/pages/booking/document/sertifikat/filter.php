<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Sertifikat</h4>
      </div>
      <form action="<?= base_url('document/doc/find') ?>" method="POST">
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
                <label for="kelurahan" class="col-sm-3 col-form-label text-end">Kelurahan</label>
                <div class="col-sm-9">
                  <select class="form-select" name="kelurahan" id="kelurahan">
                    <option selected disabled>Pilih</option>
                    <option value="0" <?= set_select('kelurahan', '0') ?>>Semua</option>
                    <?php
                    $uniqueKelurahan = array_unique(array_column($rooms, 'td_kelurahan')); 
                    foreach ($uniqueKelurahan as $kelurahan) { 
                      ?>
                      <option value="<?= $kelurahan ?>" <?= set_select('kelurahan', $kelurahan) ?>>
                        <?= $kelurahan ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="nomor" class="col-sm-3 col-form-label text-end">Nomor</label>
                <div class="col-sm-9">
                  <select class="form-select" name="nomor" id="nomor">
                    <option selected disabled>Pilih</option>
                    <option value="0" <?= set_select('nomor', '0') ?>>Semua</option>
                    <?php
                    $uniqueNomor = array_unique(array_column($rooms, 'td_referensi')); 
                    foreach ($uniqueNomor as $nomor) { 
                      ?>
                      <option value="<?= $nomor ?>" <?= set_select('nomor', $nomor) ?>>
                        <?= $nomor ?>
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