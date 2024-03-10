<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title mb-2">Laporan Aktivitas Nasabah</h4>
    <h4 class="card-title"></h4>
  </div>
</div>
<!-- Start Laporan Aktivitas Nasabah -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">
        List Aktivitas Nasabah
        </h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="aktivitas">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User ID</th>
                <th>Date</th>
                <th>Type</th>
                <th>Info</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($nasabah as $item) : ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tan_user_id'] ?></td>
                  <td><?= $item['tan_date'] ?></td>
                  <td><?= $item['tan_type'] ?></td>
                  <td><?= $item['tan_info'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Laporan Aktivitas Nasabah -->

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script>
  const max_off_us = new simpleDatatables.DataTable("#aktivitas", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
</script>
<?= $this->endSection() ?>