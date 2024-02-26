<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">
  <div class="col-sm-12">
    <div class="page-title-box">
      <h4 class="page-title">Detail Request <?= $title ?></h4>
    </div>
  </div>
</div>
<?= $this->include('layout/listErrors') ?>
<div class="row">
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Informasi Request Nomor Surat</h4>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 ">
            <div class="">
              <h6><b>Diajukan Oleh :</b> <?= $surat['tsi_diminta_oleh'] ?></h6>
              <h6><b>Divisi :</b> <?= $surat['pc_descrip'] ?></h6>
              <h6><b>Perihal :</b> <?= $surat['tsi_perihal'] ?></h6>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header">
        <div class="row align-items-center">
          <div class="col">
            <h4 class="card-title">Form Request Nomor Surat</h4>
          </div>
        </div>
      </div>
      <div class="card-body">
        <form action="<?= base_url('surat/internal/approve/' . $surat['tsi_id']) ?>" id="form" class="mb-4" method="POST">
          <?= csrf_field() ?>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tujuan Surat</label>
              <input class="form-control" type="text" value="Intern" disabled>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Nomor Surat</label>
              <?php if ($nomor_surat != null) { ?>
                <?php if ($surat['tsi_status'] == 0) { ?>
                  <input class="form-control" type="text" oninput="validateNumericInput(this)" value="<?= str_pad($nomor_surat['tsi_nomor'] + 1, 4, '0', STR_PAD_LEFT)  ?>" name="nomor" maxlength="4" required>
                <?php } else { ?>
                  <input class="form-control" type="text" oninput="validateNumericInput(this)" value="<?= $surat['tsi_nomor'] ?>" name="nomor" maxlength="4" required>
                <?php } ?>
              <?php } else { ?>
                <input class="form-control" type="text" oninput="validateNumericInput(this)" name="nomor" maxlength="4" required>
              <?php } ?>

            </div>
            <div class="col-sm-12 mt-3 text-end">
              <button type="submit" class="btn btn-primary px-4 me-2"><?= $surat['tsi_status'] == 0 ? 'Simpan' : 'Perbarui' ?></button>
              <a href="<?= base_url('surat/internal') ?>" class="btn btn-secondary px-4">Kembali</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Riwayat Permintaan Nomor Surat</h4>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table" id="riwayat">
            <thead class="thead-light">
              <tr>
                <th>No</th>
                <th>User Entry</th>
                <th>Keterangan</th>
                <th>Data Entry</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              foreach ($logs as $item) { ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $item['tlsi_useride'] ?></td>
                  <td><?= $item['tlsi_keterangan'] ?></td>
                  <td><?= date('d/m/y H:i', strtotime($item['tlsi_created_at'])) ?></td>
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
  function validateNumericInput(input) {
    // Remove any non-numeric characters and the decimal point
    input.value = input.value.replace(/[^0-9]/g, '');
  }
</script>
<script>
  const riwayat = new simpleDatatables.DataTable("#riwayat", {
    searchable: true,
    fixedWidth: true,
    sortable: false,
    perPage: 5,
  })
</script>
<?= $this->endSection() ?>