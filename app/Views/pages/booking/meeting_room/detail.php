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
        <form action="<?= base_url('room/update-request/'.$peminjam['tpr_id']) ?>" id="form" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Dari</label>
              <input class="form-control" value="<?= $peminjam['tpr_start_date'] ?>" name="start_date" type="datetime-local" id="start_date" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Sampai</label>
              <input class="form-control" name="end_date" type="datetime-local" value="<?= $peminjam['tpr_end_date'] ?>" id="end_date" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nama Peminjam</label>
              <input class="form-control" type="text" name="nama_peminjam" value="<?= $peminjam['tpr_nama'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Divisi</label>
              <select class="form-select" name="divisi" required>
                <option value="">-Pilih-</option>
                <?php foreach ($divisi as $item) { ?>
                  <option value="<?= $item['pc_fieldcd'] ?>" <?= $peminjam['tpr_divisi'] == $item['pc_fieldcd'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                <?php  } ?>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Jabatan</label>
              <input class="form-control" type="text" name="posisi" value="<?= $peminjam['tpr_posisi'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Keperluan</label>
              <input class="form-control" type="text" name="keperluan" value="<?= $peminjam['tpr_keperluan'] ?>" required>
            </div>
            <div class="col-sm-12 mt-2 text-end">
              <div class="col-sm-12 text-end">
                <?php if ($peminjam['tpr_progress'] == 0 && $peminjam['tpr_is_active'] == 1) { ?>
                  <button type="submit" name="action" value="A" class="btn btn-primary px-4 me-2">Perbarui</button>
                <?php } ?>
                <?php if ($peminjam['tpr_status'] == "Menunggu") { ?>
                <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2" id="cancel-btn">Batalkan</button>
                <?php } ?>
                <?php if ($peminjam['tpr_progress'] == 1) { ?>
                <button type="submit" name="action" value="C" class="btn btn-success px-4 me-2">Selesai</button>
                <?php } ?>
                <a href="<?= base_url('room/list') ?>" class="btn btn-secondary px-4">Kembali</a>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">History User</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="list_booking">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User</th>
                <th>Keterangan</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($histories as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlpr_useride'] ?></td>
                  <td><?= $item['tlpr_keterangan'] ?></td>
                  <td><?= date('d/m/Y H:i:s', strtotime($item['tlpr_created_at'])) ?></td>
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
<script>
  var form = document.getElementById('form');
  var progress_peminjam = <?= json_encode($peminjam['tpr_progress']) ?>;
  var is_active = <?= json_encode($peminjam['tpr_is_active']) ?>;
  if (progress_peminjam != 0 || is_active != 1) {
    var inputs = form.getElementsByTagName('input');
    for (var i = 0; i < inputs.length; i++) {
      inputs[i].readOnly = true; // Use readOnly property directly
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].readOnly = true;
    }

    var seleted = form.getElementsByTagName('select');
    for (var i = 0; i < seleted.length; i++) {
      seleted[i].disabled = true;
    }
  }
</script>
<?= $this->endSection() ?>