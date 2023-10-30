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
  <form action="<?= base_url('laporan-nasabah/report') ?>" class="mb-4" method="POST ">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Cabang</label>
                <div class="col-sm-9">
                  <?php if (session()->get('user_cabang') == "001") { ?>
                    <select class="form-select" name="cabang" id="cabang">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($branch as $item) { ?>
                        <option value="<?= $item['pb_brncd'] ?>"><?= $item['pb_brnnm'] ?></option>
                      <?php } ?>
                    </select>
                  <?php } else { ?>
                    <select class="form-select" name="cabang" id="cabang" disabled>
                      <option value="<?= $branch['pb_brncd']; ?>"><?= $branch['pb_brnnm'] ?></option>
                    </select>
                  <?php  } ?>
                </div>
              </div>
              <div class="mb-3 row">
                <label class="col-sm-3 col-form-label text-end">Account Officer</label>
                <div class="col-sm-9">
                    <select class="form-select" name="ao" id="kode_nama_ao">
                      <option selected disabled>-PILIH-</option>
                      <?php foreach ($ao as $itemao) { ?>
                        <option value="<?= $itemao['ac_id'] ?>"><?= $itemao['ac_nama_ao'] ?></option>
                      <?php } ?>
                    </select>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="nomor_id" class="col-sm-3 col-form-label text-end">Nomor ID</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" id="nomor_id" name="nomor_id" placeholder="Masukkan Nomor ID">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="nama" class="col-sm-3 col-form-label text-end">Nama Nasabah</label>
                <div class="col-sm-9">
                  <input class="form-control" type="text" placeholder="Masukkan Nama Lengkap" id="nama" name="nama">
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 text-end">
            <button type="submit" class="btn btn-primary px-4">Cari</button>
          </div>
        </div>
      </div>
  </form>
</div>

<?= $this->endSection() ?>
<?= $this->section('script') ?>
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
          html += '<option selected disabled>' + '-PILIH-' + '</option>';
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