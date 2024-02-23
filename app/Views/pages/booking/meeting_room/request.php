<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Request <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Ruangan</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Nama Ruangan :</b> <?= $room['tmr_nama'] ?></h6>
              <h6><b>Lantai :</b> <?= $room['tmr_lantai'] ?></h6>
              <h6><b>Seat :</b> <?= $room['tmr_seat'] ?></h6>
              <h6><b>Fasilitas :</b> <?= $room['tmr_fasilitas'] ?></h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<div class="row">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <h4 class="card-title">Form Request Ruangan Meeting</h4>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="<?= base_url('room/request/save/' . $room['tmr_id']) ?>" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Dari</label>
              <input class="form-control" name="start_date" type="datetime-local" id="start_date" min="<?= date('Y-m-d 00:00') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Sampai</label>
              <input class="form-control" name="end_date" type="datetime-local" id="end_date" min="<?= date('Y-m-d 00:00') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Divisi</label>
              <select class="form-select" name="divisi" required>
                <option value="">-Pilih-</option>
                <?php foreach ($divisi as $item) { ?>
                  <option value="<?= $item['pc_fieldcd'] ?>" <?= set_select('department', $item['pc_fieldcd']) ?>><?= $item['pc_descrip'] ?></option>
                <?php  } ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Posisi</label>
              <input class="form-control" type="text" name="posisi" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Keperluan</label>
              <input class="form-control" type="text" name="keperluan" required>
            </div>
            <div class="col-sm-12 mt-2 text-end">
              <button type="submit" class="btn btn-primary px-4 me-2">Simpan</button>
              <a href="<?= base_url('room/meeting') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">List Peminjaman Hari Ini</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>Dari</th>
                <th>Sampai</th>
                <th>Nama Peminjam</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($peminjams as $item) { ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tpr_start_date'])) ?></td>
                  <td><?= date('d/m/Y H:i', strtotime($item['tpr_end_date'])) ?></td>
                  <td><?= $item['tpr_nama']; ?></td>
                  <td><?= $item['tpr_progress'] == 0 ? 'Menunggu' : ($item['tpr_progress'] == 1 ? 'Dipakai' : 'Selesai') ?></td>
                </tr>

              <?php } ?>

            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  const list_booking = new simpleDatatables.DataTable("#list_booking", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
  })
</script>
<?= $this->endSection() ?>