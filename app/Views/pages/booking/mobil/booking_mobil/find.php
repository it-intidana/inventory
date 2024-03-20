<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title"><?= $title ?></h4>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="col-md-12">
  <div class="row">
    <form action="<?= base_url('booking-mobil/find-available') ?>" class="mb-4" method="POST">
      <?= csrf_field() ?>
      <div class="col-md-12">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <div class="row align-items-center">
                  <div class="col">
                    <h4 class="card-title">Form <?= $title ?></h4>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Dari</label>
                    <input class="form-control" name="start_date" type="datetime-local" id="start_date" min="<?= date('Y-m-d 00:00') ?>" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Sampai</label>
                    <input class="form-control" name="end_date" type="datetime-local" id="end_date" min="<?= date('Y-m-d 00:00') ?>" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Ganjil / Genap</label>
                    <select class="form-select" name="ganjil_genap" required>
                      <option value="">-Pilih-</option>
                      <option value="0">All</option>
                      <option value="1">Ganjil</option>
                      <option value="2">Genap</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-12 text-end">
                  <button type="submit" class="btn btn-primary px-4 me-2">Cari</button>
                  <a href="javascript:window.history.go(-1);" class="btn btn-secondary px-4">Kembali</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
  <?= $this->endSection() ?>
  <?= $this->section('script') ?>
  <script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
  <script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
  <script>
    const history_peminjaman = new simpleDatatables.DataTable("#history_peminjaman", {
      searchable: true,
      fixedWidth: true,
      sortable: false
    })
  </script>
  <?= $this->endSection() ?>