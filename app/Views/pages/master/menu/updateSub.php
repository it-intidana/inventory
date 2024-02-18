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
  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box">
        <h4 class="page-title">
          <?= $submenu ?>
        </h4>
      </div>
    </div>
  </div>
  <form action="<?= base_url('updateSubMenu/' . $menu['ms_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="ms_name" class="col-sm-3 col-form-label text-end">Submenu Name</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" placeholder="Masukkan Nama Submenu" id="ms_name"
                   value="<?= $menu['ms_name'] ?>" name="ms_name">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="ms_url" class="col-sm-3 col-form-label text-end">Submenu Url</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" id="ms_url" name="ms_url" value="<?= $menu['ms_url'] ?>"
                    placeholder="Masukkan Submenu Url">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="ms_class" class="col-sm-3 col-form-label text-end">Submenu Class</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" id="ms_class" name="ms_class"
                    value="<?= $menu['ms_class'] ?>" placeholder="Masukkan Submenu Class">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-sm-12 text-end">
          <input type="hidden" id="ms_id" name="ms_id" value="">
          <button class="btn btn-primary px-4">Simpan</button>
        </div>
      </div>
    </div>

  </form>
</div>


<?= $this->endSection() ?>