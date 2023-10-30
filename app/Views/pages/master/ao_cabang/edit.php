<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Edit <?= $title ?></h4>
    </div>
    <?php if (isset($validation)) { ?>
      <div class="alert alert-danger" role="alert">
        <?php echo $validation->listErrors() ?>
      </div>
    <?php } ?>
  </div>
</div>

<div class="row">
  <form action="<?= base_url('ao-cabang/update/' . $ao_cabang['ac_id']) ?>" class="mb-4" method="POST">
    <div class="col-lg-12 ">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-8 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Cabang</label>
                <div class="col-sm-9">
                  <select class="form-select" name="cabang">
                    <?php foreach ($branch as $item) { ?>
                      <option value="<?= $item['pb_brncd'] ?>" <?php if ($ao_cabang['ac_kode_cabang'] == $item['pb_brncd']) { ?> selected <?php } ?>>
                        <?= $item['pb_brnnm'] ?>
                      </option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end" for="nama_ao">Nama AO</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="nama_ao" name="nama_ao" value="<?= $ao_cabang['ac_nama_ao'] ?>" placeholder="Masukkan Nama AO">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end" for="employee_id">Employee ID</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="employee_id" name="employee_id" value="<?= $ao_cabang['ac_employee_id'] ?>" placeholder="Masukkan Nama AO">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end" for="business">Business Code</label>
                <div class="col-sm-9">
                  <select class="form-select" name="business">
                    <?php if ($ao_cabang['ac_businesscd'] == 'S') { ?>
                      <option value="S" selected>
                        S
                      </option>
                      <option value="K">
                        K
                      </option>
                    <?php } else { ?>
                      <option value="K" selected>K</option>
                      <option value="S">
                        S
                      </option>
                    <?php     } ?>


                  </select>
                </div>
              </div>
            </div>
            <div class="col-sm-12 text-end">
              <button class="btn btn-primary px-4">Simpan</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<?= $this->endSection() ?>