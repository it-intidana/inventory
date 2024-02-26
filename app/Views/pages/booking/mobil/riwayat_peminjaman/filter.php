<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Cari Laporan <?= $title ?></h4>
      </div>
      <form action="<?= base_url('riwayatFind') ?>" method="POST">
        <?= csrf_field(); ?>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="start_date" class="col-sm-3 col-form-label text-end">Tanggal Awal</label>
                <div class="col-sm-9">
                  <input class="form-control datepicker" type="text" placeholder="yy/mm/dd" id="start_date" name="start_date">
                </div>
              </div>
              <div class="mb-3 row">
                <label for="end_date" class="col-sm-3 col-form-label text-end">Tanggal Akhir</label>
                <div class="col-sm-9">
                  <input class="form-control datepicker" type="text" placeholder="yy/mm/dd" id="end_date" name="end_date">
                </div>
              </div>
            </div>
            <div class="col-lg-6 mt-4">
              <div class="mb-3 row">
                <label for="status" class="col-sm-3 col-form-label text-end">Status</label>
                <div class="col-sm-9">
                  <select class="form-select" name="status" id="status">
                    <option selected disabled>Pilih</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                    <option value="Reject">Reject</option>
                    <option value="0">Semua</option>
                  </select>
                </div>
              </div>
              <div class="mb-3 row">
    <label for="mobil" class="col-sm-3 col-form-label text-end">Mobil</label>
    <div class="col-sm-9">
        <select class="form-select" name="mobil" id="mobil">
            <option value="">Pilih</option>
            <option value="0">Semua</option>
            <?php foreach ($mobils as $item) { ?>
                <option value="<?= $item['tm_id'] ?>"><?= $item['tm_merk'] . ' ' . $item['tm_model'] ?></option>
            <?php   } ?>
        </select>
    </div>
</div>

            </div>
          </div>
          <div class="col-sm-12 text-end my-3">
            <button class="btn btn-primary px-4" type="submit">Proses</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  $(function() {
    $(".datepicker").datepicker({
      dateFormat: "yy/mm/dd"
    });
  });
</script>