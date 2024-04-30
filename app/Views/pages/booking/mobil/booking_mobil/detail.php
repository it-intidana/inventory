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
      <div class="col-12">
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
              <div class="col-md-4 mb-3">
                <label class="form-label">Nomor Polisi</label>
                <input class="form-control" value="<?= $peminjam['tm_nomor_polisi'] ?>" readonly>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Mobil</label>
                <input class="form-control" value="<?= $peminjam['tm_merk'] . ' ' . $peminjam['tm_model'] ?>" readonly>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Dari</label>
                <input class="form-control" name="start_date" type="datetime-local" id="start_date" value="<?= $peminjam['tpm_start_date'] ?>" min="<?= date('Y-m-d 00:00') ?>" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Sampai</label>
                <input class="form-control" name="end_date" type="datetime-local" id="end_date" value="<?= $peminjam['tpm_end_date'] ?>" min="<?= date('Y-m-d 00:00') ?>" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Nama Peminjam</label>
                <input class="form-control" name="nama_peminjam" value="<?= $peminjam['tpm_nama'] ?>" type="text">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Divisi</label>
                <select class="form-select" name="divisi" required>
                  <option value="">-Pilih-</option>
                  <?php foreach ($divisi as $item) { ?>
                    <option value="<?= $item['pc_fieldcd'] ?>" <?= $peminjam['tpm_divisi'] == $item['pc_fieldcd'] ? 'selected' : '' ?>><?= $item['pc_descrip'] ?></option>
                  <?php  } ?>
                </select>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Jabatan</label>
                <input type="text" class="form-control" value="<?= $peminjam['tpm_posisi'] ?>" name="posisi" required>
              </div>
              <div class="col-md-8 mb-4">
                <label class="form-label">Keperluan</label>
                <textarea type="text" class="form-control" name="keperluan" value="<?= $peminjam['tpm_keperluan'] ?>" required rows="2"><?= $peminjam['tpm_keperluan'] ?></textarea>
              </div>
            </div>
            <div class="col-sm-12 text-end">
              <?php if ($peminjam['tpm_progress'] == 0 && $peminjam['tpm_is_active'] == 1) { ?>
                <button type="submit" name="action" value="A" class="btn btn-primary px-4 me-2">Perbarui</button>
                <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2" id="cancel-btn">Batalkan</button>
              <?php } ?>
              <?php if ($peminjam['tpm_is_active'] == 1 && $peminjam['tpm_progress'] == 1) { ?>
                <button type="submit" name="action" value="B" class="btn btn-danger px-4 me-2" id="cancel-btn">Batalkan</button>
              <?php } ?>
              <a href="javascript:window.history.go(-1);" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </div>
      </div>
      <?php if ($peminjam['tpm_is_active'] == 1 ) { ?>
        <div class="col-lg-6">
          <div class="card">
            <div class="card-header">
              <div class="row align-items-center">
                <div class="col">
                  <h4 class="card-title">List Peminjaman Mobil</h4>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive mt-2">
                <table class="table" id="history_peminjaman">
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
                    foreach ($requests as $request) { ?>
                      <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($request['tpm_start_date'])) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($request['tpm_end_date'])) ?></td>
                        <td><?= $request['tpm_nama'] ?></td>
                        <td 
                        <?php
                $status = $request['tpm_status'];
                $color = '';

                switch ($status) {
                  case 'Menunggu':
                    $color = 'warning';
                    break;
                  case 'Dipakai':
                    $color = 'danger';
                    break;
                  case 'Reject':
                    $color = 'danger';
                    break;
                  case 'Dibatalkan':
                    $color = 'danger';
                    break;
                  default:
                    $color = 'success';
                }
                ?>
                > <span class="badge rounded-pill badge-soft-<?= $color ?>"><?= $status ?></span></td>
                      </tr>
                    <?php    } ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-6">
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
      <?php } ?>
      <?php if ($peminjam['tpm_is_active'] == 0 ) { ?>
      <div class="col-12">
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
        <?php } ?>
    </div>
  </form>

</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script src="<?= base_url(''); ?>/assets/plugins/datatables/simple-datatables.js"></script>
<script>
  $('#cancel-btn').click(function(event) {
    event.preventDefault();

    var form = $(this).closest('form');
    var url = form.attr('action');
    var actionValue = $(this).val();

    Swal.fire({
      title: 'Yakin membatalkan pemakaian?',
      text: "Anda tidak akan dapat mengembalikan data yang di batalkan!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya',
      cancelButtonText: 'Tidak',
    }).then((result) => {
      if (result.isConfirmed) {
        // Append the action value to the form data
        $('<input>').attr({
          type: 'hidden',
          name: 'action',
          value: actionValue
        }).appendTo(form);

        form.submit();
      }
    });
  });
</script>
<script>
  var form = document.getElementById('form');
  var progress_peminjam = <?= json_encode($peminjam['tpm_progress']) ?>;
  var is_active = <?= json_encode($peminjam['tpm_is_active']) ?>;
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
<script>
  const history = new simpleDatatables.DataTable("#history", {
    searchable: true,
    fixedWidth: true,
    sortable: false
  })

  const history_peminjaman = new simpleDatatables.DataTable("#history_peminjaman", {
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