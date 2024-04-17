<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Dokumen</h4>
      </div>
      <form action="<?= base_url('document/management-dokumen') ?>" method="POST">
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
                <label for="category" class="col-sm-3 col-form-label text-end">Category</label>
                <div class="col-sm-9">
                  <select class="form-select" name="category" id="category">
                    <option selected disabled>Pilih</option>
                    <option value="0" <?= set_select('category', '0') ?>>Semua</option>
                    <?php
                    $uniqueCategories = array_unique(array_column($rooms, 'td_category')); 
                    foreach ($uniqueCategories as $category) { 
                      ?>
                      <option value="<?= $category ?>" <?= set_select('category', $category) ?>>
                        <?= $category ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <?php if (session()->get('user_department') == '0000' || session()->get('user_department') == '0018') { ?>
              <div class="mb-3 row">
                <label for="divisi" class="col-sm-3 col-form-label text-end">Divisi</label>
                <div class="col-sm-9">
                  <select class="form-select" name="divisi" id="divisi">
                    <option selected disabled>Pilih</option>
                    <option value="0" <?= set_select('divisi', '0') ?>>Semua</option>
                    <?php
                    $uniqueCategories = array_unique(array_column($rooms, 'td_divisi', 'td_descrip'));
                    foreach ($uniqueCategories as $pc_descrip => $divisi) {
                      ?>
                      <option value="<?= $divisi ?>" <?= set_select('divisi', $divisi) ?>>
                        <?= $pc_descrip ?> 
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <?php } ?>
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