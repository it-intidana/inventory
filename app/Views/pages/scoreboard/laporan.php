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
        <a class="btn btn-sm btn-primary" href="#">Add new</a>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List <?= $title ?></h4>
      </div><!--end card-header-->
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="datatable_1">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>IBI ID</th>
                <th>Nama Debitur</th>
                <th>Cabang/Unit</th>
                <th>Nama AO</th>
                <th>Plafond</th>
                <th>Tanggal SPPK</th>
                <th>Jenis Usaha</th>
                <th>Status</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div> <!-- end col -->
</div>


<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>