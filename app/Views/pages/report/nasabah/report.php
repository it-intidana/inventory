<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $title ?></h4>
    </div>
    <?php if (isset($validation)) { ?>
      <div class="alert alert-danger" role="alert">
        <?php echo $validation->listErrors() ?>
      </div>
    <?php } ?>
  </div>
</div>


<!-- Start History -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Laporan</h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Cabang / Unit</th>
                <th>Nama AO</th>
                <th>IBI ID</th>
                <th>Nomor ID</th>
                <th>Nama Debitur</th>
                <th>User Entry</th>
                <th>Tanggal Entry</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;

              foreach ($history as $item) { ?>
                <tr>
                  <td>
                    <?= $no++ ?>
                  </td>
                  <td><?= $item['pb_brnnm'] ?></td>
                  <td>
                    <?= $item['ac_nama_ao'] ?>
                  </td>
                  <td>
                    <a href="<?= base_url($route . '/detail/' . $item['ti_id'] ) ?>" class="text-warning text-decoration-underline">
                      <?= $item['ti_id'] . '/' . date("m/Y", strtotime($item['ti_update_dte'])) ?>
                    </a>

                  </td>
                  <td><?= $item['ti_nomor_id'] ?></td>
                  <td><?= $item['ti_nama_calon_debitur'] ?></td>
                  <td><?= $item['ti_useride'] == null ? 'Start' : $item['ti_useride'] ?></td>
                  <td><?= date("d/m/Y", strtotime($item['ti_update_dte'])) ?></td>
                  <td><?php if ($item['ti_status'] == NULL) { ?>
                      Start
                    <?php } else { ?>
                      <?= $item['ti_status'] == 'A' ? 'Approve' : (($item['ti_status'] == 'B') ? 'Need More Info' : 'Reject')  ?>
                    <?php } ?>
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
<!-- End History -->
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>