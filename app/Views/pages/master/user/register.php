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
  <form action="<?= base_url('user/register/save') ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="nama" class="col-sm-3 col-form-label text-end">Name</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" value="<?= set_value('nama') ?>" placeholder="Masukkan Nama Lengkap" id="nama" name="nama" >
                </div>
              </div>
              <div class="mb-3 row">
                <label for="email" class="col-sm-3 col-form-label text-end">User ID</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="email" name="email" value="<?= set_value('email') ?>" placeholder="Masukkan User ID" >
                </div>
              </div>
              <div class="mb-3 row">
                <label for="employee_id" class="col-sm-3 col-form-label text-end">Employee ID</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="employee_id" name="employee_id" value="<?= set_value('employee_id') ?>" placeholder="Masukkan User ID" >
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Cabang</label>
                <div class="col-sm-9">
                  <select class="form-select" name="cabang" >
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($branch as $item) { ?>
                      <option value="<?= $item['pb_brncd'] ?>" <?= set_select('cabang', $item['pb_brncd']) ?>><?= $item['pb_brnnm'] ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Department</label>
                <div class="col-sm-9">
                  <select class="form-select" name="department">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($department as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('department', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Level</label>
                <div class="col-sm-9">
                  <select class="form-select" name="level">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($level as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('level', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="password" class="col-sm-3 col-form-label text-end">Password</label>
                <div class="col-sm-9">
                  <input class="form-control" type="password" id="password" name="password" placeholder="Masukkan Password" >
                </div>
              </div>
              <div class="mb-3 row">
                <label for="confpassword" class="col-sm-3 col-form-label text-end">Konfirmasi Password</label>
                <div class="col-sm-9">
                  <input class="form-control" type="password" id="confpassword" name="confpassword" placeholder="Masukkan Konfirmasi Password" >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4">Simpan</button>
        <a href="<?= base_url('user') ?>" class="btn btn-secondary px-4">Kembali</a>
      </div>
  </form>
</div>
</div>
<?= $this->endSection() ?>