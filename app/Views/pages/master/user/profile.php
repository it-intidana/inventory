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
  <form action="<?php echo base_url('user/updateProfile/' . $user['tu_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-4 row">
                <label for="email" class="col-sm-3 col-form-label text-end">User ID</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" value="<?= $user['tu_email'] ?>" disabled id="email" name="email" placeholder="Masukkan User ID">
                </div>
              </div>
              <div class="mb-4 row">
                <label for="nama" class="col-sm-3 col-form-label text-end">Nama Lengkap</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" value="<?= $user['tu_nama'] ?>" placeholder="Masukkan Nama Lengkap" id="nama" name="nama" required>
                </div>
              </div>
              <div class="mb-4 row">
                <label for="cabang" class="col-sm-3 col-form-label text-end">Cabang</label>
                <div class="col-sm-8">
                  <select class="form-select" name="cabang">
                    <option disabled selected>-PILIH-</option>
                    <?php foreach($cabang as $item){ ?>
                      <option value="<?= $item['pb_brncd'] ?>"<?php if ($user['tu_kode_cabang'] == $item['pb_brncd']) { ?> selected <?php } ?>><?= $item['pb_brnnm'] ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-4 row">
                <label for="department" class="col-sm-3 col-form-label text-end">Department</label>
                <div class="col-sm-8">
                  <select class="form-select" name="department">
                    <option disabled selected>-PILIH-</option>
                    <?php foreach($department as $item){ ?>
                      <option value="<?= $item['pc_fieldcd'] ?>"<?php if ($user['tu_department_id'] == $item['pc_fieldcd']) { ?> selected <?php } ?>><?= $item['pc_descrip'] ?></option>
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
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= $user['tu_level'] == $item['pc_fieldcd'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-4 row">
                <label for="employee" class="col-sm-3 col-form-label text-end">Employee ID</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" value="<?= $user['tu_employee_id'] ?>" id="employee" name="employee" placeholder="Masukkan Employee ID">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12 text-end">
        <button class="btn btn-primary px-4" type="submit">Simpan</button>
        <a href="<?= base_url('user') ?>" class="btn btn-secondary px-4">Kembali</a>
      </div>
  </form>
</div>
</div>
<?= $this->endSection() ?>