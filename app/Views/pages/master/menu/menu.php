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
        <a class="btn btn-sm btn-primary" href="<?= base_url('add') ?>">Tambah Menu</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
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
                <th>Menu Name</th>
                <th>Menu Url</th>
                <th>Menu Icon</th>
                <th>Menu Class</th>                
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($menu as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['m_name'] ?></td>
                  <td><?= $item['m_url'] ?></td>
                  <td><?= $item['m_icon'] ?></td>
                  <td><?= $item['m_class'] ?></td>                  
                  <td>
                    <a href="<?= base_url('update/' . $item['m_id']) ?>" class="btn btn-sm btn-info">Update Menu</a>
                    <a href="<?= base_url('delete/' . $item['m_id']) ?>" class="btn btn-sm btn-danger">Delete Menu</a>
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