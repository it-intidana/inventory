<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>

<!-- Filter start  -->
<?= $this->include('layout/listErrors') ?>
<?= $this->include('pages/report/pipeline/filter') ?>
<!-- Filter end -->
<!-- PK cair start -->
<?= $this->include('pages/report/pipeline/pk_cair') ?>
<!-- PK cair end -->
<!-- Sudah PK meunggu cair start -->
<?= $this->include('pages/report/pipeline/pk_menunggu_cair') ?>
<!-- Sudah PK meunggu cair end -->
<!-- PK hari ini start -->
<?= $this->include('pages/report/pipeline/pk') ?>
<!-- PK hari ini end -->
<!-- SPPK KCU start -->
<?= $this->include('pages/report/pipeline/kcu') ?>
<!-- SPPK KCU end -->
<!-- SPPK SME start -->
<?= $this->include('pages/report/pipeline/sme') ?>
<!-- SPPK SME end -->
<!-- MAK start -->
<?= $this->include('pages/report/pipeline/mak') ?>
<!-- MAK end -->
<!-- Dokumen lengkap start -->
<?= $this->include('pages/report/pipeline/dokumen_lengkap') ?>
<!-- Dokumen lengkap end -->
<!-- IA + Start -->
<?= $this->include('pages/report/pipeline/ia_p') ?>
<!-- IA + End -->
<!-- Slik  Start -->
<?= $this->include('pages/report/pipeline/slik') ?>
<!-- SLik  End -->
<!-- IA  Start -->
<?= $this->include('pages/report/pipeline/ia') ?>
<!-- IA  End -->

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $(function() {
    $("#start_date").datepicker({
      "dateFormat": "dd/mm/yy"
    });
  });
  $(function() {
    $("#end_date").datepicker({
      "dateFormat": "dd/mm/yy"
    });
  });
</script>
<script>
    const pkCair = new simpleDatatables.DataTable("#pkCair", {
    searchable: true,
    fixedHeight: false,
  })
  const sudahPK = new simpleDatatables.DataTable("#sudahPK", {
    searchable: true,
    fixedHeight: false,
  })
  const pkHari = new simpleDatatables.DataTable("#pkHari", {
    searchable: true,
    fixedHeight: false,
  })
  const kcu = new simpleDatatables.DataTable("#kcu", {
    searchable: true,
    fixedHeight: false,
  })
  const sme = new simpleDatatables.DataTable("#sme", {
    searchable: true,
    fixedHeight: false,
  })
  const mak = new simpleDatatables.DataTable("#mak", {
    searchable: true,
    fixedHeight: false,
  })

  const doc_lengkap = new simpleDatatables.DataTable("#doc_lengkap", {
    searchable: true,
    fixedHeight: false,
  })
  const ia_p = new simpleDatatables.DataTable("#ia_p", {
    searchable: true,
    fixedHeight: false,
  })

  const slik = new simpleDatatables.DataTable("#slik", {
    searchable: true,
    fixedHeight: false,
  })

  const ia = new simpleDatatables.DataTable("#ia", {
    searchable: true,
    fixedHeight: false,
  })
</script>
<?= $this->endSection() ?>