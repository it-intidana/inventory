<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('user/register') ?>">Tambah User</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>User ID</th>
                <th>Employee ID</th>
                <th>Cabang</th>
                <th>Divisi</th>
                <th>Level</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($users as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tu_nama'] ?></td>
                  <td><?= $item['tu_email'] ?></td>
                  <td><?= $item['tu_employee_id'] ?></td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td><?= $item['department_name'] ?></td>
                  <td><?= $item['level_name'] ?></td>
                  <td>
                    <a href="<?= base_url('user/edit/' . $item['tu_id']) ?>" class="btn btn-sm btn-warning">Ubah Password</a>
                    <a href="<?= base_url('user/profile/' . $item['tu_id']) ?>" class="btn btn-sm btn-info">Profile</a>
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
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>