<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row">
  <div class="page-title-box">
   Download: <a href="<?= base_url('laporan-cab/download/'.$item['rc_id']) ?>"><?= $item['rc_attachment'] ?> <i class="ti ti-cloud-download"></i></a>
  </div>
</div>
<div class="row">
  <div class="col-sm-12">
    <div class="card">
      <div class="ratio ratio-16x9">
        <iframe allowfullscreen id="view" src="<?= base_url('rc_doc/' . $item['rc_attachment']) ?>"></iframe>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script src="<?= base_url(''); ?>/assets/pages/datatable.init.js"></script>
<?= $this->endSection() ?>