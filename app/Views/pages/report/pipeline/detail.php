<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<!-- Start data nasabah -->
<?= $this->include('components/detail/nasabah_information') ?>
<!-- End data nasabah -->
<!-- Start Form -->
<!-- Start Form -->
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Form
          <?= $this->include('components/progress/list_progress') ?>
          - Status: <?= $progress['tp_status'] == 'A' ? 'Approve' : (($progress['tp_status'] == 'B') ? 'Need More Info' : 'Reject')  ?>
        </h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6 mt-4">
            <input type="hidden" class="form-control" id="o_file1" name="o_file1" value="<?= $progress['tp_attachment_1']; ?>">
            <input type="hidden" class="form-control" id="o_file2" name="o_file2" value="<?= $progress['tp_attachment_2']; ?>">
            <input type="hidden" class="form-control" id="o_file3" name="o_file3" value="<?= $progress['tp_attachment_3']; ?>">
            <div class="mb-3 row">
              <label for="plafond" class="col-sm-3 col-form-label text-end">Rekomendasi Plafond</label>
              <div class="col-sm-9">
                <input readonly class="form-control number-separator" type="text" value="<?= $progress['tp_plafond'] ?>" placeholder="Masukkan Rekomendasi Plafond" id="plafond" name="plafond">
              </div>
            </div>
            <?php if ($progress['tp_document_in'] != null) { ?>
              <div class="mb-3 row">
                <label for="document_in" class="col-sm-3 col-form-label text-end">Document In</label>
                <div class="col-sm-9">
                  <input readonly class="form-control" type="text" value="<?= date("d/m/Y", strtotime($progress['tp_document_in'])) ?>" id="document_in" name="document_in">
                </div>
              </div>
            <?php } ?>
            <?php if ($progress['tp_date'] != null) { ?>
              <div class="mb-3 row">
                <label for="document_out" class="col-sm-3 col-form-label text-end">Tanggal
                  <?= $this->include('components/progress/list_progress') ?>
                </label>
                <div class="col-sm-9">
                  <input readonly class="form-control" type="text" value="<?= date("d/m/Y", strtotime($progress['tp_date'])) ?>" id="tanggal" name="tanggal">
                </div>
              </div>
            <?php } else { ?>
              <div class="mb-3 row">
                <label for="submit_dokumen" class="col-sm-3 col-form-label text-end">Tanggal Pengajuan Nasabah</label>
                <div class="col-sm-9">
                  <input readonly class="form-control" type="text" value="<?= date("d/m/Y", strtotime($progress['ti_tanggal_submit_dokumen'])) ?>" id="submit_dokumen" name="submit_dokumen">
                </div>
              </div>
            <?php } ?>
            <div class="mb-3 row">
              <label for="keterangan" class="col-sm-3 col-form-label text-end">Keterangan</label>
              <div class="col-sm-9">
                <textarea readonly class="form-control" id="keterangan" name="keterangan" rows="3"><?= $progress['tp_keterangan'] ?></textarea>
              </div>
            </div>
          </div>
          <?= $this->include('components/detail/attachment') ?>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<!-- End Form -->
<!-- End Form -->
<!-- Start History -->
<?= $this->include('components/history/index') ?>
<!-- End History -->

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script>
  easyNumberSeparator({
    selector: '.number-separator',
    separator: ',',
  })
</script>
<script>
  $(function() {
    $("#document_in").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
  $(function() {
    $("#document_out").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
  $(function() {
    $("#tanggal").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
</script>
<?= $this->endSection() ?>