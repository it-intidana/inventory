<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?= base_url('pengembalian-mobil/save/') ?>" class="mb-4" method="POST">
    <?= csrf_field() ?>
    <div class="col-md-12">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col">
              <h4 class="card-title">Form Request Nomor Surat</h4>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-label">Tujuan</label>
              <select class="form-select" name="tujuan" required>
                <option value="">-Pilih-</option>
                <option value="1">Surat Internal</option>
                <option value="2">Surat Eksternal</option>
              </select>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Nama</label>
              <input class="form-control" type="text" name="nama">
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-label">Divisi</label>
              <select class="form-select" name="divisi" required>
                <option value="">-Pilih-</option>
                <?php foreach ($divisi as $item) { ?>
                  <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('department', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                <?php  } ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Perihal</label>
              <input class="form-control" type="text" name="perihal">
            </div>
            <div class="col-sm-12 mb-3 mt-5  text-end">
              <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
              <a href="<?= base_url('surat') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<?= $this->endSection() ?>