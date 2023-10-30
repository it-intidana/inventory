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
      <form action="<?= base_url('master-score/save') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="cabang" class="col-sm-3 col-form-label text-end">Cabang</label>
                <div class="col-sm-9">
                  <select class="form-select" name="cabang" id="cabang">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($branch as $item) : ?>
                      <option value="<?= $item['pb_brncd'] ?>" <?= set_select('cabang', $item['pb_brncd']) ?>><?= $item['pb_brnnm'] ?> </option>
                    <?php endforeach ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="bulan" class="col-sm-3 col-form-label text-end">Bulan / Tahun</label>
                <div class="col-sm-9">
                  <div class="row">
                    <div class="col-sm-6">
                      <select class="form-select" name="bulan" id="bulan">
                        <option selected disabled>-PILIH-</option>
                        <option value="01" <?= set_select('bulan', '01') ?>>January</option>
                        <option value="02" <?= set_select('bulan', '02') ?>>February</option>
                        <option value="03" <?= set_select('bulan', '03') ?>>March</option>
                        <option value="04" <?= set_select('bulan', '04') ?>>April</option>
                        <option value="05" <?= set_select('bulan', '05') ?>>May</option>
                        <option value="06" <?= set_select('bulan', '06') ?>>June</option>
                        <option value="07" <?= set_select('bulan', '07') ?>>July</option>
                        <option value="08" <?= set_select('bulan', '08') ?>>August</option>
                        <option value="09" <?= set_select('bulan', '09') ?>>September</option>
                        <option value="10" <?= set_select('bulan', '10') ?>>October</option>
                        <option value="11" <?= set_select('bulan', '11') ?>>November</option>
                        <option value="12" <?= set_select('bulan', '12') ?>>December</option>
                      </select>
                    </div>
                    <div class="col-sm-6">
                      <input class="form-control" type="text" placeholder="Masukkan tahun" value="<?= set_value('tahun') ?>" id="tahun" name="tahun">
                    </div>
                  </div>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="ia" class="col-sm-3 col-form-label text-end">IA</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="ia" name="ia" value="<?= set_value('ia') ?>" placeholder="Masukkan IA" required>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="ia_p" class="col-sm-3 col-form-label text-end">IA+</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="ia_p" name="ia_p" value="<?= set_value('ia_p') ?>" placeholder="Masukkan  IA+">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="booking" class="col-sm-3 col-form-label text-end">Booking</label>
                <div class="col-sm-9">
                  <input class="form-control number-separator" type="text" id="booking" name="booking" value="<?= set_value('booking') ?>" placeholder="Masukkan booking" required>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 text-end my-3">
            <button class="btn btn-primary px-4" type="submit">Simpan</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection(); ?>
<?= $this->section('script'); ?>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script>
  easyNumberSeparator({
    selector: '.number-separator',
    separator: ',',
  })
</script>

<<?= $this->endSection(); ?>