<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Edit Data <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <form action="/nasabah/update/<?= $nasabah['ti_id'] ?>" class="mb-4" method="POST">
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
                    <select class="form-select readonly-select" name="cabang" id="cabang">
                      <option selected>-PILIH-</option>
                      <?php foreach ($branch as $item) { ?>
                        <option value="<?= $item['pb_brncd'] ?>" <?php if ($nasabah['ti_kode_cabang'] == $item['pb_brncd']) { ?> selected <?php } ?>><?= $item['pb_brnnm'] ?></option>
                      <?php  } ?>
                    </select>
                  </div>
                </div>
              <?php  } else { ?>
                <input type="hidden" class="form-control" value="<?= session()->get('user_cabang') ?>" name="cabang">
              <?php }  ?>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Nama AO</label>
                <div class="col-sm-10">
                  <select class="form-select readonly-select" name="kode_nama_ao" id="kode_nama_ao">
                    <?php foreach ($ao as $item) { ?>
                      <option value="<?= $item['ac_id'] ?>" <?php if ($nasabah['ti_kode_nama_ao'] == $item['ac_id']) { ?> selected <?php } ?>>
                        <?= $item['ac_nama_ao'] ?>
                      </option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Jenis Usaha</label>
                <div class="col-sm-10">
                  <select class="form-select readonly-select" name="usaha">
                    <?php foreach ($usaha as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?php if ($nasabah['ti_jns_usaha'] == $item['pc_fieldcd']) { ?> selected <?php } ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">IA/IA+</label>
                <div class="col-sm-10">
                  <select class="form-select" name="plan" id="plan">
                    <?php foreach ($plan as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?php if ($nasabah['ti_plan'] == $item['pc_fieldcd']) { ?> selected <?php } ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row" id="div_date_change">
                <label for="date_change" class="col-sm-2 col-form-label text-end">Tanggal Perubahan IA+</label>
                <div class="col-sm-10">
                  <input class="form-control" type="text" value="<?= $nasabah['ti_chg_iap'] != null ? date('d/m/Y', strtotime($nasabah['ti_chg_iap']))  : '' ?>" placeholder="dd/mm/yy" id="date_change" name="date_change">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Status</label>
                <div class="col-sm-10">
                  <select class="form-select readonly-select" name="status">
                    <?php foreach ($status as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?php if ($nasabah['ti_status_credit'] == $item['pc_fieldcd']) { ?> selected <?php } ?>>
                        <?= $item['pc_descrip'] ?>
                      </option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="tgl_pengajuan" class="col-sm-2 col-form-label text-end">Tanggal pengajuan</label>
                <div class="col-sm-10">
                  <input readonly class="form-control " type="text" placeholder="dd/mm/yy" value="<?= date('d/m/Y', strtotime($nasabah['ti_tanggal_submit_dokumen'])) ?>" id="tgl_pengajuan" name="tgl_pengajuan">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Keterangan</label>
                <div class="col-sm-10">
                  <textarea class="form-control" id="keterangan" name="keterangan" placeholder="Masukkan keterangan" rows="7"><?= $nasabah['ti_keterangan'] ?></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="card-footer text-dark mb-3">
            <h4 class="card-title">Data Nasabah</h4>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <input type="hidden" value="<?= $nasabah['ti_progress_id'] ?>" id="progress">
              <div class="mb-3 row">
                <label for="nomor_id" class="col-sm-2 col-form-label text-end">Nomor ID</label>
                <div class="col-sm-10">
                  <input readonly class="form-control" type="text" value="<?= $nasabah['ti_nomor_id'] ?>" placeholder="Masukkan Nomor ID" id="nomor_id" name="nomor_id" maxlength="20">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="nama_calon_debitur" class="col-sm-2 col-form-label text-end">Nama Calon Debitur</label>
                <div class="col-sm-10">
                  <input readonly class="form-control" type="text" value="<?= $nasabah['ti_nama_calon_debitur'] ?>" placeholder="Masukkan Nama Calon Debitur" id="nama_calon_debitur" name="nama_calon_debitur">
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Jenis Nasabah</label>
                <div class="col-sm-10">
                  <select class="form-select readonly-select" id="jenis_nasabah" name="jenis_nasabah">
                    <?php foreach ($jenis as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?php if ($nasabah['ti_jenis_nasabah'] == $item['pc_fieldcd']) { ?> selected <?php } ?>><?= $item['pc_descrip'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Kota Domisili</label>
                <div class="col-sm-10">
                  <select class="form-select readonly-select" name="domisili">
                    <?php foreach ($kota as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?php if ($nasabah['ti_domisili'] == $item['pc_fieldcd']) { ?> selected <?php } ?>><?= $item['pc_descrip'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row" id="div_birth">
                <label for="nama_calon_debitur" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
                <div class="col-sm-10">
                  <input readonly class="form-control" type="text" value="<?= $nasabah['ti_date_of_birth'] == null ? '' : date('d/m/Y', strtotime($nasabah['ti_date_of_birth']))  ?>" placeholder="dd/mm/yy" id="birth" name="birth">
                </div>
              </div>
              <div class="mb-3 row" id="div_gender">
                <label class="col-sm-2 col-form-label text-end">Jenis Kelamin</label>
                <div class="col-sm-10">
                  <select class="form-select readonly-select" name="gender">
                    <?php foreach ($gender as $item) { ?>
                      <option value="<?= $item['pc_fieldcd'] ?>" <?php if ($nasabah['ti_gender'] == $item['pc_fieldcd']) { ?> selected <?php } ?>><?= $item['pc_descrip'] ?></option>
                    <?php  } ?>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
                <label for="plafond" class="col-sm-2 col-form-label text-end">Plafond</label>
                <div class="col-sm-10">
                  <input readonly class="form-control number-separator" type="text" value="<?= $nasabah['ti_plafond'] ?>" placeholder="Masukkan Plafond" id="plafond" name="plafond">
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 text-end my-3">
            <button type="submit" class="btn btn-primary px-4" name="action" value="save">Simpan</button>
            <button type="submit" class="btn btn-danger px-4" name="_method" value="DELETE" id="delete-btn">Delete</button>
            <button type="submit" class="btn btn-warning px-4" name="action" value="reject" id="reject-btn">Tolak</button>
          </div>
        </div>
      </div>
  </form>
</div>
<style>
  .readonly-select {
    background-color: #f1f5fa;
    pointer-events: none;
  }
</style>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="<?= base_url(''); ?>/assets/js/easy-number-separator.js"></script>
<script>
  $(function() {
    if ($('#jenis_nasabah').val() == 'JN02') {
      $('#div_birth').hide();
      $('#div_gender').hide();
    }
    $('#jenis_nasabah').change(function() {
      if ($('#jenis_nasabah').val() == 'JN01') {
        $('#div_birth').show();
        $('#div_gender').show();
      } else {
        $('#div_birth').hide();
        $('#div_gender').hide();
      }
    });

    // if ($('#progress').val() == '1') { 
    //   $('#plan option[value="IA_P"]').attr('disabled', 'disabled');
    // }

    if ($('#plan').val() == 'IA') {
      $('#div_date_change').hide();
    }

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
    $("#birth").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
  $(function() {
    $("#date_change").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
  $(function() {
    $("#tgl_pengajuan").datepicker({
      "dateFormat": "dd/mm/yy"
    });

  });
</script>
<script>
  $('#delete-btn').click(function(event) {
    event.preventDefault();

    var form = $(this).closest('form');
    var url = form.attr('action');

    Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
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