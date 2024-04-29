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
        <div class="row align-items-center">
          <div class="col">
            <h4 class="card-title">Informasi Request Ruangan Meeting</h4>
          </div>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Dari</label>
            <input class="form-control" value="<?= $peminjam['tpr_start_date'] ?>" name="start_date"
              type="datetime-local" id="start_date" readonly>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Sampai</label>
            <input class="form-control" name="end_date" type="datetime-local" value="<?= $peminjam['tpr_end_date'] ?>"
              id="end_date" readonly>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nama Peminjam</label>
            <input class="form-control" type="text" name="nama_peminjam" value="<?= $peminjam['tpr_nama'] ?>" readonly>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Divisi</label>
            <select class="form-select" name="divisi" disabled>
              <option value="">-Pilih-</option>
              <?php foreach ($divisi as $item) { ?>
                <option value="<?= $item['pc_fieldcd'] ?>" <?= $peminjam['tpr_divisi'] == $item['pc_fieldcd'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Posisi</label>
            <input class="form-control" type="text" name="posisi" value="<?= $peminjam['tpr_posisi'] ?>" readonly>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Keperluan</label>
            <input class="form-control" type="text" name="keperluan" value="<?= $peminjam['tpr_keperluan'] ?>" readonly>
          </div>
        </div>
      </div>
    </div>
  </div>  
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="row align-items-center">
            <div class="col">
              <h4 class="card-title">Form Approval Peminjaman Ruangan Meeting</h4>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
          <form action="<?= base_url('room/approval-save/' . $peminjam['tpr_id']) ?>" class="mb-4" id="approval" method="POST">
          <?= csrf_field() ?>
            <div class="col-md-12 mb-3">
              <label class="form-label">Tanggal Pemakaian Ruangan</label>
              <input class="form-control" name="actual_start" type="datetime-local" value="<?= date('Y-m-d H:i') ?>"
                min="<?= date('Y-m-d 00:00') ?>">
            </div>
            <div class="col-md-12 mb-3">
              <label class="form-label">Keterangan</label>
              <textarea class="form-control" type="text" name="keperluan" rows="2" required></textarea>
            </div>            
          </div>
          <div class="col-sm-12 mb-3 mt-5 text-end">
            <button type="submit" name="action" onclick="setRequired()" value="A"
              class="btn btn-primary px-4 me-2">Approve</button>
            <button type="submit" name="action" onclick="unsetRequired()" value="R"
              class="btn btn-danger px-4">Reject</button>
            <a href="javascript:window.history.go(-1);" class="btn btn-secondary px-4">Kembali</a>
          </div>
          </form>
        </div>
      </div>      
    </div>
    <div class="col-lg-6">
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
  </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datepicker/datepicker-full.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/nouislider.min.js"></script>
<script src="<?= base_url(''); ?>/assets/plugins/ui-slider/wNumb.js"></script>
<script>
  function setRequired() {
    var form = document.getElementById('approval');
    var inputs = form.getElementsByTagName('input');

    for (var i = 0; i < inputs.length; i++) {
      inputs[i].setAttribute('required', 'true');
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].setAttribute('required', 'true');
    }
  }

  function unsetRequired() {
    var form = document.getElementById('approval');
    var inputs = form.getElementsByTagName('input');

    for (var i = 0; i < inputs.length; i++) {
      inputs[i].removeAttribute('required');
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].removeAttribute('required');
    }
  }
</script>
<script>
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<?= $this->endSection() ?>