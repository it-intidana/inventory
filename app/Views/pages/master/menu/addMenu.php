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
  <form action="<?= base_url('addMenu') ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Menu Name</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" placeholder="Masukkan Nama Menu" id="m_name" name="m_name">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_url" class="col-sm-3 col-form-label text-end">Menu Url</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" id="m_url" name="m_url" value="<?= set_value('m_url') ?>"
                    placeholder="Masukkan Menu Url">
                </div>
              </div>

            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_icon" class="col-sm-3 col-form-label text-end">Menu Icon</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" id="m_icon" name="m_icon" value="<?= set_value('m_icon') ?>"
                    placeholder="Masukkan Menu Icon">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="m_icon" class="col-sm-3 col-form-label text-end">Menu Module</label>
                <div class="col-sm-8">
                  <select class="form-control" id="m_module_id" name="m_module_id">
                    <?php foreach ($module as $moduleId): ?>
                      <option value="<?= $moduleId['m_module_id'] ?>">
                        <?= $moduleId['m_module_id'] ?>
                      </option>
                    <?php endforeach; ?>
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

<?= $this->endSection() ?>