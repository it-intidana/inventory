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
<!-- data user -->
<div class="row">
  <form action=" " class="mb-4" method="POST">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-4 row">
                <label for="nama" class="col-sm-3 col-form-label text-end">Nama Lengkap</label>
                <div class="col-sm-8">
                  <input class="form-control" type="text" value="<?= $user['tu_nama'] ?>" disabled id="nama" name="nama"
                    required>
                </div>
              </div>
              <div class="mb-4 row">
            <label for="tu_level" class="col-sm-3 col-form-label text-end">Level</label>
            <div class="col-sm-8">
                <?php foreach ($level as $l) { ?>
                    <?php if ($l['tu_id'] == $user['tu_id']) { ?>
                        <input class="form-control" type="text" value="<?= $l['tu_level_description'] ?>" disabled id="nama" name="nama" required>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-4 row">
                <label for="department" class="col-sm-3 col-form-label text-end">Department</label>
                <div class="col-sm-8">
                  <select disabled class="form-select" name="department">
                    <option disabled selected>-PILIH-</option>
                    <?php foreach ($department as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?php if ($user['tu_department_id'] == $item['pc_fieldcd']) { ?> selected <?php } ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
              </div>
              <div class="mb-4 row">
                <label for="employee" class="col-sm-3 col-form-label text-end">Employee ID</label>
                <div class="col-sm-8">
                  <input disabled class="form-control" type="text" value="<?= $user['tu_employee_id'] ?>" id="employee"
                    name="employee" placeholder="Masukkan Employee ID">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
  </form>

  <!-- data Permission -->
  <div class="row">
    <div class="col-sm-12">
      <div class="page-title-box">
        <h4 class="page-title">Table Permission</h4>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <div class="col-sm-12 text-end">
            <a href="<?= base_url('user/beriAkses/' . $user['tu_id']) ?>" class="btn btn-warning px-4">Tambah
              Permission</a>
          </div>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table" id="datatable_1">
              <thead class="thead-light">
                <tr>
                  <th>No</th>
                  <th>Menu</th>
                  <th>Submenu</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($permission as $items) { ?>
                  <tr>
                    <td>
                      <?= $no++ ?>
                    </td>
                    <td>
                      <?= $items['menu_name'] ?>
                    </td>
                    <td>
                      <?= $items['submenu_name'] ?>
                    </td>
                    <td>
                      <a href="<?= base_url('user/ubahAkses/' . $items['tp_id']) ?>"
                        class="btn btn-info btn-sm">Update</a>
                      <a href="<?= base_url('user/deleteAkses/' . $items['tp_id']) ?>"
                        class="btn btn-danger btn-sm">Delete</a>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>