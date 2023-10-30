<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Form Pengajuan <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Form <?= $title ?></h4>
      </div>
      <form action="<?= base_url($route . '/save/' . $nasabah['ti_id']) ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="document_in" class="col-sm-3 col-form-label text-end">Document In</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="document_in" name="document_in" value="<?= set_value('document_in') ?>" placeholder="dd/mm/yyyy">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="tanggal" class="col-sm-3 col-form-label text-end">Tanggal Slik</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="tanggal" name="tanggal" value="<?= set_value('tanggal') ?>" placeholder="dd/mm/yyyy">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="keterangan" class="col-sm-3 col-form-label text-end">Keterangan</label>
                <div class="col-sm-9">
                  <textarea class="form-control" id="keterangan" name="keterangan" placeholder="Masukkan keterangan" rows="7"><?= set_value('keterangan') ?></textarea>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="lampiran_1" class="col-sm-3 col-form-label text-end">Slik 1</label>
                <div class="col-sm-9">
                  <input class="form-control" type="file" id="lampiran_1" name="lampiran_1">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="lampiran_2" class="col-sm-3 col-form-label text-end">Slik 2</label>
                <div class="col-sm-9">
                  <input class="form-control" type="file" id="lampiran_2" name="lampiran_2">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="lampiran_3" class="col-sm-3 col-form-label text-end">Lampiran 1</label>
                <div class="col-sm-9">
                  <input class="form-control" type="file" id="lampiran_3" name="lampiran_3">
                </div>
              </div>
            </div>
            <div class="col-sm-12 text-end my-3">
              <button class="btn btn-primary px-4" name="status" value="A" type="submit">Approve</button>
              <button class="btn btn-warning px-4" name="status" value="B" type="submit">Need More Info</button>
            </div>
          </div>
      </form>
    </div>
  </div>
</div>
<!-- start history -->
<?= $this->include('components/history/index') ?>
<!-- end history -->
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
  $(function() {
    $("#tanggal").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
  $(function() {
    $("#document_in").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
</script>


<?= $this->endSection() ?>