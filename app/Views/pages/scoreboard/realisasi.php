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
      <form action="<?= base_url('realisasi-score/save') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="cabang" class="col-sm-3 col-form-label text-end">Cabang</label>
                <div class="col-sm-9">
                  <select class="form-select" name="cabang" id="cabang">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($branch as $item) { ?>
                      <option value="<?= $item['pb_brncd'] ?>" <?= set_select('cabang', $item['pb_brncd']) ?>><?= $item['pb_brnnm'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="kode_nama_ao" class="col-sm-3 col-form-label text-end">Nama AO</label>
                <div class="col-sm-9">
                  <select class="form-select" name="kode_nama_ao" id="kode_nama_ao">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($ao as $item) { ?>
                      <option value="<?= $item['ac_id'] ?>" <?= set_select('kode_nama_ao', $item['ac_id']) ?>><?= $item['ac_nama_ao'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="date" class="col-sm-3 col-form-label text-end">Tanggal</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="date" name="date" value="<?= set_value('date') ?>" placeholder="dd/mm/yy">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="ia" class="col-sm-3 col-form-label text-end">IA</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="ia" name="ia" value="<?= set_value('ia') ?>" placeholder="Masukkan IA">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="ia_p" class="col-sm-3 col-form-label text-end">IA+</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="ia_p" name="ia_p" value="<?= set_value('ia_p') ?>" placeholder="Masukkan IA+">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="booking" class="col-sm-3 col-form-label text-end">Booking</label>
                <div class="col-sm-9">
                  <input class="form-control number-separator" type="text" id="booking" name="booking" value="<?= set_value('booking') ?>" placeholder="Masukkan booking">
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
<?= $this->endSection() ?>
<?= $this->section('script'); ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script>
  easyNumberSeparator({
    selector: '.number-separator',
    separator: ',',
  })
</script>
<script>
  $(function() {
    $("#date").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
</script>
<script>
  $(document).ready(function() {
    $("#cabang").change(function() {
      var cabang = $("#cabang").val();

      $.ajax({
        type: "POST",
        dataType: "JSON",
        url: "<?= base_url('') ?>/nasabah/getAo",
        data: {
          cabang: cabang
        },
        success: function(data) {

          var html = "";
          var i;
          for (i = 0; i < data.length; i++) {
            html += '<option value="' + data[i].ac_id + '">' + data[i].ac_nama_ao + '</option>';

          }
          $("#kode_nama_ao").html(html)
        }
      })
    })
  });
</script>
<?= $this->endSection(); ?>