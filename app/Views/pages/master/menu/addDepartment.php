<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $department ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('addDepartLevel') ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Divisi</label>
                <div class="col-sm-8">
                  <select class="form-control" id="department" name="department">
                    <?php foreach ($divisi as $item): ?>
                      <option value="<?= $item['pc_fieldcd'] ?>"><?= $item['pc_descrip'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Menu</label>
                <div class="col-sm-8">
                  <?php foreach ($menu as $item): ?>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="<?= $item['m_id'] ?>"
                        id="menu<?= $item['m_id'] ?>" name="menu[]">
                      <label class="form-check-label" for="menu<?= $item['m_id'] ?>">
                        <?= $item['m_name'] ?>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Level</label>
                <div class="col-sm-8">
                  <select class="form-control" id="level" name="level">
                    <?php foreach ($level as $item): ?>
                      <option value="<?= $item['pc_fieldcd'] ?>"><?= $item['pc_descrip'] ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Submenu</label>
                <div class="col-sm-8">
                  <?php foreach ($submenus as $item): ?>
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="<?= $item['ms_id'] ?>"
                        id="submenu<?= $item['ms_id'] ?>" name="submenu[]">
                      <label class="form-check-label" for="submenu<?= $item['ms_id'] ?>">
                        <?= $item['ms_name'] ?>
                      </label>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4">Simpan</button>
  </form>
  <a href="<?= base_url('user/permission') ?>" class="btn btn-secondary px-4">Kembali</a>
</div>
</div>

<?= $this->endSection() ?>