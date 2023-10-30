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
      <div class="card-body">
        <div class="row">
          <div class="col-lg-6 mt-4">
            <?php if (session()->get('user_cabang') == "001") { ?>
              <div class="mb-3 row">
                <label class="col-sm-2 col-form-label text-end">Cabang</label>
                <div class="col-sm-10">
                  <select class="form-select" name="cabang" id="cabang" disabled>
                    <option><?= $nasabah['pb_brnnm'] ?></option>
                  </select>
                </div>
              </div>
            <?php  } else { ?>
              <input type="hidden" class="form-control" value="<?= session()->get('user_cabang') ?>" name="cabang">
            <?php }  ?>
            <div class="mb-3 row">
              <label class="col-sm-2 col-form-label text-end">Nama AO</label>
              <div class="col-sm-10">
                <select class="form-select" name="kode_nama_ao" id="kode_nama_ao" disabled>
                  <option>
                    <?= $nasabah['ac_nama_ao'] ?>
                  </option>
                </select>
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-2 col-form-label text-end">Jenis Usaha</label>
              <div class="col-sm-10">
                <select class="form-select" name="usaha" disabled>
                  <option>
                    <?= $nasabah['jns_usaha'] ?>
                  </option>
                </select>
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-2 col-form-label text-end">IA/IA+</label>
              <div class="col-sm-10">
                <select class="form-select" name="plan" id="plan" disabled>
                  <option value="<?= $nasabah['ti_plan'] ?>">
                    <?= $nasabah['ti_plan'] == "IA" ? 'IA' : 'IA +' ?>
                  </option>
                </select>
              </div>
            </div>
            <div class="mb-3 row" id="div_date_change">
              <label for="date_change" class="col-sm-2 col-form-label text-end">Tanggal Perubahan IA+</label>
              <div class="col-sm-10">
                <input class="form-control" readonly type="text" value="<?= $nasabah['ti_chg_iap'] != null ? date('d/m/Y', strtotime($nasabah['ti_chg_iap']))  : '' ?>" placeholder="dd/mm/yy" id="date_change" name="date_change">
              </div>
            </div>
          </div>
          <div class="col-lg-6 mt-4">
            <div class="mb-3 row">
              <label class="col-sm-2 col-form-label text-end">Status</label>
              <div class="col-sm-10">
                <select class="form-select" name="status" disabled>
                  <option>
                    <?= $nasabah['status_credit'] ?>
                  </option>
                </select>
              </div>
            </div>
            <div class="mb-3 row">
              <label for="tgl_pengajuan" class="col-sm-2 col-form-label text-end">Tanggal pengajuan</label>
              <div class="col-sm-10">
                <input class="form-control" readonly type="text" placeholder="dd/mm/yy" value="<?= date('d/m/Y', strtotime($nasabah['ti_tanggal_submit_dokumen'])) ?>" id="tgl_pengajuan" name="tgl_pengajuan">
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-2 col-form-label text-end">Keterangan</label>
              <div class="col-sm-10">
                <textarea class="form-control" id="keterangan" readonly name="keterangan" placeholder="Masukkan keterangan" rows="7"><?= $nasabah['ti_keterangan'] ?></textarea>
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
            <div class="mb-3 row">
              <label for="nomor_id" class="col-sm-2 col-form-label text-end">Nomor ID</label>
              <div class="col-sm-10">
                <input class="form-control" readonly type="text" value="<?= $nasabah['ti_nomor_id'] ?>" placeholder="Masukkan Nomor ID" id="nomor_id" name="nomor_id" maxlength="20">
              </div>
            </div>
            <div class="mb-3 row">
              <label for="nama_calon_debitur" class="col-sm-2 col-form-label text-end">Nama Calon Debitur</label>
              <div class="col-sm-10">
                <input class="form-control" readonly type="text" value="<?= $nasabah['ti_nama_calon_debitur'] ?>" placeholder="Masukkan Nama Calon Debitur" id="nama_calon_debitur" name="nama_calon_debitur">
              </div>
            </div>
            <div class="mb-3 row">
              <label class="col-sm-2 col-form-label text-end">Jenis Nasabah</label>
              <div class="col-sm-10">
                <select class="form-select" id="jenis_nasabah" name="jenis_nasabah" disabled>
                  <option value="<?= $nasabah['ti_jenis_nasabah'] ?>"><?= $nasabah['jenis_nasabah'] ?></option>
                </select>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="mb-3 row">
              <label class="col-sm-2 col-form-label text-end">Kota Domisili</label>
              <div class="col-sm-10">
                <select class="form-select" name="domisili" disabled>
                  <option><?= $nasabah['domisili'] ?></option>
                </select>
              </div>
            </div>
            <div class="mb-3 row" id="div_birth">
              <label for="nama_calon_debitur" class="col-sm-2 col-form-label text-end">Tanggal Lahir</label>
              <div class="col-sm-10">
                <input class="form-control" readonly type="text" value="<?= date('d/m/Y', strtotime($nasabah['ti_date_of_birth']))  ?>" placeholder="dd/mm/yy" id="birth" name="birth">
              </div>
            </div>
            <div class="mb-3 row" id="div_gender">
              <label class="col-sm-2 col-form-label text-end">Jenis Kelamin</label>
              <div class="col-sm-10">
                <select class="form-select" name="gender">
                  <option><?= $nasabah['gender'] ?></option>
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
      </div>
    </div>
    </form>
  </div>


</div>
</div>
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