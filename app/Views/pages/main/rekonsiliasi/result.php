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
        <a class="btn btn-sm btn-primary" href="<?= base_url('rekonsiliasi/import') ?>">Import data <?= $title ?></a>
      </div>
    </div>
  </div>
</div>
<!-- Start Not Found In CB -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title fw-normal">Tidak ada di <strong>Core Banking</strong> Ada Di <strong>Mobile Banking</strong></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="same">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Mobile Banking</th>
                <th>Core Banking</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($na_cb as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['mb_noref'] ?></td>
                  <td><?= $item['cb_noref'] == null ? "-" : $item['cb_noref'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>
<!-- End Not Found In CB -->
<!-- Start Not Found In MB -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
      <h4 class="card-title fw-normal">Tidak ada di <strong>Mobile Banking</strong> Ada Di <strong>Core Banking</strong></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="same">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Core Banking</th>
                <th>Mobile Banking</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($na_mb as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['cb_noref'] ?></td>
                  <td><?= $item['mb_noref'] == null ? "-" : $item['mb_noref'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>
<!-- End Not Found In MB -->
<!-- Start data same -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Data Sesuai <?= $title ?></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="same">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Core Banking</th>
                <th>Mobile Banking</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($same as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['cb_noref'] ?></td>
                  <td><?= $item['mb_noref'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>
<!-- End data same -->



<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>