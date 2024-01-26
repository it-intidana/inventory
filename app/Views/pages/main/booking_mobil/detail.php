<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="page-title-box">
    <h4 class="page-title">Detail Form Peminjaman Mobil</h4>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="col-md-12">
  <form action="<?= base_url('booking-mobil/update/' . $peminjam['tpm_id']) ?>" id="form" class="mb-4" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="_method" value="PUT">
    <div class="row">
      <div class="col-7">
        <div class="card">
          <div class="card-header">
            <div class="row align-items-center">
              <div class="col">
                <h4 class="card-title">Form Peminjaman Mobil</h4>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-3">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nomor Polisi</label>
                <input class="form-control" value="<?= $peminjam['tm_nomor_polisi'] ?>" readonly>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Mobil</label>
                <input class="form-control" value="<?= $peminjam['tm_merk'] . ' ' . $peminjam['tm_model'] ?>" readonly>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Dari</label>
                <input class="form-control" name="start_date" type="datetime-local" id="start_date" value="<?= $peminjam['tpm_start_date'] ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Sampai</label>
                <input class="form-control" name="end_date" type="datetime-local" id="end_date" value="<?= $peminjam['tpm_start_date'] ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Peminjam</label>
                <input class="form-control" name="nama_peminjam" value="<?= $peminjam['tpm_nama'] ?>" type="text">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Posisi</label>
                <input type="text" class="form-control" value="<?= $peminjam['tpm_posisi'] ?>" name="posisi" required>
              </div>
              <div ivclass="col-md-12 mb-4">
                <label class="form-label">Keperluan</label>
                <textarea type="text" class="form-control" name="keperluan" value="<?= $peminjam['tpm_keperluan'] ?>" required rows="5"><?= $peminjam['tpm_keperluan'] ?></textarea>
              </div>
            </div>
            <div class="col-sm-12 text-end">
              <?php if ($peminjam['tpm_progress'] == 0) { ?>
                <button type="submit" class="btn btn-primary px-4 me-2">Perbarui</button>
              <?php } ?>
              <a href="<?= base_url('booking-mobil/list') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-5">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">History User</h4>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table" id="history">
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
                      <td><?= $item['tlpm_useride'] ?></td>
                      <td><?= $item['tlpm_message'] ?></td>
                      <td><?= date('d/m/Y H:i:s', strtotime($item['tlpm_created_at'])) ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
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
<script>
  var form = document.getElementById('form');
  var progress_peminjam = <?= json_encode($peminjam['tpm_progress']) ?>;
  if (progress_peminjam !== 0) {
    var inputs = form.getElementsByTagName('input');
    for (var i = 0; i < inputs.length; i++) {
      inputs[i].readOnly = true; // Use readOnly property directly
    }

    var textareas = form.getElementsByTagName('textarea');
    for (var i = 0; i < textareas.length; i++) {
      textareas[i].readOnly = true;
    }
  }
</script>
<script>
  const history = new simpleDatatables.DataTable("#history", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })

  const list = new simpleDatatables.DataTable("#list_peminjam", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })
</script>
<?= $this->endSection() ?>