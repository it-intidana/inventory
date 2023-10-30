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
<!-- Start pitstop  -->
<?= $this->include('pages/report/laporan_scoreboard/pitstop') ?>
<!-- End pitstop  -->
<?= $this->include('pages/report/laporan_scoreboard/ia') ?>
<?= $this->include('pages/report/laporan_scoreboard/ia_p') ?>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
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
    $("#tanggal").datepicker({
      "dateFormat": "dd/mm/yy"
    });
  });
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
<?= $this->endSection() ?>