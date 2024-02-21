<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $akses ?></h4>
  </div>
</div>
<div class="row">
  <div class="col-lg-12">
    <div class="d-flex justify-content-between mb-3">
      <div class="align-self-center">
        <a class="btn btn-sm btn-primary" href="<?= base_url('addDepartment') ?>">Tambah Divisi Level</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $akses ?></h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>                
                <th>Divisi</th>
                <th>Level</th>                
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
    <?php $no = 1;
    foreach ($permission as $item) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $item['department'] ?></td>
            <td><?= $item['level'] ?></td>
            <td>
                <a href="<?= base_url('user/akses/' . $item['tp_id']) ?>" class="btn btn-sm btn-warning">Beri Akses Permission</a>
                <!-- <a href="<?= base_url('updateDepartment/' . $item['tp_id']) ?>" class="btn btn-sm btn-primary">Update Divisi Level</a> -->
                <a href="<?= base_url('deleteDepart/' . $item['tp_id']) ?>" class="btn btn-sm btn-danger">Delete Divisi Level</a>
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