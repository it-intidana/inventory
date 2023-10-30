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
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Form <?= $title ?></h4>
      </div>
      <form action="<?= base_url('laporan-score/find') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-10 mt-4">
              <?php if (session()->get('user_cabang') == "001") { ?>
                <div class="mb-3 row">
                  <label for="cabang" class="col-sm-3 col-form-label text-end">Cabang</label>
                  <div class="col-sm-9">
                    <select class="form-select" name="cabang" id="cabang">
                      <option selected disabled>-PILIH-</option>
                      <option value="00">ALL</option>
                      <?php foreach ($branch as $item) : ?>
                        <option value="<?= $item['pb_brncd'] ?>" <?= $item['pb_brncd'] == session()->get('user_cabang')  ? 'selected' : '' ?> <?= set_select('cabang', $item['pb_brncd']) ?>><?= $item['pb_brnnm'] ?> </option>
                      <?php endforeach ?>
                    </select>
                  </div>
                </div>
              <?php } ?>
              <div class="mb-3 row">
                <label for="bulan" class="col-sm-3 col-form-label text-end">Bulan / Tahun</label>
                <div class="col-sm-9">
                  <div class="row">
                    <div class="col-sm-6 mb-3">
                      <select class="form-select" name="bulan" id="bulan">
                        <option selected disabled>-PILIH-</option>
                        <?php for ($m = 1; $m <= 12; $m++) {
                          $month_name = date('F', mktime(0, 0, 0, $m, 1, date('Y')));
                          $month = date('m', mktime(0, 0, 0, $m, 1, date('Y')));
                        ?>
                          <option value="<?= $month ?>" <?= $month == date('m') ? 'selected' : '' ?> <?= set_select('bulan', '<?= $month ?>') ?>><?= $month_name ?></option>
                        <?php  } ?>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <input class="form-control" type="text" placeholder="Masukkan tahun" value="<?= date('Y') ?>" id="tahun" name="tahun">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 text-end my-3">
            <button class="btn btn-primary px-4" type="submit">Proses</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Start pitstop -->
<?= $this->include('pages/report/laporan_scoreboard/pitstop') ?>
<!-- End pitstop -->
<?= $this->include('pages/report/laporan_scoreboard/ia') ?>
<?= $this->include('pages/report/laporan_scoreboard/ia_p') ?>
<?= $this->endSection(); ?>
<?= $this->section('script'); ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script>
  easyNumberSeparator({
    selector: '.number-separator',
    separator: ',',
  })
</script>
<script>
  const ia = new simpleDatatables.DataTable("#target_ia", {
    searchable: true,
    fixedWidth: true,
    paging: false,
    sortable: false
  })

  const ia_p = new simpleDatatables.DataTable("#target_ia_p", {
    searchable: true,
    fixedWidth: true,
    paging: false,
    sortable: false
  })
  const ao_ia = new simpleDatatables.DataTable("#ao_ia", {
    searchable: true,
    fixedWidth: true,
    paging: false,
    sortable: false
  })
  const ao_ia_p = new simpleDatatables.DataTable("#ao_ia_p", {
    searchable: true,
    fixedWidth: true,
    paging: false,
    sortable: false
  })
</script>
<<?= $this->endSection(); ?>