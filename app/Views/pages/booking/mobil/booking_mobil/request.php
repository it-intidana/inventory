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
    <form action="<?= base_url('booking-mobil/save/' . $mobil['tm_id']) ?>" class="mb-4" method="POST">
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
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Nomor Polisi</label>
                    <input class="form-control" value="<?= $mobil['tm_nomor_polisi'] ?>" readonly>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Mobil</label>
                    <input class="form-control" value="<?= $mobil['tm_merk'] . ' ' . $mobil['tm_model'] ?>" readonly>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Dari</label>
                    <input class="form-control" name="start_date" type="datetime-local" id="start_date" value="<?= $start_date ?>" readonly>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Sampai</label>
                    <input class="form-control" name="end_date" type="datetime-local" id="end_date" value="<?= $end_date ?>" readonly>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Nama Peminjam</label>
                    <input class="form-control" name="nama_peminjam" t ype="text">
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
                  <div class="col-md-4 mb-3">
                    <label class="form-label">Jabatan</label>
                    <input type="text" class="form-control" name="posisi" required>
                  </div>
                  <div class="col-md-8 mb-4">
                    <label class="form-label">Keperluan</label>
                    <textarea type="text" class="form-control" name="keperluan" required rows="1"> </textarea>
                  </div>
                </div>
                <div class="col-sm-12 text-end">
                  <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
                  <a href="<?= base_url('booking-mobil/find-form') ?>" class="btn btn-secondary px-4">Kembali</a>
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