<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Proses <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>

<!-- Start Form -->
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Import <?= $title ?></h4>
      </div>
      <form action="<?= base_url($route . '/save/') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="tanggal_doc" class="col-sm-3 col-form-label text-end">Tanggal</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="tanggal_doc" name="tanggal_doc" placeholder="dd/mm/yyyy">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="lampiran" class="col-sm-3 col-form-label text-end">Laporan Aktivitas Cabang</label>
                <div class="col-sm-9">
                  <input class="form-control" type="file" id="lampiran" name="lampiran">
                </div>
              </div>
            </div>
            <div class="col-sm-12 text-end my-3">
              <button class="btn btn-primary px-4" type="submit">Upload</button>
              <a href="<?= base_url('compare-report') ?>" class="btn btn-outline-primary px-4">Kembali</a>
            </div>
          </div>
      </form>
    </div>
  </div>
</div>
<!-- End Form -->
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $(function() {
    $("#tanggal_doc").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
</script>
<?= $this->endSection() ?>