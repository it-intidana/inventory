<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<div class="row justify-content-center">
  <div class="col-sm-9">
    <div class="card p-2">
      <div class="card-body mx-auto ">
        <h6 class="fw-semibold ">PIC - Teknikal 1: <span class="text-muted font-weight-normal">Ridha Aulia - 081263 700172</span></h6>
        <h6 class="fw-semibold">PIC - Teknikal 2 (Optional): <span class="text-muted font-weight-normal">Dede Yohanes Wangsa - 08998 126268</span></h6>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-lg-9 mx-auto">
    <div class="card">
      <div class="card-body">
        <div id="calendar"></div>
        <div style="clear:both"></div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url('') ?>/assets/plugins/fullcalendar/main.min.js"></script>
<script src="<?= base_url('') ?>/assets/pages/calendar.init.js"></script>
<?= $this->endSection() ?>