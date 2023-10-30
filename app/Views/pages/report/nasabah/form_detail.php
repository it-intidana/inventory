<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title"><?= $title ?></h4>
    </div>
  </div>
</div>

<!-- Start Form -->
<?php $divisi = [
  "", "Start", "MAK", "SPPK",
  "PK", "PK Menunggu Cair", "PK Cair"
];

?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Detail <?= $title ?> - FLow proses:
          <?php if ($progress['tp_progress_id'] == '1A') { ?>
            Start
          <?php } else if ($progress['tp_progress_id'] == '1B') { ?>
            Dokumen Lengkap
          <?php  } else { ?>
            <?= $divisi[$progress['tp_progress_id']] ?>
            <?php if ($progress['tp_progress_id'] == '3') { ?>
              <?php if ($progress['tp_businesscd'] == 'S') { ?>
                SME
              <?php } else { ?>
                KCU
              <?php } ?>
            <?php } ?>
          <?php } ?>
        </h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6 mt-4">
            <div class="mb-3 row">
              <label for="plafond" class="col-sm-3 col-form-label text-end">Rekomendasi Plafond</label>
              <div class="col-sm-9">
                <input class="form-control number-separator" type="text" readonly value="<?= $progress['tp_plafond'] ?>" placeholder="Masukkan Rekomendasi Plafond" id="plafond" name="plafond">
              </div>
            </div>
            <?php if ($progress['tp_document_in'] != null) { ?>
              <div class="mb-3 row">
                <label for="document_in" class="col-sm-3 col-form-label text-end">Document In</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" readonly value="<?= date("d/m/Y", strtotime($progress['tp_document_in'])) ?>" id="document_in" name="document_in">
                </div>
              </div>
            <?php } ?>
            <?php if ($progress['tp_date'] != null) { ?>
              <div class="mb-3 row">
                <label for="document_out" class="col-sm-3 col-form-label text-end">Tanggal
                  <?php if ($progress['tp_progress_id'] == '1A') { ?>
                    Start
                  <?php } else if ($progress['tp_progress_id'] == '1B') { ?>
                    Dokumen Lengkap
                  <?php  } else { ?>
                    <?= $divisi[$progress['tp_progress_id']] ?>
                    <?php if ($progress['tp_progress_id'] == '3') { ?>
                      <?php if ($progress['tp_businesscd'] == 'S') { ?>
                        SME
                      <?php } else { ?>
                        KCU
                      <?php } ?>
                    <?php } ?>
                  <?php } ?>
                </label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" readonly value="<?= date("d/m/Y", strtotime($progress['tp_date'])) ?>" id="tanggal" name="tanggal">
                </div>
              </div>
            <?php } else { ?>
              <div class="mb-3 row">
                <label for="submit_dokumen" class="col-sm-3 col-form-label text-end">Tanggal Pengajuan Nasabah</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" readonly value="<?= date("d/m/Y", strtotime($progress['ti_tanggal_submit_dokumen'])) ?>" id="submit_dokumen" name="submit_dokumen">
                </div>
              </div>
            <?php } ?>

            <div class="mb-3 row">
              <label for="keterangan" class="col-sm-3 col-form-label text-end">Keterangan</label>
              <div class="col-sm-9">
                <textarea class="form-control" id="keterangan" readonly name="keterangan" rows="3"><?= $progress['tp_keterangan'] ?></textarea>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mt-4">
            <?php if ($progress['tp_attachment_1'] != '' || $progress['tp_attachment_1'] != null) { ?>
              <div class="mb-3 row">
                <label for="lampiran_1" class="col-sm-3 col-form-label text-end">Lampiran 1</label>
                <div class="col-sm-9">
                  <div class="input-group mt-1">
                    <input type="text" class="form-control" value="<?= $progress['tp_attachment_1']; ?>" disabled>
                    <a class="btn btn-primary" href="<?= base_url($route . '/download/tp_attachment_1/' . $progress['tp_id']) ?>"><i class="ti ti-cloud-download"></i></a>
                  </div>
                </div>
              </div>
            <?php  } ?>
            <?php if ($progress['tp_attachment_2'] != '' || $progress['tp_attachment_2'] != null) { ?>
              <div class="mb-3 row">
                <label for="lampiran_2" class="col-sm-3 col-form-label text-end">Lampiran 2</label>
                <div class="col-sm-9">
                  <div class="input-group mt-1">
                    <input type="text" class="form-control" value="<?= $progress['tp_attachment_2']; ?>" disabled>
                    <a class="btn btn-primary" href="<?= base_url($route . '/download/tp_attachment_2/' . $progress['tp_id']) ?>"><i class="ti ti-cloud-download"></i></a>
                  </div>
                </div>
              </div>
            <?php  } ?>
            <?php if ($progress['tp_attachment_3'] != '' || $progress['tp_attachment_3'] != null) { ?>
              <div class="mb-3 row">
                <label for="lampiran_3" class="col-sm-3 col-form-label text-end">Lampiran 3</label>
                <div class="col-sm-9">
                  <div class="input-group mt-1">
                    <input type="text" class="form-control" value="<?= $progress['tp_attachment_3']; ?>" disabled>
                    <a class="btn btn-primary" href="<?= base_url($route . '/download/tp_attachment_3/' . $progress['tp_id']) ?>"><i class="ti ti-cloud-download"></i></a>
                  </div>
                </div>
              </div>
            <?php  } ?>
          </div>
          <div class="col-sm-12 text-end my-3">
            <a href="<?= base_url($route . '/detail/' . $progress['ti_id']) ?>" class="btn btn-primary px-4">Kembali</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Form -->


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
</script>
<?= $this->endSection() ?>