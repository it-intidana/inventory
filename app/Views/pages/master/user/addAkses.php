<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">
        <?= $title ?>
      </h4>
    </div>
  </div>
</div>

<?= $this->include('layout/listErrors') ?>
<div class="row">
<form action="<?= base_url('user/addAkses/' . $user['tu_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Department</label>
                <div class="col-sm-8">
                  <select class="form-select" name="department">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($department as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('department', $item['pc_fieldcd']) ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>              
                <div class="mb-3 row">
                  <label class="col-sm-3 col-form-label text-end">Level</label>
                  <div class="col-sm-8">
                    <select class="form-select" name="level">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($level as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('level', $item['pc_fieldcd']) ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php } ?>
                    </select>
                  </div>
                </div>                                        
            </div>

            <div class="col-lg-6 mt-4">
    <div class="mb-3 row">
        <label class="col-sm-3 col-form-label text-end">Menu</label>
        <div class="col-sm-9">
            <select class="form-select" name="menu" id="menu">
                <option selected disabled>-PILIH-</option>
                <?php foreach ($menu as $item) { ?>
                    <option value="<?= $item['m_id'] ?>" <?= set_select('menu', $item['m_id']) ?>>
                        <?= $item['m_name'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>    
        <div class="mb-3 row">
            <label class="col-sm-3 col-form-label text-end">Submenu</label>
            <div class="col-sm-9">
                <select class="form-select" name="submenu" id="submenu">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($submenu as $item) { ?>
                        <option value="<?= $item['ms_id'] ?>" <?= set_select('submenu', $item['ms_id']) ?>>
                            <?= $item['ms_name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>    
</div>

          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4">Simpan</button>
      </div>      
  </form>
</div>
</div>

<?= $this->endSection() ?>