<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Form Pengajuan <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="<?php echo base_url('nasabah/save') ?>" class="mb-4" method="POST" enctype="multipart/form-data">
    <?= csrf_field(); ?>
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <?php if (session()->get('user_cabang') == "001") { ?>
                <div class="mb-3 row">
                  <label class="col-sm-2 col-form-label text-end">Cabang</label>
                  <div class="col-sm-10">
                    <select class="form-select" name="cabang" id="cabang">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($branch as $item) { ?>
                        <option value="<?= $item['pb_brncd'] ?>" <?= set_select('cabang', $item['pb_brncd']) ?>><?= $item['pb_brnnm'] ?></option>
                      <?php  } ?>
                    </select>
                  </div>
                </div>
              <?php  } else { ?>
                <input type="hidden" class="form-control" value="<?= session()->get('user_cabang') ?>" name="cabang">
              <?php }  ?>
              <div class="mb-3 row" id="ao">
                <label class="col-sm-2 col-form-label text-end">Nama AO</label>
                <div class="col-sm-10">
                  <select class="form-select" name="kode_nama_ao" id="kode_nama_ao">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($ao as $item) { ?>
                      <option value="<?= $item['ac_id'] ?>" <?= set_select('kode_nama_ao', $item['ac_id']) ?>><?= $item['ac_nama_ao'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Jenis Usaha</label>
                <div class="col-sm-10">
                  <select class="form-select" name="usaha">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($usaha as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('usaha', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">IA / IA+</label>
                <div class="col-sm-10">
                  <select class="form-select" name="plan" id="plan">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($plan as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('plan', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row" id="div_date_change">
                <label for="date_change" class="col-sm-2 col-form-label text-end">Tanggal Perubahan IA+</label>
                <div class="col-sm-10">
                  <input class="form-control datepicker" type="text" placeholder="dd/mm/yy" id="date_change" name="date_change">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Jenis Nasabah</label>
                <div class="col-sm-10">
                  <select class="form-select" name="jenis_nasabah" id="jenis_nasabah">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($jenis as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('jenis_nasabah', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Status</label>
                <div class="col-sm-10">
                  <select class="form-select" name="status">
                    <option selected disabled>-PILIH-</option>
                    <?php foreach ($status as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('status', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="tgl_pengajuan" class="col-sm-2 col-form-label text-end">Tanggal pengajuan</label>
                <div class="col-sm-10">
                  <input class="form-control datepicker" type="text" placeholder="dd/mm/yy" value="<?= set_value('tgl_pengajuan') ?>" id="tgl_pengajuan" name="tgl_pengajuan">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Keterangan</label>
                <div class="col-sm-10">
                  <textarea class="form-control" id="keterangan" name="keterangan" placeholder="Masukkan keterangan" rows="7"><?= set_value('keterangan') ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <div id="individu">
            <?= $this->include('pages/main/nasabah/perorangan/form_nasabah') ?>
            <?= $this->include('pages/main/nasabah/perorangan/form_penjamin_pasangan') ?>
            <?= $this->include('pages/main/nasabah/perorangan/form_slik_perorangan') ?>
          </div>
          <div id="perusahaan">
            <?= $this->include('pages/main/nasabah/perusahaan/form_perusahaan') ?>
            <?= $this->include('pages/main/nasabah/perusahaan/form_manajemen_perusahaan') ?>
            <?= $this->include('pages/main/nasabah/perusahaan/form_slik') ?>
          </div>
          <div class="col-sm-12 text-end my-3">
            <button type="submit" class="btn btn-primary px-4">Simpan</button>
          </div>
        </div>
      </div>
  </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="<?= base_url(''); ?>/assets/js/perusahaan.js"></script>
<script src="<?= base_url(''); ?>/assets/js/perorangan.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $(function() {

    $('#individu').hide();
    $('#perusahaan').hide();
    $('#div_date_change').hide();

    $('#jenis_nasabah').change(function() {
      if ($('#jenis_nasabah').val() == 'JN02') {
        $('#perusahaan').show();
        $('#individu').hide();
      } else {
        $('#perusahaan').hide();
        $('#individu').show();
      }
    });


    $('#plan').change(function() {
      if ($('#plan').val() == 'IA_P') {
        $('#div_date_change').show();
      } else {
        $('#div_date_change').hide();
      }
    });
  });
</script>
<script>
  easyNumberSeparator({
    selector: '.number-separator',
    separator: ',',
  })
</script>
<script>
  $(function() {
    $(".datepicker").datepicker({
      dateFormat: "dd/mm/yy"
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
<?= $this->endSection() ?>