<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('updateDepartLevel/' . $permission['tp_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_name" class="col-sm-3 col-form-label text-end">Divisi</label>
                <div class="col-sm-8">
                  <select class="form-control" id="department" name="department">
                  <?php foreach ($divisi as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>"><?= ($permission['tp_department_id'] == $item['pc_fieldcd']) ? 'selected' : '' ?><?= $item['pc_descrip'] ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <!-- <div class="mb-3 row">
                <label for="" class="col-sm-3 col-form-label text-end">Tambah Akses Lagi?</label>
                <div class="col-sm-8">
                  <select class="form-select" name="cabang" id="cabang">
                    <option disabled selected>-PILIH-</option>
                      <option value="iya">IYA</option>                    
                      <option value="tidak">TIDAK</option>
                  </select> 
                </div>
              </div>    -->
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="m_url" class="col-sm-3 col-form-label text-end">Level</label>
                <div class="col-sm-8">
                  <select class="form-control" id="level" name="level">
                    <?php foreach ($level as $item) : ?>
                      <option value="<?= $item['pc_fieldcd'] ?>"><?= $item['pc_descrip'] ?></option>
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
